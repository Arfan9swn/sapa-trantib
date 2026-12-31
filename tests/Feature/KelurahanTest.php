<?php

use App\Models\Cat;
use App\Models\Kelurahan;
use App\Models\NewResidenceReport;
use App\Models\Reps;
use App\Models\RT;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class)->in('Feature');

function kelurahanSuperAdmin(array $overrides = []): User
{
    return User::create(array_merge([
        'username'           => 'superadmin_'.Str::random(6),
        'email'              => Str::random(8).'@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'super_admin',
        'email_verified_at'  => now(),
    ], $overrides));
}

function kelurahanAdmin(array $overrides = []): User
{
    return User::create(array_merge([
        'username'           => 'admin_'.Str::random(6),
        'email'              => Str::random(8).'@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'admin',
        'email_verified_at'  => now(),
    ], $overrides));
}

function kelurahanWarga(array $overrides = []): User
{
    return User::create(array_merge([
        'username'           => 'warga_'.Str::random(6),
        'email'              => Str::random(8).'@example.com',
        'password_hash'      => Hash::make('password'),
        'role'               => 'warga',
        'email_verified_at'  => now(),
        'phone_number'       => '08'.Str::random(10),
    ], $overrides));
}

function makeKelurahan(array $attributes = []): Kelurahan
{
    return Kelurahan::create(array_merge([
        'nama'     => 'Kelurahan '.Str::random(5),
        'kode'     => 'KL-'.Str::upper(Str::random(4)),
        'is_active'=> true,
    ], $attributes));
}

it('menampilkan daftar kelurahan bagi super_admin', function () {
    $k = makeKelurahan();

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->get(route('kelurahans.index'));

    $response->assertStatus(200)
        ->assertSee($k->nama)
        ->assertSee('Kelola Kelurahan');
});

it('menolak akses daftar kelurahan bagi admin', function () {
    kelurahanAdmin();

    $response = $this->withSession([
        'auth_user_id'   => 91,
        'auth_user_role' => 'admin',
    ])->get(route('kelurahans.index'));

    $response->assertStatus(302);
});

it('menolak akses daftar kelurahan bagi warga', function () {
    kelurahanWarga();

    $response = $this->withSession([
        'auth_user_id'   => 92,
        'auth_user_role' => 'warga',
    ])->get(route('kelurahans.index'));

    $response->assertStatus(302);
});

