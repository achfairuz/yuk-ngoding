<?php

use App\Livewire\Pricing\Index;
use App\Models\PricingPackage;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

test('admin can create a pricing package', function () {
    Livewire::test(Index::class)
        ->call('create')
        ->set('category', 'Web App')
        ->set('name', 'Starter')
        ->set('price', '2.500.000')
        ->set('priceNote', 'mulai dari')
        ->set('features', "Login\nDashboard\n\n")
        ->set('isPopular', true)
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('showForm', false);

    $package = PricingPackage::sole();

    expect($package->category)->toBe('Web App')
        ->and($package->name)->toBe('Starter')
        ->and($package->price)->toBe(2500000)
        ->and($package->price_note)->toBe('mulai dari')
        ->and($package->featureList()->all())->toBe(['Login', 'Dashboard'])
        ->and($package->is_popular)->toBeTrue()
        ->and($package->is_active)->toBeTrue();
});

test('creating a package validates required fields', function () {
    Livewire::test(Index::class)
        ->call('create')
        ->set('category', '')
        ->set('name', '')
        ->set('price', '')
        ->call('save')
        ->assertHasErrors(['category', 'name', 'price']);

    expect(PricingPackage::count())->toBe(0);
});

test('admin can update a pricing package', function () {
    $package = PricingPackage::factory()->create(['name' => 'Lama', 'price' => 100000]);

    Livewire::test(Index::class)
        ->call('edit', $package->id)
        ->assertSet('name', 'Lama')
        ->set('name', 'Baru')
        ->set('price', '750000')
        ->call('save')
        ->assertHasNoErrors();

    expect($package->fresh())
        ->name->toBe('Baru')
        ->price->toBe(750000);
});

test('admin can delete a pricing package', function () {
    $package = PricingPackage::factory()->create();

    Livewire::test(Index::class)->call('delete', $package->id);

    expect(PricingPackage::find($package->id))->toBeNull();
});

test('admin can toggle a package active state', function () {
    $package = PricingPackage::factory()->create(['is_active' => true]);

    Livewire::test(Index::class)->call('toggleActive', $package->id);
    expect($package->fresh()->is_active)->toBeFalse();

    Livewire::test(Index::class)->call('toggleActive', $package->id);
    expect($package->fresh()->is_active)->toBeTrue();
});

test('admin can reorder packages', function () {
    $first = PricingPackage::factory()->create(['sort_order' => 1]);
    $second = PricingPackage::factory()->create(['sort_order' => 2]);
    $third = PricingPackage::factory()->create(['sort_order' => 3]);

    Livewire::test(Index::class)->call('moveUp', $third->id);

    expect(PricingPackage::ordered()->pluck('id')->all())->toBe([$first->id, $third->id, $second->id]);

    Livewire::test(Index::class)->call('moveDown', $first->id);

    expect(PricingPackage::ordered()->pluck('id')->all())->toBe([$third->id, $first->id, $second->id]);
});

test('reordering inside a category filter skips other categories', function () {
    $webA = PricingPackage::factory()->create(['category' => 'Web App', 'sort_order' => 1]);
    $mobile = PricingPackage::factory()->create(['category' => 'Mobile App', 'sort_order' => 2]);
    $webB = PricingPackage::factory()->create(['category' => 'Web App', 'sort_order' => 3]);

    Livewire::test(Index::class)
        ->set('categoryFilter', 'Web App')
        ->call('moveUp', $webB->id);

    expect(PricingPackage::ordered()->pluck('id')->all())->toBe([$webB->id, $mobile->id, $webA->id]);
});
