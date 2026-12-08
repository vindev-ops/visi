<?php

use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('petugas can view ruangan and tim lists without create, edit, or delete controls', function () {
    $petugas = User::factory()->create(['role' => 'petugas']);
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $tim = Tim::query()->create(['nama_tim' => 'Tim Mawar', 'ruangan_id' => $ruangan->id]);

    $this->actingAs($petugas)
        ->get(route('master-data.ruangan.index'))
        ->assertOk()
        ->assertSee('Ruang Mawar')
        ->assertDontSee('Tambah Ruangan')
        ->assertDontSee('>Aksi</th>', false)
        ->assertDontSee('Edit ruangan')
        ->assertDontSee('Hapus ruangan');

    $this->actingAs($petugas)
        ->get(route('master-data.tim.index'))
        ->assertOk()
        ->assertSee('Tim Mawar')
        ->assertDontSee('Tambah Tim')
        ->assertDontSee('>Aksi</th>', false)
        ->assertDontSee('Edit tim')
        ->assertDontSee('Hapus tim');
});

test('petugas is forbidden from creating, editing, or deleting ruangan and tim', function () {
    $petugas = User::factory()->create(['role' => 'petugas']);
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $tim = Tim::query()->create(['nama_tim' => 'Tim Mawar', 'ruangan_id' => $ruangan->id]);

    $this->actingAs($petugas)->get(route('master-data.ruangan.create'))->assertForbidden();
    $this->actingAs($petugas)->post(route('master-data.ruangan.store'), [
        'kode_ruangan' => 'R-02',
        'nama_ruangan' => 'Ruang Melati',
    ])->assertForbidden();
    $this->actingAs($petugas)->get(route('master-data.ruangan.edit', $ruangan))->assertForbidden();
    $this->actingAs($petugas)->put(route('master-data.ruangan.update', $ruangan), [
        'kode_ruangan' => 'R-01',
        'nama_ruangan' => 'Ruang Mawar Baru',
    ])->assertForbidden();
    $this->actingAs($petugas)->delete(route('master-data.ruangan.destroy', $ruangan))->assertForbidden();

    $this->actingAs($petugas)->get(route('master-data.tim.create'))->assertForbidden();
    $this->actingAs($petugas)->post(route('master-data.tim.store'), [
        'nama_tim' => 'Tim Melati',
        'ruangan_id' => $ruangan->id,
    ])->assertForbidden();
    $this->actingAs($petugas)->get(route('master-data.tim.edit', $tim))->assertForbidden();
    $this->actingAs($petugas)->put(route('master-data.tim.update', $tim), [
        'nama_tim' => 'Tim Mawar Baru',
        'ruangan_id' => $ruangan->id,
    ])->assertForbidden();
    $this->actingAs($petugas)->delete(route('master-data.tim.destroy', $tim))->assertForbidden();
});

test('admin can manage ruangan and tim and petugas can still manage pegawai', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $petugas = User::factory()->create(['role' => 'petugas']);
    $ruangan = Ruangan::query()->create(['kode_ruangan' => 'R-01', 'nama_ruangan' => 'Ruang Mawar']);
    $tim = Tim::query()->create(['nama_tim' => 'Tim Mawar', 'ruangan_id' => $ruangan->id]);

    $this->actingAs($admin)
        ->get(route('master-data.ruangan.index'))
        ->assertOk()
        ->assertSee('Tambah Ruangan')
        ->assertSee('>Aksi</th>', false);

    $this->actingAs($admin)
        ->get(route('master-data.tim.index'))
        ->assertOk()
        ->assertSee('Tambah Tim')
        ->assertSee('>Aksi</th>', false);

    $this->actingAs($admin)->get(route('master-data.ruangan.create'))->assertOk();
    $this->actingAs($admin)->get(route('master-data.tim.create'))->assertOk();

    $this->actingAs($petugas)
        ->post(route('master-data.pegawai.store'), [
            'nama_pegawai' => 'Siti Aminah',
            'ruangan_id' => $ruangan->id,
            'tim_id' => $tim->id,
        ])
        ->assertRedirect(route('master-data.pegawai.index'));

    expect(Pegawai::query()->where('nama_pegawai', 'Siti Aminah')->exists())->toBeTrue();
});
