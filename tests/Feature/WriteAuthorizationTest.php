<?php

use App\Models\User;
use Bale\GupaPanel\Livewire\Pages\Blacklist;
use Bale\GupaPanel\Livewire\Pages\FalsePositiveReview;
use Bale\GupaPanel\Livewire\Pages\KnownCrawler;
use Bale\GupaPanel\Livewire\Pages\KnownCrawler\Section\KnownCrawlerTable;
use Bale\GupaPanel\Livewire\Pages\Whitelist;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

beforeEach(function () {
    foreach (['blacklist', 'whitelist', 'known-crawler'] as $feature) {
        Permission::findOrCreate("gupa-panel.{$feature}.read", 'web');
    }

    $this->actingAs(User::factory()->create()->givePermissionTo(Permission::all()));
});

it('menolak form dari pemegang izin baca saja', function (string $form) {
    Livewire::test($form)->assertForbidden();
})->with([Blacklist\Form::class, Whitelist\Form::class, KnownCrawler\Form::class]);

it('menolak aksi whitelist dan buka blokir dari pemegang izin baca saja', function (string $component, string $method, array $params) {
    Livewire::test($component)->call($method, ...$params)->assertForbidden();
})->with([
    [KnownCrawlerTable::class, 'addToWhitelist', ['id']],
    [FalsePositiveReview::class, 'whitelistSelected', []],
    [FalsePositiveReview::class, 'unblockOnly', []],
]);
