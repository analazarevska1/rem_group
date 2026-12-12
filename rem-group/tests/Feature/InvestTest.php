<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\InvestmentPlan;
use App\Models\PlanAllocation;
use App\Models\User;
use Database\Seeders\InvestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvestSeeder::class);
    }

    /** 1. Guest is redirected to login */
    public function test_guest_redirected_to_invest_login(): void
    {
        $response = $this->get('/mk/invest');
        $response->assertRedirect('/mk/invest/login');
    }

    /** 2. Investor cannot see another investor's plan data */
    public function test_investor_cannot_see_another_investors_plan(): void
    {
        $marko = User::where('email', 'marko.demo@rem.mk')->first();
        $elena = User::where('email', 'elena.demo@rem.mk')->first();

        // Elena logs in and views investments — she should not see Marko's plan
        $response = $this->actingAs($elena)->get('/mk/invest/investments');
        $response->assertOk();
        $response->assertDontSee('Марко Николовски');

        // Marko's plan belongs to Marko
        $markoPlan = $marko->investmentPlans()->first();
        $this->assertNotNull($markoPlan);

        // Elena cannot directly access Marko's plan via admin routes (investor is blocked)
        $this->actingAs($elena)->get('/mk/invest/admin')->assertStatus(403);
    }

    /** 3. Allocation summing to 99.99% is rejected */
    public function test_allocation_99_99_is_rejected(): void
    {
        $elena      = User::where('email', 'elena.demo@rem.mk')->first();
        $categories = Category::where('active', true)->get();

        // Build allocations summing to 99.99 (6 cats × various percents)
        $allocations = $this->buildAllocations($categories, 9999);

        $response = $this->actingAs($elena)->post('/mk/invest/investments/confirm', [
            '_token'       => csrf_token(),
            'total_capital' => 100000,
            'allocations'  => $allocations,
        ]);

        $response->assertSessionHasErrors('allocations');
    }

    /** 4. Allocation summing to 100.01% is rejected */
    public function test_allocation_100_01_is_rejected(): void
    {
        $elena      = User::where('email', 'elena.demo@rem.mk')->first();
        $categories = Category::where('active', true)->get();

        $allocations = $this->buildAllocations($categories, 10001);

        $response = $this->actingAs($elena)->post('/mk/invest/investments/confirm', [
            '_token'       => csrf_token(),
            'total_capital' => 100000,
            'allocations'  => $allocations,
        ]);

        $response->assertSessionHasErrors('allocations');
    }

    /** 5. Exactly 100.00% is accepted and redirects to confirmed page */
    public function test_allocation_100_is_accepted(): void
    {
        $elena      = User::where('email', 'elena.demo@rem.mk')->first();
        $categories = Category::where('active', true)->get();

        $allocations = $this->buildAllocations($categories, 10000);

        $response = $this->actingAs($elena)->post('/mk/invest/investments/confirm', [
            '_token'       => csrf_token(),
            'total_capital' => 100000,
            'allocations'  => $allocations,
        ]);

        $response->assertRedirect('/mk/invest/investments/confirmed');

        $this->assertDatabaseHas('investment_plans', [
            'user_id' => $elena->id,
            'status'  => 'confirmed',
        ]);
    }

    /** 6. Admin-only route returns 403 for investor */
    public function test_admin_route_returns_403_for_investor(): void
    {
        $elena = User::where('email', 'elena.demo@rem.mk')->first();

        $this->actingAs($elena)->get('/mk/invest/admin')->assertStatus(403);
    }

    /** 7. Audit log is written when admin marks a plan as reviewed */
    public function test_audit_log_written_on_review(): void
    {
        $admin = User::where('email', 'admin@rem.mk')->first();
        $marko = User::where('email', 'marko.demo@rem.mk')->first();
        $plan  = $marko->investmentPlans()->where('status', 'confirmed')->first();

        // If Marko's plan is already 'confirmed', review it; else create a confirmed plan
        if (! $plan) {
            $plan = InvestmentPlan::create([
                'user_id'       => $marko->id,
                'total_capital' => 50000,
                'status'        => 'confirmed',
                'confirmed_at'  => now(),
            ]);
            Category::where('active', true)->get()->each(function ($cat, $i) use ($plan, &$total) {
                // skip; just ensure a plan exists
            });
        }

        $this->actingAs($admin)->patch("/mk/invest/admin/plans/{$plan->id}/review", [
            '_token'     => csrf_token(),
            'admin_note' => 'Reviewed in test.',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action'       => 'review_plan',
            'subject_type' => 'InvestmentPlan',
            'subject_id'   => $plan->id,
        ]);
    }

    /** 8. Investor gets 403 on inquiries index */
    public function test_investor_cannot_access_inquiries(): void
    {
        $elena = User::where('email', 'elena.demo@rem.mk')->first();
        $this->actingAs($elena)->get('/mk/invest/admin/inquiries')->assertStatus(403);
    }

    /** 9. Guest is redirected to login on inquiries index */
    public function test_guest_redirected_from_inquiries(): void
    {
        $this->get('/mk/invest/admin/inquiries')->assertRedirect('/mk/invest/login');
    }

    /** 10. Admin can update inquiry status and audit log is written */
    public function test_admin_can_update_inquiry_status(): void
    {
        $admin   = User::where('email', 'admin@rem.mk')->first();
        $inquiry = Inquiry::create([
            'name'    => 'Test Person',
            'email'   => 'test@example.com',
            'service' => 'rental',
            'message' => 'Hello',
            'locale'  => 'en',
            'status'  => 'new',
        ]);

        $this->actingAs($admin)->patch("/mk/invest/admin/inquiries/{$inquiry->id}", [
            '_token' => csrf_token(),
            'status' => 'contacted',
            'notes'  => 'Called, left message.',
        ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id, 'status' => 'contacted']);
        $this->assertDatabaseHas('audit_logs', [
            'action'       => 'update_inquiry',
            'subject_type' => 'Inquiry',
            'subject_id'   => $inquiry->id,
        ]);
    }

    /**
     * Build an allocations array summing to $totalCents (in units of 0.01%).
     * Distributes across all active categories.
     */
    private function buildAllocations(\Illuminate\Database\Eloquent\Collection $categories, int $totalCents): array
    {
        $count       = $categories->count();
        $basePercent = intdiv($totalCents, $count); // in hundredths
        $remainder   = $totalCents - ($basePercent * $count);

        $allocations = [];
        foreach ($categories as $i => $cat) {
            $cents            = $basePercent + ($i === 0 ? $remainder : 0);
            $allocations[$cat->id] = number_format($cents / 100, 2, '.', '');
        }

        return $allocations;
    }
}
