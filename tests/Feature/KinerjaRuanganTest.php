<?php

use App\Models\KinerjaRuangan;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('kinerja ruangan index and create pages render expected form fields and predicate badges', function () {
    $supervisor = User::factory()->create(['name' => 'Ns. Ratna']);
    Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);

    $this->actingAs($supervisor)
        ->get(route('ruangan.index'))
        ->assertOk()
        ->assertSee('Kinerja Ruangan')
        ->assertSee('Keterangan Predikat Kinerja')
        ->assertSee('Sangat Baik')
        ->assertSee('Kurang');

    $this->actingAs($supervisor)
        ->get(route('ruangan.create'))
        ->assertOk()
        ->assertSee('Input Kinerja Ruangan')
        ->assertSee('Ns. Ratna')
        ->assertSee('Ruang Mawar')
        ->assertSee('name="tanggal_supervisi"', false)
        ->assertSee('name="ruangan_id"', false)
        ->assertSee('name="jumlah_pasien"', false)
        ->assertSee('name="tempat_tidur_tersedia"', false)
        ->assertSee('name="jumlah_rekam_medis_24_jam"', false)
        ->assertSee('name="jumlah_asesmen_awal_keperawatan"', false)
        ->assertSee('name="jumlah_kepatuhan_ews"', false)
        ->assertSee('name="jumlah_discharge_planning"', false)
        ->assertSee('name="jumlah_gelang_identitas"', false)
        ->assertSee('name="jumlah_komunikasi_ppa_diamati"', false)
        ->assertSee('name="jumlah_komunikasi_efektif"', false)
        ->assertSee('name="jumlah_asesmen_ulang_resiko_jatuh"', false);
});

test('storing kinerja ruangan calculates score, assigns supervisor, and blocks deleting used ruangan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $supervisor = User::factory()->create(['role' => 'petugas', 'name' => 'Ns. Ratna']);
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);

    $response = $this->actingAs($supervisor)->post(route('ruangan.store'), [
        'ruangan_id' => $ruangan->id,
        'tanggal_supervisi' => '2026-12-08',
        'jumlah_pasien' => 10,
        'tempat_tidur_tersedia' => 12,
        'jumlah_rekam_medis_24_jam' => 10,
        'jumlah_asesmen_awal_keperawatan' => 10,
        'jumlah_kepatuhan_ews' => 10,
        'jumlah_discharge_planning' => 10,
        'jumlah_gelang_identitas' => 10,
        'jumlah_komunikasi_ppa_diamati' => 5,
        'jumlah_komunikasi_efektif' => 5,
        'jumlah_asesmen_ulang_resiko_jatuh' => 10,
    ]);

    $response
        ->assertRedirect(route('ruangan.index'))
        ->assertSessionHas('status', 'Penilaian kinerja ruangan berhasil disimpan.');

    $record = KinerjaRuangan::query()->firstOrFail();
    expect($record->supervisor_id)->toBe($supervisor->id)
        ->and((float) $record->skor_akhir)->toBe(100.0);

    $this->actingAs($admin)
        ->delete(route('master-data.ruangan.destroy', $ruangan))
        ->assertRedirect(route('master-data.ruangan.index'))
        ->assertSessionHas('status', 'Ruangan tidak dapat dihapus karena masih digunakan oleh tim, pegawai, atau kinerja ruangan.');
});

test('kinerja ruangan validates effective communication count and supports search and date filters', function () {
    $supervisorA = User::factory()->create(['name' => 'Dr. Ratna']);
    $supervisorB = User::factory()->create(['name' => 'Ns. Hendra']);
    $ruanganA = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $ruanganB = Ruangan::query()->create(['kode_ruangan' => 'R-02', 'nama_ruangan' => 'Ruang Melati']);

    $this->actingAs($supervisorA)
        ->from(route('ruangan.create'))
        ->post(route('ruangan.store'), [
            'ruangan_id' => $ruanganA->id,
            'tanggal_supervisi' => '2026-12-08',
            'jumlah_pasien' => 10,
            'tempat_tidur_tersedia' => 12,
            'jumlah_rekam_medis_24_jam' => 8,
            'jumlah_asesmen_awal_keperawatan' => 8,
            'jumlah_kepatuhan_ews' => 8,
            'jumlah_discharge_planning' => 8,
            'jumlah_gelang_identitas' => 8,
            'jumlah_komunikasi_ppa_diamati' => 4,
            'jumlah_komunikasi_efektif' => 6,
            'jumlah_asesmen_ulang_resiko_jatuh' => 8,
        ])
        ->assertRedirect(route('ruangan.create'))
        ->assertSessionHasErrors('jumlah_komunikasi_efektif');

    KinerjaRuangan::query()->create([
        'ruangan_id' => $ruanganA->id,
        'supervisor_id' => $supervisorA->id,
        'tanggal_supervisi' => '2026-12-08',
        'jumlah_pasien' => 10,
        'tempat_tidur_tersedia' => 12,
        'jumlah_rekam_medis_24_jam' => 8,
        'jumlah_asesmen_awal_keperawatan' => 8,
        'jumlah_kepatuhan_ews' => 8,
        'jumlah_discharge_planning' => 8,
        'jumlah_gelang_identitas' => 8,
        'jumlah_komunikasi_ppa_diamati' => 10,
        'jumlah_komunikasi_efektif' => 5,
        'jumlah_asesmen_ulang_resiko_jatuh' => 8,
        'skor_akhir' => 75.71,
    ]);
    KinerjaRuangan::query()->create([
        'ruangan_id' => $ruanganB->id,
        'supervisor_id' => $supervisorB->id,
        'tanggal_supervisi' => '2026-11-15',
        'jumlah_pasien' => 5,
        'tempat_tidur_tersedia' => 8,
        'jumlah_rekam_medis_24_jam' => 2,
        'jumlah_asesmen_awal_keperawatan' => 2,
        'jumlah_kepatuhan_ews' => 2,
        'jumlah_discharge_planning' => 2,
        'jumlah_gelang_identitas' => 2,
        'jumlah_komunikasi_ppa_diamati' => 5,
        'jumlah_komunikasi_efektif' => 2,
        'jumlah_asesmen_ulang_resiko_jatuh' => 2,
        'skor_akhir' => 40.00,
    ]);

    $this->actingAs($supervisorA)
        ->get(route('ruangan.index', ['search' => 'Mawar', 'tanggal_dari' => '2026-12-01']))
        ->assertOk()
        ->assertSee('Ruang Mawar')
        ->assertSee('75.71')
        ->assertDontSee('Ruang Melati');
});
