<?php

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function superAdminUser(array $overrides = []): User
{
    return User::create(array_merge([
        'user_id'            => 9,
        'username'           => 'superadmin',
        'email'              => 'sa@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'super_admin',
        'email_verified_at'  => now(),
    ], $overrides));
}

it('menolak akses dashboard log bagi admin biasa', function () {
    User::create([
        'user_id'            => 8,
        'username'           => 'admin',
        'email'              => 'admin@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'admin',
    ]);

    $response = $this->withSession([
        'auth_user_id'   => 8,
        'auth_user_role' => 'admin',
    ])->get(route('admin.logs.dashboard'));
    $response->assertStatus(302);
});

it('menolak akses dashboard log bagi warga', function () {
    User::create([
        'user_id'            => 7,
        'username'           => 'warga',
        'email'              => 'warga@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'warga',
        'phone_number'       => '08123456789',
    ]);

    $response = $this->withSession([
        'auth_user_id'   => 7,
        'auth_user_role' => 'warga',
    ])->get(route('admin.logs.dashboard'));
    $response->assertStatus(302);
});

it('mengizinkan super_admin mengakses dashboard log', function () {
    superAdminUser();

    $response = $this->withSession([
        'auth_user_id'   => 9,
        'auth_user_role' => 'super_admin',
    ])->get(route('admin.logs.dashboard'));
    $response->assertStatus(200)
        ->assertSee('Dashboard Log Sistem');
});

it('mencatat log login dan last_seen_at saat warga masuk', function () {
    $user = User::create([
        'user_id'            => 6,
        'username'           => 'budi',
        'email'              => 'budi@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'warga',
        'phone_number'       => '08123456789',
        'full_name'          => 'Budi',
    ]);

    $response = $this->post(route('warga.login.post'), [
        'phone_number' => '08123456789',
    ]);
    $response->assertRedirect(route('warga.reports.create'));

    expect(SystemLog::where('action', 'login')
        ->where('entity_type', 'users')
        ->where('entity_id', $user->user_id)->count())->toBe(1);

    expect(\Illuminate\Support\Facades\DB::table('users')->where('user_id', $user->user_id)->value('last_seen_at'))->not->toBeNull();
});

it('SystemLog::record mencatat peristiwa ke tabel system_logs', function () {
    $actor = User::create([
        'username'           => 'actor',
        'email'              => 'actor@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'admin',
    ]);

    SystemLog::record(
        'account_created',
        'users',
        5,
        ['role' => 'admin'],
        $actor->user_id
    );

    $log = SystemLog::where('action', 'account_created')
        ->where('entity_type', 'users')
        ->where('entity_id', 5)
        ->first();

    expect($log)->not->toBeNull();
    expect($log->details)->toBe(['role' => 'admin']);
    expect($log->actor_user_id)->toBe($actor->user_id);
});
