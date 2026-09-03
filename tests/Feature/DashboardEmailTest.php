<?php

namespace Tests\Feature;

use App\Mail\DashboardEmailNotification;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DashboardEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_email_action_button_and_modal(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('data-bs-target="#sendEmailModal"', false);
        $response->assertSee('id="sendEmailModal"', false);
        $response->assertSee(route('dashboard.sendEmail'));
    }

    public function test_landlord_can_send_email_from_dashboard(): void
    {
        Mail::fake();

        $landlord = User::factory()->create(['name' => 'Don Carlos Propietario', 'email' => 'carlos@nolascorent.com']);
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Torre Diamante #402']);
        $tenant = Tenant::factory()->create(['first_name' => 'Lucía', 'last_name' => 'Méndez', 'email' => 'lucia@example.com']);
        Lease::factory()->create(['property_id' => $property->id, 'tenant_id' => $tenant->id, 'status' => 'active']);

        $payload = [
            'recipient_email' => 'lucia@example.com',
            'recipient_name' => 'Lucía Méndez',
            'subject' => 'Recordatorio de Pago de Renta — Nolascorent',
            'message' => 'Estimada Lucía, le recordamos que el canon de renta vence el 5 del mes.',
            'template_type' => 'reminder',
        ];

        $response = $this->post(route('dashboard.sendEmail'), $payload);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        Mail::assertSent(DashboardEmailNotification::class, function (DashboardEmailNotification $mail) {
            return $mail->hasTo('lucia@example.com') &&
                   $mail->emailData['subject'] === 'Recordatorio de Pago de Renta — Nolascorent' &&
                   str_contains($mail->emailData['message'], 'canon de renta vence el 5');
        });
    }

    public function test_send_email_validation_requires_fields(): void
    {
        Mail::fake();

        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->post(route('dashboard.sendEmail'), [
            'recipient_email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['recipient_email', 'subject', 'message']);
        Mail::assertNothingSent();
    }

    public function test_dashboard_email_notification_mailable_renders_properly(): void
    {
        $mailable = new DashboardEmailNotification([
            'recipient_name' => 'Andrea Rivera',
            'recipient_email' => 'andrea@example.com',
            'subject' => 'Notificación de Inspección Técnica',
            'message' => 'Se realizará la inspección anual el próximo viernes a las 10:00 AM.',
            'sender_name' => 'Gerencia General',
            'sender_email' => 'gerencia@nolascorent.com',
            'template_type' => 'maintenance',
        ]);

        $rendered = $mailable->render();

        $this->assertStringContainsString('Estimado(a) Andrea Rivera', $rendered);
        $this->assertStringContainsString('Notificación de Inspección Técnica', $rendered);
        $this->assertStringContainsString('Se realizará la inspección anual el próximo viernes', $rendered);
        $this->assertStringContainsString('Gerencia General', $rendered);
        $this->assertStringContainsString('Nolascorent', $rendered);
    }
}
