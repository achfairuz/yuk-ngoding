<?php

namespace App\Livewire\Pricing;

use App\Models\PricingPackage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Paket Harga')]
class Index extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $category = '';

    public string $name = '';

    public string $price = '';

    public string $priceNote = '';

    public string $features = '';

    public bool $isPopular = false;

    public bool $isActive = true;

    public string $categoryFilter = '';

    public function create(): void
    {
        $this->resetForm();
        $this->category = $this->categoryFilter !== '' ? $this->categoryFilter : PricingPackage::CATEGORIES[0];
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $package = PricingPackage::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $package->id;
        $this->category = $package->category;
        $this->name = $package->name;
        $this->price = (string) $package->price;
        $this->priceNote = (string) $package->price_note;
        $this->features = (string) $package->features;
        $this->isPopular = $package->is_popular;
        $this->isActive = $package->is_active;
        $this->showForm = true;
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    public function save(): void
    {
        $this->price = preg_replace('/\D+/', '', $this->price);

        $validated = $this->validate([
            'category' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'priceNote' => ['nullable', 'string', 'max:100'],
            'features' => ['nullable', 'string', 'max:5000'],
            'isPopular' => ['boolean'],
            'isActive' => ['boolean'],
        ]);

        $attributes = [
            'category' => trim($validated['category']),
            'name' => trim($validated['name']),
            'price' => (int) $validated['price'],
            'price_note' => filled($validated['priceNote']) ? trim($validated['priceNote']) : null,
            'features' => filled($validated['features']) ? trim($validated['features']) : null,
            'is_popular' => $validated['isPopular'],
            'is_active' => $validated['isActive'],
        ];

        if ($this->editingId) {
            PricingPackage::findOrFail($this->editingId)->update($attributes);
            $message = __('Paket berhasil diperbarui.');
        } else {
            PricingPackage::create($attributes + [
                'sort_order' => (int) PricingPackage::max('sort_order') + 1,
            ]);
            $message = __('Paket berhasil ditambahkan.');
        }

        $this->resetForm();

        session()->flash('pricing_status', $message);
    }

    public function delete(int $id): void
    {
        PricingPackage::findOrFail($id)->delete();

        if ($this->editingId === $id) {
            $this->resetForm();
        }

        session()->flash('pricing_status', __('Paket berhasil dihapus.'));
    }

    public function toggleActive(int $id): void
    {
        $package = PricingPackage::findOrFail($id);
        $package->update(['is_active' => ! $package->is_active]);
    }

    public function moveUp(int $id): void
    {
        $this->move($id, -1);
    }

    public function moveDown(int $id): void
    {
        $this->move($id, 1);
    }

    /**
     * Tukar posisi paket dengan tetangganya di daftar yang sedang tampil
     * (semua paket, atau hanya kategori yang difilter), lalu simpan ulang
     * sort_order secara berurutan (1, 2, 3, ...).
     */
    protected function move(int $id, int $direction): void
    {
        $packages = PricingPackage::query()->ordered()->get(['id', 'category']);

        $visibleIds = $packages
            ->when($this->categoryFilter !== '', fn ($packages) => $packages->where('category', $this->categoryFilter))
            ->pluck('id')
            ->values()
            ->all();

        $visibleIndex = array_search($id, $visibleIds, true);

        if ($visibleIndex === false || ! isset($visibleIds[$visibleIndex + $direction])) {
            return;
        }

        $ids = $packages->pluck('id')->all();
        $from = array_search($id, $ids, true);
        $to = array_search($visibleIds[$visibleIndex + $direction], $ids, true);

        [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

        DB::transaction(function () use ($ids): void {
            foreach ($ids as $position => $packageId) {
                PricingPackage::whereKey($packageId)->update(['sort_order' => $position + 1]);
            }
        });
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'category', 'name', 'price', 'priceNote', 'features', 'isPopular', 'isActive']);
        $this->resetValidation();
    }

    public function render(): View
    {
        $allPackages = PricingPackage::query()->ordered()->get();

        $packages = $this->categoryFilter === ''
            ? $allPackages
            : $allPackages->where('category', $this->categoryFilter)->values();

        return view('pricing.index', [
            'packages' => $packages,
            'firstId' => $packages->first()?->id,
            'lastId' => $packages->last()?->id,
            'packageCount' => $allPackages->count(),
            'activeCount' => $allPackages->where('is_active', true)->count(),
            'categories' => collect(PricingPackage::CATEGORIES)
                ->merge($allPackages->pluck('category'))
                ->unique()
                ->values(),
        ]);
    }
}
