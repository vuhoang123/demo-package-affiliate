<?php

namespace OneDigi\Affiliate\Tests\Feature;

use Illuminate\Support\Facades\Hash;
use OneDigi\Affiliate\Models\AffiliateRank;
use OneDigi\Affiliate\Services\AffiliateManager;
use OneDigi\Affiliate\Tests\Fixtures\Order;
use OneDigi\Affiliate\Tests\Fixtures\User;
use OneDigi\Affiliate\Tests\TestCase;

class AffiliateManagementPagesTest extends TestCase
{
    public function test_affiliate_can_open_profile_and_see_only_linked_orders(): void
    {
        $user = User::query()->create([
            'name' => 'Demo Affiliate',
            'email' => 'affiliate@example.test',
            'phone' => '+84123456789',
            'password' => Hash::make('password123'),
        ]);
        $rank = AffiliateRank::query()->create([
            'name' => 'Starter',
            'commission_rate' => 5,
            'min_earned' => 0,
            'is_active' => true,
        ]);

        $manager = app(AffiliateManager::class);
        $affiliate = $manager->createForUser($user, ['rank_id' => $rank->getKey()]);
        $linkedOrder = Order::query()->create([
            'code' => 'ORD-LINKED',
            'email' => 'customer@example.test',
            'status' => 2,
            'total' => 120,
        ]);
        Order::query()->create([
            'code' => 'ORD-OTHER',
            'email' => 'other@example.test',
            'status' => 1,
            'total' => 80,
        ]);
        $manager->linkOrder($affiliate, $linkedOrder);

        $this->actingAs($user)
            ->get('/affiliate-management/profile')
            ->assertOk()
            ->assertSee('Demo Affiliate')
            ->assertSee('Change Password')
            ->assertSee('Download QR Code')
            ->assertSee($manager->referralUrl($affiliate));

        $this->actingAs($user)
            ->get('/affiliate-management/orders')
            ->assertOk()
            ->assertSee('Order Management')
            ->assertSee('ORD-LINKED')
            ->assertDontSee('ORD-OTHER');

        $this->actingAs($user)
            ->put('/affiliate-management/profile/password', [
                'current_password' => 'password123',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Password changed successfully.');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
        $this->assertSame($affiliate->getKey(), $linkedOrder->fresh()->affiliate?->getKey());
    }
}
