@php
    $pricingPackages = \App\Models\PricingPackage::query()->active()->ordered()->get();
    $pricingCategories = $pricingPackages->pluck('category')->unique()->values();
@endphp

@if ($pricingPackages->isNotEmpty())
    <section id="pricing" class="pricing-section px-5 py-20 sm:px-8 lg:px-12" data-pricing-section
        x-data="{ active: @js($pricingCategories->first()) }">
        <div class="mx-auto max-w-7xl">
            <div class="section-heading">
                <span>{{ __('Daftar Harga') }}</span>
                <h2>{{ __('Pilih paket yang pas dengan kebutuhan project kamu.') }}</h2>
                <p>{{ __('Harga bisa menyesuaikan scope. Klik pesan untuk konsultasi langsung lewat WhatsApp.') }}</p>
            </div>

            <div class="pricing-tabs mt-8" role="tablist" aria-label="{{ __('Kategori paket') }}">
                @foreach ($pricingCategories as $pricingCategory)
                    <button type="button" role="tab" class="pricing-tab"
                        @click="active = @js($pricingCategory)"
                        :class="{ 'is-active': active === @js($pricingCategory) }"
                        :aria-selected="(active === @js($pricingCategory)).toString()">
                        {{ __($pricingCategory) }}
                    </button>
                @endforeach
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($pricingPackages as $package)
                    <article class="pricing-card {{ $package->is_popular ? 'is-popular' : '' }}"
                        data-pricing-category="{{ $package->category }}"
                        x-show="active === @js($package->category)" x-transition.opacity.duration.200ms>
                        @if ($package->is_popular)
                            <span class="pricing-badge">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                {{ __('Populer') }}
                            </span>
                        @endif

                        <p class="pricing-category">{{ __($package->category) }}</p>
                        <h3>{{ $package->name }}</h3>

                        <div class="pricing-price">
                            @if ($package->price_note)
                                <span class="pricing-price-note">{{ __($package->price_note) }}</span>
                            @endif
                            <strong>{{ $package->formattedPrice() }}</strong>
                        </div>

                        @if ($package->featureList()->isNotEmpty())
                            <ul class="pricing-features">
                                @foreach ($package->featureList() as $feature)
                                    <li>
                                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ $package->whatsappUrl() }}" target="_blank" rel="noopener noreferrer"
                            class="home-button {{ $package->is_popular ? 'home-button-primary' : 'home-button-secondary' }} mt-auto w-full">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            {{ __('Pesan via WhatsApp') }}
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
