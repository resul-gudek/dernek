<?php

namespace Tests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role as RoleModel;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function adminUser(Role $role = Role::SuperAdmin): User
    {
        RoleModel::findOrCreate($role->value, 'web');

        return tap(User::factory()->create())->assignRole($role->value);
    }
}
