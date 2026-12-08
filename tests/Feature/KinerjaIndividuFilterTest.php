<?php

use App\Models\KinerjaIndividu;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('penilaian individu single search matches pegawai, ruangan, tim, supervisor, and shift', function () {
    $supervisorA = User::factory()->create(['name' => 'Dr. Ratna']);
    $supervisorB = User::factory()->create(['name' => 'Ns. Hendra']);
    $ruanganA = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $ruanganB = Ruangan::query()->create(['kode_ruangan' => 'R-02', 'nama_ruangan' => 'Ruang Melati']);
    $timA = Tim::query()->create(['nama_tim' => 'Tim Alpha', 'ruangan_id' => $ruanganA->id]);
    $timB = Tim::query()->create(['nama_tim' => 'Tim Beta', 'ruangan_id' => $ruanganB->id]);

    $pegawaiAni = Pegawai::query()->create(['nama_pegawai' => 'Ani Wijaya', 'ruangan_id' => $ruanganA->id, 'tim_id' => $timA->id]);
    $pegawaiBudi = Pegawai::query()->create(['nama_pegawai' => 'Budi Santoso', 'ruangan_id' => $ruanganB->id, 'tim_id' => $timB->id]);

    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawaiAni->id,
        'supervisor_id' => $supervisorA->id,
        'tanggal_supervisi' => '2026-12-01',
        'shift_kerja' => 'Pagi',
        'jam_kedatangan' => '07:00',
        'jam_kepulangan' => '14:00',
        'skor_akhir' => 95,
    ]);
    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawaiBudi->id,
        'supervisor_id' => $supervisorB->id,
        'tanggal_supervisi' => '2026-11-15',
        'shift_kerja' => 'Malam',
        'jam_kedatangan' => '21:00',
        'jam_kepulangan' => '07:00',
        'skor_akhir' => 60.50,
    ]);

    foreach (['Ani', 'Ruang Mawar', 'Tim Alpha', 'Ratna', 'Pagi'] as $keyword) {
        $this->actingAs($supervisorA)
            ->get(route('individu.index', ['search' => $keyword]))
            ->assertOk()
            ->assertSee('Ani Wijaya')
            ->assertDontSee('Budi Santoso');
    }
});

test('penilaian individu combines search input and date range box in one form', function () {
    $user = User::factory()->create();
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $tim = Tim::query()->create(['nama_tim' => 'Tim Mawar', 'ruangan_id' => $ruangan->id]);
    $pegawai = Pegawai::query()->create(['nama_pegawai' => 'Ani Wijaya', 'ruangan_id' => $ruangan->id, 'tim_id' => $tim->id]);

    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawai->id,
        'supervisor_id' => $user->id,
        'tanggal_supervisi' => '2026-12-01',
        'shift_kerja' => 'Pagi',
        'jam_kedatangan' => '07:00',
        'jam_kepulangan' => '14:00',
        'skor_akhir' => 92,
    ]);
    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawai->id,
        'supervisor_id' => $user->id,
        'tanggal_supervisi' => '2026-11-15',
        'shift_kerja' => 'Siang',
        'jam_kedatangan' => '14:00',
        'jam_kepulangan' => '21:00',
        'skor_akhir' => 80,
    ]);

    $this->actingAs($user)
        ->get(route('individu.index', [
            'search' => 'Ani',
            'tanggal_dari' => '2026-12-01',
            'tanggal_sampai' => '2026-12-04',
        ]))
        ->assertOk()
        ->assertSee('92.00')
        ->assertDontSee('80.00')
        ->assertDontSee('Filter Tanggal')
        ->assertSee('id="individu-search"', false)
        ->assertSee('id="tanggal_dari"', false)
        ->assertSee('id="tanggal_sampai"', false)
        ->assertSee('>Reset</a>', false);

    $this->actingAs($user)
        ->from(route('individu.index'))
        ->get(route('individu.index', ['tanggal_dari' => '2026-12-10', 'tanggal_sampai' => '2026-12-01']))
        ->assertRedirect(route('individu.index'))
        ->assertSessionHasErrors('tanggal_sampai');
});
