<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email'    => env('SEED_ADMIN_EMAIL') ?: 'admin@telkomuniversity.ac.id',
                'name'     => env('SEED_ADMIN_NAME') ?: 'Admin IT Support',
                'password' => env('SEED_ADMIN_PASSWORD') ?: 'password',
                'role'     => User::ROLE_ADMIN,
            ],
            [
                'email'    => env('SEED_USER_EMAIL') ?: 'user@telkomuniversity.ac.id',
                'name'     => env('SEED_USER_NAME') ?: 'Staff User',
                'password' => env('SEED_USER_PASSWORD') ?: 'password',
                'role'     => User::ROLE_USER,
            ],
            [
                'email'    => 'admin@helpdesk.test',
                'name'     => 'Admin Helpdesk',
                'password' => 'password123',
                'role'     => User::ROLE_ADMIN,
            ],
            [
                'email'    => 'viewer@helpdesk.test',
                'name'     => 'Viewer Helpdesk',
                'password' => 'viewer123',
                'role'     => User::ROLE_VIEWER,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrNew(['email' => $account['email']]);
            $user->fill([
                'name'     => $account['name'],
                'password' => Hash::make($account['password']),
            ]);
            $user->role = $account['role'];
            $user->email_verified_at ??= now();
            $user->save();
        }
    }
}
