<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role as RoleModel;

class DatabaseSeeder extends Seeder
{
    /**
     * Rolleri ve ilk Süper Admin kullanıcısını oluşturur.
     * ADMIN_EMAIL / ADMIN_PASSWORD ortam değişkenleriyle özelleştirilebilir.
     */
    public function run(): void
    {
        foreach (Role::cases() as $role) {
            RoleModel::findOrCreate($role->value, 'web');
        }

        $this->call(OrgStructureSeeder::class);

        if (User::exists()) {
            return;
        }

        $email = env('ADMIN_EMAIL', 'admin@dernek.test');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        $admin = User::create([
            'name' => 'Süper Admin',
            'email' => $email,
            'password' => $password,
        ]);
        $admin->assignRole(Role::SuperAdmin->value);

        $this->command?->warn("Süper Admin oluşturuldu: {$email} / {$password}  (ilk girişte şifreyi değiştirin)");
    }
}