it('super_admin dapat membuat kelurahan baru', function () {
    kelurahanSuperAdmin();

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->post(route('kelurahans.store'), [
        'nama'      => 'Kelurahan Baru',
        'kode'      => 'KL-BAR',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('kelurahans.index'))
        ->assertSessionHas('success');

    expect(Kelurahan::where('kode', 'KL-BAR')->value('nama'))->toBe('Kelurahan Baru');
    expect(Kelurahan::where('kode', 'KL-BAR')->value('is_active'))->toBe(true);
});

it('menolak kode kelurahan duplikat saat membuat kelurahan', function () {
    kelurahanSuperAdmin();
    makeKelurahan(['kode' => 'KL-DUP']);

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->post(route('kelurahans.store'), [
        'nama'      => 'Lain',
        'kode'      => 'KL-DUP',
        'is_active' => '1',
    ]);

    $response->assertSessionHasErrors('kode');
});

it('super_admin dapat memperbarui kelurahan', function () {
    kelurahanSuperAdmin();
    $kelurahan = makeKelurahan();

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->put(route('kelurahans.update', $kelurahan->kelurahan_id), [
        'nama'      => 'Diubah',
        'kode'      => $kelurahan->kode,
        'is_active' => '0',
    ]);

    $response->assertRedirect(route('kelurahans.index'));
    expect($kelurahan->refresh()->nama)->toBe('Diubah');
    expect($kelurahan->is_active)->toBe(false);
});

it('melarang menghapus kelurahan yang masih memiliki RT', function () {
    kelurahanSuperAdmin();
    $kelurahan = makeKelurahan();
    \App\Models\RT::create([
        'kelurahan_id' => $kelurahan->kelurahan_id,
        'rt_number'    => '005',
        'head_name'    => 'Kepala 005',
    ]);

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->delete(route('kelurahans.destroy', $kelurahan->kelurahan_id));

    $response->assertRedirect()->assertSessionHas('error');
    expect(Kelurahan::find($kelurahan->kelurahan_id))->not->toBeNull();
});

it('melarang menghapus kelurahan yang masih memiliki laporan', function () {
    kelurahanSuperAdmin();
    $kelurahan = makeKelurahan();
    $cat = \App\Models\Cat::create(['name' => 'Kategori '.Str::random(5)]);
    Reps::create([
        'kelurahan_id'         => $kelurahan->kelurahan_id,
        'reference_code'       => 'WRG-TEST1',
        'title'                => 'Laporan uji',
        'description'          => 'desc',
        'category_id'          => $cat->category_id,
        'sub_category_id'      => null,
        'status'               => 'pending',
        'reporter_name'        => 'Warga',
        'reporter_location'    => 'loc',
        'reporter_rt'          => 1,
        'submitted_at'         => now(),
    ]);

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->delete(route('kelurahans.destroy', $kelurahan->kelurahan_id));

    $response->assertRedirect()->assertSessionHas('error');
    expect(Kelurahan::find($kelurahan->kelurahan_id))->not->toBeNull();
});

it('super_admin dapat menghapus kelurahan yang kosong', function () {
    kelurahanSuperAdmin();
    $kelurahan = makeKelurahan();

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->delete(route('kelurahans.destroy', $kelurahan->kelurahan_id));

    $response->assertRedirect(route('kelurahans.index'))
        ->assertSessionHas('success');
    expect(Kelurahan::find($kelurahan->kelurahan_id))->toBeNull();
});

it('warga dapat mengajukan laporan insiden dengan kelurahan (termasuk kelurahan lain)', function () {
    $user = kelurahanWarga();
    $k1 = makeKelurahan(['nama' => 'Kelurahan Satu', 'kode' => 'KL-01']);
    $k2 = makeKelurahan(['nama' => 'Kelurahan Dua', 'kode' => 'KL-02']);
    $rt1 = RT::create(['kelurahan_id' => $k1->kelurahan_id, 'rt_number' => '01', 'head_name' => 'Kepala 1']);
    $rt2 = RT::create(['kelurahan_id' => $k2->kelurahan_id, 'rt_number' => '02', 'head_name' => 'Kepala 2']);
    $cat = Cat::create(['name' => 'Kategori '.Str::random(5)]);

    $response = $this->withSession([
        'auth_user_id'   => $user->user_id,
        'auth_user_role' => 'warga',
    ])->post(route('warga.reports.store'), [
        'kelurahan_id'         => $k1->kelurahan_id,
        'reporter_rt'          => $rt2->rt_number,
        'title'                => 'Tes lintas kelurahan',
        'description'          => 'desc',
        'category_id'          => $cat->category_id,
        'sub_category_id'      => null,
        'status'               => 'pending',
        'reporter_name'        => 'Warga Uji',
        'reporter_phone_number'=> '08123456789',
        'reporter_location'    => 'lokasi',
        'latitude'             => '-1.2',
        'longitude'            => '116.8',
    ]);

    $response->assertRedirect(route('reports.admin'))->assertSessionHas('success');

    $report = Reps::where('title', 'Tes lintas kelurahan')->first();
    expect($report)->not->toBeNull();
    expect($report->kelurahan_id)->toBe($k1->kelurahan_id);
    expect($report->reporter_rt)->toBe(2);

    $show = $this->withSession([
        'auth_user_id'   => 92,
        'auth_user_role' => 'warga',
    ])->get(route('reports.show', $report->report_id));
    $show->assertStatus(200)->assertSee('Kelurahan Satu');
});

it('warga laporan insiden gagal jika kelurahan_id tidak diisi', function () {
    kelurahanWarga();
    makeKelurahan();

    $response = $this->withSession([
        'auth_user_id'   => 92,
        'auth_user_role' => 'warga',
    ])->post(route('warga.reports.store'), [
        'reporter_rt'          => '001',
        'title'                => 'Tanpa kelurahan',
        'description'          => 'desc',
        'category_id'          => Cat::create(['name' => 'Kategori '.Str::random(5)])->category_id,
        'status'               => 'pending',
        'reporter_name'        => 'Warga Uji',
    ]);

    $response->assertRedirect()->assertSessionHasErrors('kelurahan_id');
});

it('warga dapat mengajukan laporan penduduk baru dengan kelurahan', function () {
    $user = kelurahanWarga();
    $k = makeKelurahan(['kode' => 'KL-WN']);

    $response = $this->withSession([
        'auth_user_id'   => $user->user_id,
        'auth_user_role' => 'warga',
    ])->post(route('warga.reports.store.new-residence'), [
        'nik'            => $nik = '1'.Str::random(15),
        'nama'           => 'Warga Baru',
        'nomor_telepon'  => '08123456789',
        'alamat'         => 'Alamat uji',
        'kelurahan_id'   => $k->kelurahan_id,
    ]);

    $response->assertRedirect(route('warga.reports.new-residence.index'))
        ->assertSessionHas('success');

    expect(NewResidenceReport::where('nik', $nik)->value('kelurahan_id'))
        ->toBe($k->kelurahan_id);
});

it('dua kelurahan boleh masing-masing memiliki RT 001', function () {
    $user = kelurahanSuperAdmin();
    $k1 = makeKelurahan(['kode' => 'KL-AAA']);
    $k2 = makeKelurahan(['kode' => 'KL-BBB']);

    $this->withSession([
        'auth_user_id'   => $user->user_id,
        'auth_user_role' => 'super_admin',
    ])->post(route('rts.store'), [
        'kelurahan_id' => $k1->kelurahan_id,
        'rt_number'    => '001',
        'head_name'    => 'Kepala A',
    ]);

    $this->withSession([
        'auth_user_id'   => $user->user_id,
        'auth_user_role' => 'super_admin',
    ])->post(route('rts.store'), [
        'kelurahan_id' => $k2->kelurahan_id,
        'rt_number'    => '001',
        'head_name'    => 'Kepala B',
    ]);

    expect(\App\Models\RT::where('kelurahan_id', $k1->kelurahan_id)->where('rt_number', '001')->count())->toBe(1);
    expect(\App\Models\RT::where('kelurahan_id', $k2->kelurahan_id)->where('rt_number', '001')->count())->toBe(1);
});

it('tidak boleh dua RT dengan nomor sama dalam satu kelurahan', function () {
    $user = kelurahanSuperAdmin();
    $k = makeKelurahan(['kode' => 'KL-CCC']);

    $this->withSession([
        'auth_user_id'   => $user->user_id,
        'auth_user_role' => 'super_admin',
    ])->post(route('rts.store'), [
        'kelurahan_id' => $k->kelurahan_id,
        'rt_number'    => '001',
        'head_name'    => 'Kepala',
    ]);

    $response = $this->withSession([
        'auth_user_id'   => $user->user_id,
        'auth_user_role' => 'super_admin',
    ])->post(route('rts.store'), [
        'kelurahan_id' => $k->kelurahan_id,
        'rt_number'    => '001',
        'head_name'    => 'Kepala Lagi',
    ]);

    $response->assertSessionHasErrors('rt_number');
});

it('halaman statistik tetap bisa diakses tanpa filter kelurahan', function () {
    kelurahanSuperAdmin();
    makeKelurahan();

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->get(route('statistics'));

    $response->assertStatus(200)->assertSee('Statistika Insiden');
});

it('halaman statistik bisa difilter per kelurahan', function () {
    kelurahanSuperAdmin();
    $k = makeKelurahan(['kode' => 'KL-ST']);

    $response = $this->withSession([
        'auth_user_id'   => 90,
        'auth_user_role' => 'super_admin',
    ])->get(route('statistics', ['kelurahan_id' => $k->kelurahan_id]));

    $response->assertStatus(200)->assertSee($k->nama);
});
