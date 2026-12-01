<div class="flex h-full w-full flex-1 flex-col gap-6">
    @if (session('pricing_status'))
        <div class="rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm font-bold text-emerald-700 dark:text-emerald-300">
            {{ session('pricing_status') }}
        </div>
    @endif

    <div
        class="flex flex-col gap-4 border-b border-zinc-200 pb-6 dark:border-white/10 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-cyan-600 dark:text-cyan-300">{{ __('Yuk Ngoding') }}</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-zinc-950 dark:text-white">{{ __('Paket Harga') }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                {{ __('Atur paket yang tampil di section Daftar Harga halaman depan: tambah, ubah, urutkan, dan aktif/nonaktifkan.') }}
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:min-w-80">
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-zinc-900">
                <p class="text-xs font-bold uppercase text-zinc-500 dark:text-zinc-400">{{ __('Total paket') }}</p>
                <p class="mt-2 text-2xl font-black text-zinc-950 dark:text-white">{{ $packageCount }}</p>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-zinc-900">
                <p class="text-xs font-bold uppercase text-zinc-500 dark:text-zinc-400">{{ __('Aktif') }}</p>
                <p class="mt-2 text-2xl font-black text-zinc-950 dark:text-white">{{ $activeCount }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-3 rounded-lg border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-zinc-900 sm:grid-cols-[16rem_1fr] sm:items-center">
        <div>
            <label class="sr-only" for="pricing-category-filter">{{ __('Kategori') }}</label>
            <select id="pricing-category-filter" wire:model.live="categoryFilter"
                class="w-full rounded-lg border border-zinc-200 bg-white px-4 py-3 text-sm font-semibold text-zinc-900 outline-none transition focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/15 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
                <option value="">{{ __('Semua kategori') }}</option>
                @foreach ($categories as $categoryOption)
                    <option value="{{ $categoryOption }}">{{ $categoryOption }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end">
            <button type="button" wire:click="create"
                class="inline-flex cursor-pointer items-center gap-2 rounded-md bg-cyan-300 px-4 py-2.5 text-sm font-black text-zinc-950 transition hover:bg-cyan-200">
                <flux:icon icon="plus" variant="mini" class="size-4" />
                {{ __('Tambah paket') }}
            </button>
        </div>
    </div>

    @if ($showForm)
        <form wire:submit="save"
            class="grid gap-4 rounded-lg border border-cyan-500/30 bg-white p-5 dark:border-cyan-300/20 dark:bg-zinc-900">
            <h2 class="text-lg font-black text-zinc-950 dark:text-white">
                {{ $editingId ? __('Ubah paket') : __('Tambah paket') }}
            </h2>

            @php
                $inputClass = 'w-full rounded-lg border border-zinc-200 bg-white px-4 py-3 text-sm font-semibold text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/15 dark:border-white/10 dark:bg-zinc-950 dark:text-white dark:placeholder:text-zinc-500';
                $labelClass = 'text-xs font-black uppercase text-zinc-500 dark:text-zinc-400';
            @endphp

            <div class="grid gap-4 md:grid-cols-2">
                <div class="grid gap-2">
                    <label class="{{ $labelClass }}" for="pricing-category">{{ __('Kategori') }}</label>
                    <input id="pricing-category" type="text" list="pricing-category-options" wire:model="category"
                        placeholder="Web App" class="{{ $inputClass }}">
                    <datalist id="pricing-category-options">
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption }}"></option>
                        @endforeach
                    </datalist>
                    @error('category')
                        <span class="text-sm font-bold text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label class="{{ $labelClass }}" for="pricing-name">{{ __('Nama paket') }}</label>
                    <input id="pricing-name" type="text" wire:model="name" placeholder="Starter"
                        class="{{ $inputClass }}">
                    @error('name')
                        <span class="text-sm font-bold text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label class="{{ $labelClass }}" for="pricing-price">{{ __('Harga (Rupiah)') }}</label>
                    <input id="pricing-price" type="text" inputmode="numeric" wire:model="price" placeholder="1500000"
                        class="{{ $inputClass }}">
                    @error('price')
                        <span class="text-sm font-bold text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label class="{{ $labelClass }}" for="pricing-price-note">{{ __('Keterangan harga (opsional)') }}</label>
                    <input id="pricing-price-note" type="text" wire:model="priceNote" placeholder="mulai dari"
                        class="{{ $inputClass }}">
                    @error('priceNote')
                        <span class="text-sm font-bold text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid gap-2">
                <label class="{{ $labelClass }}" for="pricing-features">{{ __('Fitur (satu per baris)') }}</label>
                <textarea id="pricing-features" rows="5" wire:model="features"
                    placeholder="{{ __('Login & dashboard admin') }}" class="{{ $inputClass }} resize-y"></textarea>
                @error('features')
                    <span class="text-sm font-bold text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-wrap gap-6">
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-bold text-zinc-700 dark:text-zinc-300">
                    <input type="checkbox" wire:model="isPopular" class="size-4 rounded border-zinc-300 accent-cyan-500">
                    {{ __('Tandai populer') }}
                </label>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-bold text-zinc-700 dark:text-zinc-300">
                    <input type="checkbox" wire:model="isActive" class="size-4 rounded border-zinc-300 accent-cyan-500">
                    {{ __('Aktif (tampil di halaman depan)') }}
                </label>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" wire:click="cancel"
                    class="inline-flex cursor-pointer items-center rounded-md border border-zinc-200 px-4 py-2.5 text-sm font-black text-zinc-700 transition hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white/5">
                    {{ __('Batal') }}
                </button>
                <button type="submit"
                    class="inline-flex cursor-pointer items-center rounded-md bg-cyan-300 px-4 py-2.5 text-sm font-black text-zinc-950 transition hover:bg-cyan-200">
                    {{ __('Simpan') }}
                </button>
            </div>
        </form>
    @endif

    @if ($packages->isEmpty())
        <div
            class="grid min-h-72 place-items-center rounded-lg border border-dashed border-zinc-300 bg-zinc-50 px-6 text-center dark:border-white/15 dark:bg-zinc-900/60">
            <div>
                <div class="mx-auto grid size-12 place-items-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-300">
                    <flux:icon icon="tag" class="size-6" />
                </div>
                <h2 class="mt-4 text-lg font-black text-zinc-950 dark:text-white">{{ __('Belum ada paket') }}</h2>
                <p class="mt-2 max-w-md text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                    {{ __('Tambah paket pertama, nanti otomatis tampil di section Daftar Harga.') }}
                </p>
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-white/10 dark:bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-white/10">
                    <thead
                        class="bg-zinc-50 text-left text-xs font-black uppercase text-zinc-500 dark:bg-zinc-950/50 dark:text-zinc-400">
                        <tr>
                            <th class="px-5 py-3">{{ __('Urutan') }}</th>
                            <th class="px-5 py-3">{{ __('Paket') }}</th>
                            <th class="px-5 py-3">{{ __('Harga') }}</th>
                            <th class="px-5 py-3">{{ __('Status') }}</th>
                            <th class="px-5 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-white/10">
                        @foreach ($packages as $package)
                            <tr wire:key="package-{{ $package->id }}"
                                class="align-top transition hover:bg-zinc-50 dark:hover:bg-white/5 {{ $package->is_active ? '' : 'opacity-60' }}">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-1">
                                        <button type="button" wire:click="moveUp({{ $package->id }})"
                                            @disabled($package->id === $firstId)
                                            class="grid size-8 cursor-pointer place-items-center rounded-md border border-zinc-200 text-zinc-600 transition hover:bg-zinc-100 disabled:cursor-not-allowed disabled:opacity-30 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white/10"
                                            aria-label="{{ __('Naikkan') }}">
                                            <flux:icon icon="arrow-up" variant="mini" class="size-4" />
                                        </button>
                                        <button type="button" wire:click="moveDown({{ $package->id }})"
                                            @disabled($package->id === $lastId)
                                            class="grid size-8 cursor-pointer place-items-center rounded-md border border-zinc-200 text-zinc-600 transition hover:bg-zinc-100 disabled:cursor-not-allowed disabled:opacity-30 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white/10"
                                            aria-label="{{ __('Turunkan') }}">
                                            <flux:icon icon="arrow-down" variant="mini" class="size-4" />
                                        </button>
                                    </div>
                                </td>
                                <td class="max-w-xl px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-black text-zinc-950 dark:text-white">{{ $package->name }}</span>
                                        <span
                                            class="inline-flex rounded-full bg-cyan-500/10 px-3 py-1 text-xs font-black text-cyan-700 dark:text-cyan-300">
                                            {{ $package->category }}
                                        </span>
                                        @if ($package->is_popular)
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full bg-amber-500/15 px-3 py-1 text-xs font-black text-amber-700 dark:text-amber-300">
                                                <flux:icon icon="star" variant="micro" class="size-3" />
                                                {{ __('Populer') }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($package->featureList()->isNotEmpty())
                                        <ul class="mt-2 list-inside list-disc leading-6 text-zinc-600 dark:text-zinc-400">
                                            @foreach ($package->featureList() as $feature)
                                                <li>{{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($package->price_note)
                                        <div class="text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ $package->price_note }}</div>
                                    @endif
                                    <div class="font-black text-zinc-950 dark:text-white">{{ $package->formattedPrice() }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <button type="button" wire:click="toggleActive({{ $package->id }})"
                                        class="inline-flex cursor-pointer rounded-full px-3 py-1 text-xs font-black transition {{ $package->is_active ? 'bg-emerald-500/15 text-emerald-700 hover:bg-emerald-500/25 dark:text-emerald-300' : 'bg-zinc-500/15 text-zinc-600 hover:bg-zinc-500/25 dark:text-zinc-300' }}">
                                        {{ $package->is_active ? __('Aktif') : __('Nonaktif') }}
                                    </button>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <button type="button" wire:click="edit({{ $package->id }})"
                                        class="inline-flex cursor-pointer items-center rounded-md border border-zinc-200 px-3 py-1.5 text-xs font-black text-zinc-700 transition hover:bg-zinc-100 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white/10">
                                        {{ __('Ubah') }}
                                    </button>
                                    <button type="button" wire:click="delete({{ $package->id }})"
                                        wire:confirm="{{ __('Yakin ingin menghapus paket ini?') }}"
                                        class="inline-flex cursor-pointer items-center rounded-md border border-red-500/20 px-3 py-1.5 text-xs font-black text-red-600 transition hover:bg-red-500/10 dark:text-red-300">
                                        {{ __('Hapus') }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
