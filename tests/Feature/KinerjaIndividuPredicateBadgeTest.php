<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('penilaian individu page renders colored predicate badges matching each score tier', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('individu.index'));

    $response
        ->assertOk()
        ->assertSee('Keterangan Predikat Kinerja')
        ->assertSee('bg-emerald-100 text-emerald-800 ring-emerald-600/20', false)
        ->assertSee('Sangat Baik')
        ->assertSee('91–100')
        ->assertSee('bg-sky-100 text-sky-800 ring-sky-600/20', false)
        ->assertSee('Baik')
        ->assertSee('76–<91')
        ->assertSee('bg-amber-100 text-amber-800 ring-amber-600/20', false)
        ->assertSee('Cukup')
        ->assertSee('61–<76')
        ->assertSee('bg-rose-100 text-rose-800 ring-rose-600/20', false)
        ->assertSee('Kurang')
        ->assertSee('≤60');
});
