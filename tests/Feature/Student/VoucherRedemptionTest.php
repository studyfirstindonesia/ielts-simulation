<?php

namespace Tests\Feature\Student;

use App\Exceptions\VoucherRedemptionException;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Models\UserPackage;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherRedemptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @param  array<string, mixed>  $orderAttributes
     * @param  array<string, mixed>  $voucherAttributes
     */
    private function makeVoucherFor(User $user, array $orderAttributes = [], array $voucherAttributes = []): Voucher
    {
        $package = Package::factory()->create(['active_days' => 30, 'max_attempts' => 3]);
        $order = Order::factory()->create($orderAttributes);
        $order->items()->firstOrFail()->update([
            'package_id' => $package->id,
            'price' => $package->price,
            'active_days' => $package->active_days,
            'max_attempts' => $package->max_attempts,
        ]);

        return Voucher::factory()->for($order)->create([
            'assigned_email' => $user->email,
            'code' => 'TESTCODE01',
            ...$voucherAttributes,
        ]);
    }

    public function test_voucher_page_is_displayed_for_student(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/voucher')
            ->assertOk()
            ->assertSee('Redeem voucher');
    }

    public function test_guest_and_staff_cannot_open_voucher_page(): void
    {
        $this->get('/voucher')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/voucher')
            ->assertForbidden();
    }

    public function test_student_can_redeem_valid_voucher(): void
    {
        $this->travelTo(now()->startOfSecond());

        $student = User::factory()->create();
        $voucher = $this->makeVoucherFor($student);

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'TESTCODE01'])
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('status');

        $userPackage = UserPackage::query()->where('user_id', $student->id)->firstOrFail();

        $this->assertSame(3, $userPackage->attempts_left);
        $this->assertSame($voucher->id, $userPackage->voucher_id);
        $this->assertSame($voucher->order->items->first()->id, $userPackage->order_item_id);
        $this->assertSame(
            now()->addDays(30)->toDateTimeString(),
            $userPackage->expires_at->toDateTimeString(),
        );

        $voucher->refresh();
        $this->assertSame($student->id, (int) $voucher->redeemed_by);
        $this->assertSame(1, $voucher->used_count);
        $this->assertNotNull($voucher->redeemed_at);
        $this->assertSame($student->id, (int) $voucher->order->user_id);
    }

    public function test_code_is_trimmed_and_case_insensitive(): void
    {
        $student = User::factory()->create();
        $this->makeVoucherFor($student);

        $this->actingAs($student)
            ->post('/voucher', ['code' => '  testcode01  '])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, UserPackage::query()->count());
    }

    public function test_unknown_code_is_rejected(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'NOTEXIST'])
            ->assertSessionHasErrors('code');

        $this->assertSame(0, UserPackage::query()->count());
    }

    public function test_voucher_assigned_to_another_email_is_rejected_with_same_message(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->makeVoucherFor($owner);

        $unknownMessage = $this->actingAs($other)
            ->post('/voucher', ['code' => 'NOTEXIST'])
            ->assertSessionHasErrors('code')
            ->baseResponse->getSession()->get('errors')->first('code');

        $this->actingAs($other)
            ->post('/voucher', ['code' => 'TESTCODE01'])
            ->assertSessionHasErrors(['code' => $unknownMessage]);

        $this->assertSame(0, UserPackage::query()->count());
    }

    public function test_voucher_of_order_bound_to_another_user_is_rejected(): void
    {
        $student = User::factory()->create();
        $other = User::factory()->create();
        $this->makeVoucherFor($student, ['user_id' => $other->id]);

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'TESTCODE01'])
            ->assertSessionHasErrors('code');
    }

    public function test_voucher_of_unpaid_or_refunded_order_is_rejected(): void
    {
        $student = User::factory()->create();

        $this->makeVoucherFor($student, ['status' => 'pending', 'paid_at' => null], ['code' => 'PENDING001']);
        $this->makeVoucherFor($student, ['status' => 'refunded'], ['code' => 'REFUNDED01']);

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'PENDING001'])
            ->assertSessionHasErrors('code');

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'REFUNDED01'])
            ->assertSessionHasErrors('code');

        $this->assertSame(0, UserPackage::query()->count());
    }

    public function test_already_redeemed_voucher_is_rejected(): void
    {
        $student = User::factory()->create();
        $other = User::factory()->create();

        $voucher = $this->makeVoucherFor($student);
        $voucher->update([
            'redeemed_by' => $other->id,
            'used_count' => 1,
            'redeemed_at' => now(),
        ]);

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'TESTCODE01'])
            ->assertSessionHasErrors('code');
    }

    public function test_voucher_cannot_be_redeemed_twice(): void
    {
        $student = User::factory()->create();
        $this->makeVoucherFor($student);

        Voucher::redeemFor($student, 'TESTCODE01');

        $this->expectException(VoucherRedemptionException::class);

        try {
            Voucher::redeemFor($student, 'TESTCODE01');
        } finally {
            $this->assertSame(1, UserPackage::query()->count());
        }
    }

    public function test_packages_can_stack_for_same_student(): void
    {
        $student = User::factory()->create();
        $this->makeVoucherFor($student, [], ['code' => 'FIRSTCODE1']);
        $this->makeVoucherFor($student, [], ['code' => 'SECONDCODE']);

        Voucher::redeemFor($student, 'FIRSTCODE1');
        Voucher::redeemFor($student, 'SECONDCODE');

        $this->assertSame(2, UserPackage::query()->where('user_id', $student->id)->count());
    }

    public function test_inactive_package_can_still_be_redeemed(): void
    {
        $student = User::factory()->create();
        $voucher = $this->makeVoucherFor($student);
        $voucher->order->items->first()->package->update(['is_active' => false]);

        Voucher::redeemFor($student, 'TESTCODE01');

        $this->assertSame(1, UserPackage::query()->count());
    }

    public function test_redeem_is_rate_limited(): void
    {
        $student = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->actingAs($student)->post('/voucher', ['code' => 'SALAH']);
        }

        $this->actingAs($student)
            ->post('/voucher', ['code' => 'SALAH'])
            ->assertTooManyRequests();
    }
}
