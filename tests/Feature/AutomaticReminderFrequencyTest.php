<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Notifications\LateFeeAppliedNotification;
use App\Notifications\PastDueNotification;
use App\Notifications\RentDueNotification;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutomaticReminderFrequencyTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function countTenantNotifications(Lease $lease, string $type): int
    {
        return $lease->tenant->notifications()->where('type', $type)->count();
    }

    public function test_rent_due_reminder_is_sent_once_per_due_date(): void
    {
        Mail::fake();
        $lease = Lease::factory()->create(['status' => 'active', 'next_due_date' => '2026-09-30']);

        foreach (['2026-09-24', '2026-09-25', '2026-09-26'] as $day) {
            Carbon::setTestNow(Carbon::parse($day));
            $this->artisan('rent:send-reminders')->assertExitCode(0);
        }

        $this->assertSame(1, $this->countTenantNotifications($lease, RentDueNotification::class));
    }

    public function test_rent_due_reminder_is_skipped_when_month_is_already_paid(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-09-25'));
        $lease = Lease::factory()->create(['status' => 'active', 'next_due_date' => '2026-09-30']);
        Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => '2026-09-30', 'status' => 'paid', 'payment_date' => '2026-09-20']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        $this->assertSame(0, $this->countTenantNotifications($lease, RentDueNotification::class));
    }

    public function test_past_due_reminder_is_sent_every_day_until_paid(): void
    {
        Mail::fake();
        $lease = Lease::factory()->create(['status' => 'active', 'next_due_date' => '2026-12-01']);
        $payment = Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => '2026-09-10', 'status' => 'overdue']);

        foreach (['2026-09-11', '2026-09-12', '2026-09-13', '2026-09-14'] as $day) {
            Carbon::setTestNow(Carbon::parse($day.' 08:00'));
            $this->artisan('rent:send-reminders')->assertExitCode(0);
        }

        $this->assertSame(4, $this->countTenantNotifications($lease, PastDueNotification::class));

        $payment->update(['status' => 'paid', 'payment_date' => '2026-09-14']);
        Carbon::setTestNow(Carbon::parse('2026-09-15 08:00'));
        $this->artisan('rent:send-reminders')->assertExitCode(0);

        $this->assertSame(4, $this->countTenantNotifications($lease, PastDueNotification::class));
    }

    public function test_past_due_reminder_is_sent_only_once_on_the_same_day(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-09-11 08:00'));
        $lease = Lease::factory()->create(['status' => 'active', 'next_due_date' => '2026-12-01']);
        Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => '2026-09-10', 'status' => 'overdue']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);
        Carbon::setTestNow(Carbon::parse('2026-09-11 18:00'));
        $this->artisan('rent:send-reminders')->assertExitCode(0);

        $this->assertSame(1, $this->countTenantNotifications($lease, PastDueNotification::class));
    }

    public function test_partially_paid_charge_keeps_getting_reminders(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-09-11 08:00'));
        $lease = Lease::factory()->create(['status' => 'active', 'next_due_date' => '2026-12-01']);
        Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => '2026-09-10', 'status' => 'partial']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        $this->assertSame(1, $this->countTenantNotifications($lease, PastDueNotification::class));
    }

    public function test_landlord_gets_a_copy_only_with_the_first_past_due_reminder(): void
    {
        Mail::fake();
        $lease = Lease::factory()->create(['status' => 'active', 'next_due_date' => '2026-12-01']);
        Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => '2026-09-10', 'status' => 'overdue']);
        $landlord = $lease->property->landlord;

        foreach (['2026-09-11', '2026-09-12', '2026-09-13'] as $day) {
            Carbon::setTestNow(Carbon::parse($day.' 08:00'));
            $this->artisan('rent:send-reminders')->assertExitCode(0);
        }

        $this->assertSame(3, $this->countTenantNotifications($lease, PastDueNotification::class));
        $this->assertSame(1, $landlord->notifications()->where('type', PastDueNotification::class)->count());
    }

    public function test_late_fee_email_is_sent_even_if_fee_was_applied_when_viewing_payments(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-09-20'));
        $lease = Lease::factory()->create(['status' => 'active', 'late_fee_type' => 'fixed', 'late_fee_amount' => 50, 'grace_period_days' => 0, 'late_fee_rules' => null]);
        Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => '2026-09-10', 'status' => 'pending', 'late_fee_applied' => 0]);

        app(LateFeeService::class)->syncDuePayments();
        $this->artisan('rent:apply-late-fees')->assertExitCode(0);
        $this->artisan('rent:apply-late-fees')->assertExitCode(0);

        $this->assertSame(1, $this->countTenantNotifications($lease, LateFeeAppliedNotification::class));
    }
}
