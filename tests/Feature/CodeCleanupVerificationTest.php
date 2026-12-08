<?php

use App\Models\KinerjaIndividu;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('sidebar renders consistent menu labels, icon classes, and active kinerja ruangan link', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->get(route('dashboard'));

    $response
        ->assertOk()
        ->assertSee('Data Ruangan')
        ->assertSee('Daftar User')
        ->assertSee(route('ruangan.index'), false)
        ->assertDontSee('Segera')
        ->assertDontSee('text-gray-800 dark:text-white', false);
});

test('master data index pages render accessible action buttons and grouped search results', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $ruanganA = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $ruanganB = Ruangan::query()->create(['kode_ruangan' => 'R-02', 'nama_ruangan' => 'Ruang Melati']);
    $timA = Tim::query()->create(['nama_tim' => 'Tim Alpha', 'ruangan_id' => $ruanganA->id]);
    $timB = Tim::query()->create(['nama_tim' => 'Tim Beta', 'ruangan_id' => $ruanganB->id]);
    Pegawai::query()->create(['nama_pegawai' => 'Siti Aminah', 'ruangan_id' => $ruanganA->id, 'tim_id' => $timA->id]);
    Pegawai::query()->create(['nama_pegawai' => 'Budi Prasetyo', 'ruangan_id' => $ruanganB->id, 'tim_id' => $timB->id]);

    $this->actingAs($admin)
        ->get(route('master-data.ruangan.index', ['search' => 'Mawar']))
        ->assertOk()
        ->assertSee('Ruang Mawar')
        ->assertDontSee('Ruang Melati')
        ->assertSee('aria-label="Edit ruangan Ruang Mawar"', false)
        ->assertSee('aria-label="Hapus ruangan Ruang Mawar"', false);

    $this->actingAs($admin)
        ->get(route('master-data.tim.index', ['search' => 'Alpha']))
        ->assertOk()
        ->assertSee('Tim Alpha')
        ->assertDontSee('Tim Beta')
        ->assertSee('aria-label="Edit tim Tim Alpha"', false)
        ->assertSee('aria-label="Hapus tim Tim Alpha"', false);

    $this->actingAs($admin)
        ->get(route('master-data.pegawai.index', ['search' => 'Mawar']))
        ->assertOk()
        ->assertSee('Siti Aminah')
        ->assertDontSee('Budi Prasetyo')
        ->assertSee('aria-label="Edit pegawai Siti Aminah"', false)
        ->assertSee('aria-label="Hapus pegawai Siti Aminah"', false);
});

test('manajemen user shows reset button only when filters are active', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('manajemen-user.index'))
        ->assertOk()
        ->assertDontSee('>Reset</a>', false);

    $this->actingAs($admin)
        ->get(route('manajemen-user.index', ['role' => 'admin']))
        ->assertOk()
        ->assertSee('>Reset</a>', false)
        ->assertSee('ring-emerald-600/20', false);

    $this->actingAs($admin)
        ->get(route('manajemen-user.index', ['search' => 'tidak-ada-user']))
        ->assertOk()
        ->assertSee('Belum ada akun yang cocok')
        ->assertSee('bg-emerald-50 text-emerald-700', false);
});

test('edit views and auth password views render consistent icons, backgrounds, and toggles', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $tim = Tim::query()->create(['nama_tim' => 'Tim Mawar', 'ruangan_id' => $ruangan->id]);
    $pegawai = Pegawai::query()->create(['nama_pegawai' => 'Siti Aminah', 'ruangan_id' => $ruangan->id, 'tim_id' => $tim->id]);

    foreach ([
        route('master-data.ruangan.edit', $ruangan),
        route('master-data.tim.edit', $tim),
        route('master-data.pegawai.edit', $pegawai),
    ] as $editUrl) {
        $this->actingAs($admin)
            ->get($editUrl)
            ->assertOk()
            ->assertDontSee('← Kembali')
            ->assertSee('M15.75 19.5 8.25 12l7.5-7.5', false);
    }
});

test('auth password views render consistent backgrounds and password toggles', function () {
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('bg-stone-50', false);

    $this->get(route('password.reset', ['token' => 'sample-token']))
        ->assertOk()
        ->assertSee('bg-stone-50', false)
        ->assertSee('data-password-toggle="password"', false)
        ->assertSee('data-password-toggle="password_confirmation"', false);
});

test('penilaian individu stores a perfect score of 100.00', function () {
    $user = User::factory()->create();
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-10', 'nama_ruangan' => 'Ruang Anggrek']);
    $tim = Tim::query()->create(['nama_tim' => 'Tim Anggrek', 'ruangan_id' => $ruangan->id]);
    $pegawai = Pegawai::query()->create(['nama_pegawai' => 'Dewi Lestari', 'ruangan_id' => $ruangan->id, 'tim_id' => $tim->id]);

    $response = $this->actingAs($user)->post(route('individu.store'), [
        'tim_id' => $tim->id,
        'pegawai_id' => $pegawai->id,
        'tanggal_supervisi' => '2026-12-04',
        'shift_kerja' => 'Pagi',
        'jam_kedatangan' => '07:00',
        'jam_kepulangan' => '14:00',
        'kebersihan_kerapian' => 10,
        'atribut_seragam' => 5,
        'pelayanan_prima' => 5,
        'kebersihan_tangan' => 5,
        'kepatuhan_apd' => 5,
        'tindakan_sop' => 5,
        'komunikasi_sop' => 5,
    ]);

    $response->assertRedirect(route('individu.index'));

    $assessment = KinerjaIndividu::query()->firstOrFail();
    expect((float) $assessment->skor_akhir)->toBe(100.0);
});
