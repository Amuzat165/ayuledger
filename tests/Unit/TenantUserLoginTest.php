<?php

namespace Tests\Unit;

use App\BusinessSetting;
use App\User;

class TenantUserLoginTest extends \PHPUnit\Framework\TestCase
{
    public function test_business_email_identifies_the_tenant_admin(): void
    {
        $business = new BusinessSetting(['business_email' => 'admin@example.com']);
        $admin = new User(['email' => 'ADMIN@example.com']);
        $admin->setRelation('business', $business);
        $tenantUser = new User(['email' => 'staff@example.com']);
        $tenantUser->setRelation('business', $business);

        $this->assertFalse($admin->isTenantUser());
        $this->assertTrue($tenantUser->isTenantUser());
    }

    public function test_missing_business_email_does_not_bypass_tenant_admin_gates(): void
    {
        $user = new User(['email' => 'admin@example.com']);
        $user->setRelation('business', new BusinessSetting());

        $this->assertFalse($user->isTenantUser());
    }
}
