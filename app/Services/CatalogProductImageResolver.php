<?php

namespace App\Services;

use App\Models\Produk;
use Illuminate\Support\Str;

class CatalogProductImageResolver
{
    private const FALLBACK_FISH_IMAGES = [
        'gurame' => [
            'filename' => 'gurame.jpg',
            'credit' => 'George Chernilevsky / Wikimedia Commons (Public domain)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Osphronemus_goramy_2008_G1.jpg',
        ],
        'gurami' => [
            'filename' => 'gurame.jpg',
            'credit' => 'George Chernilevsky / Wikimedia Commons (Public domain)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Osphronemus_goramy_2008_G1.jpg',
        ],
        'mujair' => [
            'filename' => 'mujair.jpg',
            'credit' => 'National Park Service / Wikimedia Commons (Public domain)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Oreochromis_mossambicus_by_NPS.jpg',
        ],
        'nila' => [
            'filename' => 'nila.jpg',
            'credit' => 'Bernard DUPONT / Wikimedia Commons (CC BY-SA 2.0)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Nile_Tilapia_(Oreochromis_niloticus)_-_Carwash_Cenote_QR.jpg',
        ],
        'lele' => [
            'filename' => 'lele.jpg',
            'credit' => 'Zahara5555 / Wikimedia Commons (CC BY-SA 4.0)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Clarias_gariepinus,_African_sharptooth_catfish.jpg',
        ],
        'mas' => [
            'filename' => 'mas.jpg',
            'credit' => 'William Crochot / Wikimedia Commons (CC BY-SA 4.0)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Cyprinus_carpio_(Carpe_commune)_-_426.jpg',
        ],
        'patin' => [
            'filename' => 'patin.jpg',
            'credit' => 'Lerdsuwa / Wikimedia Commons (CC BY-SA 3.0)',
            'source' => 'https://commons.wikimedia.org/wiki/File:Iridescent_Shark_Catfish.jpg',
        ],
    ];

    /**
     * @return array{url: string, is_fallback: bool, credit: ?string, source: ?string}
     */
    public function resolve(Produk $produk): array
    {
        if ($produk->foto) {
            return [
                'url' => asset('storage/'.$produk->foto),
                'is_fallback' => false,
                'credit' => null,
                'source' => null,
            ];
        }

        $fallbackImage = $this->fallbackFishImageFor($produk);

        return [
            'url' => asset('images/fish-fallback/'.$fallbackImage['filename']),
            'is_fallback' => true,
            'credit' => $fallbackImage['credit'],
            'source' => $fallbackImage['source'],
        ];
    }

    /**
     * @return array{filename: string, credit: string, source: string}
     */
    private function fallbackFishImageFor(Produk $produk): array
    {
        $productName = Str::lower($produk->nama);

        foreach (self::FALLBACK_FISH_IMAGES as $species => $image) {
            if (Str::contains($productName, $species)) {
                return $image;
            }
        }

        return self::FALLBACK_FISH_IMAGES['nila'];
    }
}
