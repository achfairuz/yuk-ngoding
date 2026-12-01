<?php

namespace App\Models;

use App\Support\WhatsApp;
use Database\Factories\PricingPackageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class PricingPackage extends Model
{
    /** @use HasFactory<PricingPackageFactory> */
    use HasFactory;

    /**
     * Kategori bawaan (dipakai sebagai saran di form admin).
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Web App',
        'Mobile App',
        'Landing Page',
        'Tugas & Skripsi',
    ];

    protected $fillable = [
        'category',
        'name',
        'price',
        'price_note',
        'features',
        'is_popular',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<PricingPackage>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<PricingPackage>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Fitur per baris, baris kosong dibuang.
     *
     * @return Collection<int, string>
     */
    public function featureList(): Collection
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->features))
            ->map(fn (string $feature): string => trim($feature))
            ->filter()
            ->values();
    }

    /**
     * Harga dalam format Rupiah, mis. "Rp 1.500.000".
     */
    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    /**
     * Link WhatsApp untuk memesan paket ini.
     */
    public function whatsappUrl(): string
    {
        return WhatsApp::url(__('Halo Yuk Ngoding, saya ingin pesan paket :name (:category).', [
            'name' => $this->name,
            'category' => $this->category,
        ]));
    }
}
