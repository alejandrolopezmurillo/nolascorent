<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\LateFeeAppliedNotification;
use App\Notifications\PastDueNotification;
use App\Notifications\RentDueNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BilingualRentRemindersTest extends TestCase
{
    use RefreshDatabase;

    public function test_rent_due_notification_is_bilingual_in_english_and_spanish(): void
    {
        $landlord = User::factory()->create(['name' => 'Don Roberto Nolasco']);
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Villa Bonita #12']);
        $tenant = Tenant::factory()->create([
            'first_name' => 'Carlos',
            'last_name' => 'Santana',
            'email' => 'carlos@example.com',
            'access_token' => 'sample_token_12345',
        ]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 850.00,
            'next_due_date' => '2026-10-05',
            'status' => 'active',
        ]);

        $notification = new RentDueNotification($lease);
        $mail = $notification->toMail($tenant);

        // Subject must contain both English and Spanish
        $this->assertStringContainsString('Rent Due Reminder', $mail->subject);
        $this->assertStringContainsString('Recordatorio', $mail->subject);
        $this->assertStringContainsString('Nolasco Rent', $mail->subject);

        // Render message content
        $rendered = (string) $mail->render();

        // English text assertions
        $this->assertStringContainsString('Your rent of $850.00', $rendered);
        $this->assertStringContainsString('is due on', $rendered);
        $this->assertStringContainsString('approaching', $rendered);

        // Spanish text assertions ("que se aproxima el pago")
        $this->assertStringContainsString('Su pago de renta de $850.00', $rendered);
        $this->assertStringContainsString('Se aproxima el pago', $rendered);
        $this->assertStringContainsString('vence el', $rendered);

        // Bilingual button / links
        $this->assertStringContainsString('sample_token_12345', $rendered);
    }

    public function test_past_due_notification_is_bilingual_in_english_and_spanish(): void
    {
        $landlord = User::factory()->create(['name' => 'Don Roberto Nolasco']);
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Condo Los Arcos #4B']);
        $tenant = Tenant::factory()->create([
            'first_name' => 'María',
            'last_name' => 'López',
            'email' => 'maria@example.com',
            'access_token' => 'token_maria_67890',
        ]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 950.00,
            'grace_period_days' => 5,
            'status' => 'active',
        ]);
        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 950.00,
            'due_date' => '2026-09-20',
            'status' => 'overdue',
        ]);

        $notification = new PastDueNotification($lease, $payment);
        $mail = $notification->toMail($tenant);

        // Subject must contain both English and Spanish
        $this->assertStringContainsString('Past Due Notice', $mail->subject);
        $this->assertStringContainsString('Aviso de Pago Vencido', $mail->subject);
        $this->assertStringContainsString('Nolasco Rent', $mail->subject);

        // Render message content
        $rendered = (string) $mail->render();

        // English assertions ("has not paid / past due")
        $this->assertStringContainsString('Your payment of $950.00', $rendered);
        $this->assertStringContainsString('past due', $rendered);
        $this->assertStringContainsString('have not paid', $rendered);

        // Spanish assertions ("no ha pagado / pago vencido")
        $this->assertStringContainsString('Su pago de $950.00', $rendered);
        $this->assertStringContainsString('no ha pagado', $rendered);
        $this->assertStringContainsString('vencido', $rendered);
        $this->assertStringContainsString('no ha sido recibido', $rendered);

        // Link to tenant portal
        $this->assertStringContainsString('token_maria_67890', $rendered);
    }

    public function test_late_fee_applied_notification_is_bilingual_in_english_and_spanish(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Residencial Palma #10']);
        $tenant = Tenant::factory()->create(['access_token' => 'token_late_fee']);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 1200.00,
            'grace_period_days' => 5,
            'late_fee_type' => 'flat',
            'late_fee_amount' => 50.00,
            'status' => 'active',
        ]);
        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 1200.00,
            'due_date' => '2026-09-01',
            'status' => 'overdue',
        ]);

        $notification = new LateFeeAppliedNotification($lease, $payment, 50.00);
        $mail = $notification->toMail($tenant);

        $this->assertStringContainsString('Late Fee Applied', $mail->subject);
        $this->assertStringContainsString('Recargo por Mora', $mail->subject);

        $rendered = (string) $mail->render();
        $this->assertStringContainsString('A late fee of $50.00', $rendered);
        $this->assertStringContainsString('recargo por mora de $50.00', $rendered);
    }

    public function test_send_rent_reminders_command_notifies_both_upcoming_and_overdue(): void
    {
        Notification::fake();
        Carbon::setTestNow(Carbon::parse('2026-09-25'));

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenantA = Tenant::factory()->create(['email' => 'upcoming@example.com']);
        $tenantB = Tenant::factory()->create(['email' => 'overdue@example.com']);

        // Lease with upcoming rent in 2 days (Sept 27)
        $upcomingLease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenantA->id,
            'status' => 'active',
            'next_due_date' => '2026-09-27',
        ]);

        // Lease and payment with overdue status (due Sept 20)
        $overdueLease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenantB->id,
            'status' => 'active',
        ]);
        $overduePayment = Payment::factory()->create([
            'lease_id' => $overdueLease->id,
            'due_date' => '2026-09-20',
            'status' => 'overdue',
            'amount' => 600.00,
        ]);

        $this->artisan('rent:send-reminders')
            ->assertExitCode(0);

        Notification::assertSentTo(
            $tenantA,
            RentDueNotification::class
        );

        Notification::assertSentTo(
            $tenantB,
            PastDueNotification::class
        );

        Carbon::setTestNow();
    }

    public function test_dashboard_send_email_validates_and_handles_overdue_template(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->post(route('dashboard.sendEmail'), [
            'recipient_email' => 'inquilino@example.com',
            'recipient_name' => 'Juan Pérez',
            'subject' => 'Aviso Urgente: No ha Pagado su Renta — Nolasco Rent',
            'message' => 'Le notificamos formalmente que no ha pagado su renta en Nolasco Rent.',
            'template_type' => 'overdue',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
    }

    public function test_landlord_can_trigger_send_reminders_from_web_route(): void
    {
        Notification::fake();
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->post(route('rent.sendReminders'));

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_landlord_can_send_individual_payment_reminder(): void
    {
        Notification::fake();
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create(['email' => 'individual@example.com']);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
        ]);
        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'status' => 'overdue',
            'due_date' => Carbon::yesterday(),
            'amount' => 750.00,
        ]);

        $this->actingAs($landlord);
        $response = $this->post(route('payments.sendReminder', $payment));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Notification::assertSentTo(
            $tenant,
            PastDueNotification::class
        );
    }
}
