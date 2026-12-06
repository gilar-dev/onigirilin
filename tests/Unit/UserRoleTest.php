<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_only_explicit_admin_role_grants_access(): void
    {
        $user = new User;
        $this->assertFalse($user->isAdmin());
        $user->role = 'customer';
        $this->assertFalse($user->isAdmin());
        $user->role = 'admin';
        $this->assertTrue($user->isAdmin());
    }
}
