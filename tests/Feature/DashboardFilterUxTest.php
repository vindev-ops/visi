<?php

use App\Models\KinerjaIndividu;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard keeps filter panel collapsed and omits reset controls when no filter is active', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response
        ->assertOk()
        ->assertSee('id="dashboard-filter-toggle"', false)
        ->assertSee('aria-expanded="false"', false)
        ->assertDontSee('Reset filter')
        ->assertDontSee('>Reset</a>', false);
});

test('dashboard filters by ruangan, keeps filter panel open, shows active chip and reset button', function () {
    $user = User::factory()->create();
    $ruanganA = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $ruanganB = Ruangan::query()->create(['kode_ruangan' => 'R-02', 'nama_ruangan' => 'Ruang Melati']);
    $timA = Tim::query()->create(['nama_tim' => 'Tim Mawar', 'ruangan_id' => $ruanganA->id]);
    $timB = Tim::query()->create(['nama_tim' => 'Tim Melati', 'ruangan_id' => $ruanganB->id]);
    $pegawaiA = Pegawai::query()->create(['nama_pegawai' => 'Ani', 'ruangan_id' => $ruanganA->id, 'tim_id' => $timA->id]);
    $pegawaiB = Pegawai::query()->create(['nama_pegawai' => 'Budi', 'ruangan_id' => $ruanganB->id, 'tim_id' => $timB->id]);

    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawaiA->id,
        'supervisor_id' => $user->id,
        'tanggal_supervisi' => '2026-12-01',
        'shift_kerja' => 'Pagi',
        'jam_kedatangan' => '07:00',
        'jam_kepulangan' => '14:00',
        'skor_akhir' => 95,
    ]);
    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawaiB->id,
        'supervisor_id' => $user->id,
        'tanggal_supervisi' => '2026-12-01',
        'shift_kerja' => 'Pagi',
        'jam_kedatangan' => '07:00',
        'jam_kepulangan' => '14:00',
        'skor_akhir' => 55,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard', ['ruangan_id' => $ruanganA->id]));

    $response
        ->assertOk()
        ->assertSee('aria-expanded="true"', false)
        ->assertSee('Ruangan: Ruang Mawar')
        ->assertDontSee('Reset filter')
        ->assertSee('>Reset</a>', false)
        ->assertSee('Pegawai terdaftar pada ruangan Ruang Mawar')
        ->assertSee('id="dashboard-chart-tooltip"', false)
        ->assertSee('data-chart-label="Des 26"', false)
        ->assertSee('data-chart-average="95,00"', false)
        ->assertSee('data-chart-count="1"', false)
        ->assertViewHas('summaryCards', function (array $cards): bool {
            return $cards[0]['value'] === 1
                && $cards[1]['value'] === 1
                && $cards[3]['value'] === 0;
        });
});

test('dashboard aligns month year with selected tahun and drops mismatched tim for selected ruangan', function () {
    $user = User::factory()->create();
    $ruanganA = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $ruanganB = Ruangan::query()->create(['kode_ruangan' => 'R-02', 'nama_ruangan' => 'Ruang Melati']);
    $timB = Tim::query()->create(['nama_tim' => 'Tim Melati', 'ruangan_id' => $ruanganB->id]);
    $pegawaiA = Pegawai::query()->create(['nama_pegawai' => 'Ani', 'ruangan_id' => $ruanganA->id, 'tim_id' => null]);

    KinerjaIndividu::query()->create([
        'pegawai_id' => $pegawaiA->id,
        'supervisor_id' => $user->id,
        'tanggal_supervisi' => '2025-05-15',
        'shift_kerja' => 'Pagi',
        'jam_kedatangan' => '07:00',
        'jam_kepulangan' => '14:00',
        'skor_akhir' => 88,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard', [
        'tahun' => 2025,
        'bulan' => '2026-05',
        'periode' => 3,
        'ruangan_id' => $ruanganA->id,
        'tim_id' => $timB->id,
    ]));

    $response
        ->assertOk()
        ->assertViewHas('selectedMonth', '2025-05')
        ->assertViewHas('periodMonths', null)
        ->assertViewHas('selectedTimId', null)
        ->assertViewHas('rangeLabel', 'Mei 2025')
        ->assertViewHas('summaryCards', function (array $cards): bool {
            return $cards[1]['value'] === 1;
        });
});
