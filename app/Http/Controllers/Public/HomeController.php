<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProfilPasar;
use App\Models\Rating;
use App\Services\CatalogProductImageResolver;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(CatalogProductImageResolver $imageResolver): View
    {
        $profil = ProfilPasar::current();
        $produkUnggulan = Produk::aktif()->latest()->take(6)->get();
        $produkUnggulan->each(function (Produk $produk) use ($imageResolver): void {
            $produk->setAttribute('catalog_image', $imageResolver->resolve($produk));
        });

        $totalProduk = Produk::aktif()->count();
        $totalKategori = Kategori::aktif()->count();
        $ulasanTerbaru = Rating::approved()->with('produk')->latest()->take(3)->get();

        return view('public.home', compact('profil', 'produkUnggulan', 'totalProduk', 'totalKategori', 'ulasanTerbaru'));
    }

    public function profil()
    {
        $profil = ProfilPasar::current();

        return view('public.profil', compact('profil'));
    }

    public function galeri()
    {
        $profil = ProfilPasar::current();
        $galeris = Galeri::aktif()->orderBy('urutan')->latest()->get();

        return view('public.galeri', compact('profil', 'galeris'));
    }

    public function ulasan(): View
    {
        $profil = ProfilPasar::current();
        $ratings = Rating::approved()->with('produk')->latest()->paginate(9);
        $produkKatalog = Produk::aktif()->orderBy('nama')->get(['id', 'nama']);

        return view('public.ulasan', compact('profil', 'ratings', 'produkKatalog'));
    }
}
