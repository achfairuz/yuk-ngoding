<?php

use App\Models\PricingPackage;
use App\Support\WhatsApp;

test('pricing section shows active packages with a WhatsApp order link', function () {
    config(['yukngoding.whatsapp' => '6287784213202']);

    $package = PricingPackage::factory()->popular()->create([
        'category' => 'Web App',
        'name' => 'Starter',
        'price' => 2500000,
        'price_note' => 'mulai dari',
        'features' => "Login\nDashboard admin",
    ]);

    $expectedUrl = 'https://wa.me/6287784213202?text='
        .rawurlencode('Halo Yuk Ngoding, saya ingin pesan paket Starter (Web App).');

    $this->withSession(['locale' => 'id'])
        ->get('/')
        ->assertOk()
        ->assertSee('id="pricing"', false)
        ->assertSee('href="#pricing"', false)
        ->assertSee('Daftar Harga')
        ->assertSee('Starter')
        ->assertSee('Rp 2.500.000')
        ->assertSee('Dashboard admin')
        ->assertSee('Populer')
        ->assertSee('Pesan via WhatsApp')
        ->assertSee(e($expectedUrl), false);

    app()->setLocale('id');
    expect($package->whatsappUrl())->toBe($expectedUrl);
});

test('inactive packages are not shown on the landing page', function () {
    PricingPackage::factory()->create(['name' => 'Paket Tampil']);
    PricingPackage::factory()->inactive()->create(['name' => 'Paket Tersembunyi']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Paket Tampil')
        ->assertDontSee('Paket Tersembunyi');
});

test('pricing section is hidden when there are no active packages', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('id="pricing"', false);
});

test('whatsapp links use the configured number', function () {
    config(['yukngoding.whatsapp' => '+62 811-0000-111']);

    expect(WhatsApp::number())->toBe('628110000111')
        ->and(WhatsApp::url())->toBe('https://wa.me/628110000111')
        ->and(WhatsApp::url('Halo kak & tim'))->toBe('https://wa.me/628110000111?text=Halo%20kak%20%26%20tim');

    $this->get('/')
        ->assertOk()
        ->assertSee('https://wa.me/628110000111?text=', false)
        ->assertDontSee('wa.me/6287784213202', false);
});
