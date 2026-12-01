<?php

namespace Tests\Unit;

use App\User;

class TenantUserLoginTest extends \PHPUnit\Framework\TestCase
{
    public function test_only_marked_tenant_users_are_classified_as_tenant_users(): void
    {
        $user = new User();
        $this->assertFalse($user->isTenantUser());

        $createdTenantUser = new User([
            'is_tenant_user' => true,
            'email_verified_at' => now(),
        ]);

        $this->assertTrue($createdTenantUser->isTenantUser());
        $this->assertNotNull($createdTenantUser->email_verified_at);
    }
}
