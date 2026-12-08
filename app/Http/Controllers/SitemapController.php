<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class SitemapController extends Controller
{
    private const PAGES = [
        'home' => ['Beranda', 'Kenali Onigirilin dan cerita kami di Jogja.', 'fa-house'],
        'products.index' => ['Varian onigiri', 'Lihat pilihan isian dan harga satuan.', 'fa-bowl-rice'],
        'bundles.index' => ['Paket bundle', 'Pilih kombinasi rasa dalam satu paket.', 'fa-box-open'],
        'reviews.index' => ['Ulasan pelanggan', 'Baca pengalaman pelanggan Onigirilin.', 'fa-star'],
    ];

    public function index(): View
    {
        return view('storefront.sitemap', ['pages' => self::PAGES]);
    }

    public function xml(): Response
    {
        return response()->view('sitemap', [
            'pages' => self::PAGES,
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
