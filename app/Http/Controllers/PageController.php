<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Agenda;
use App\Models\History;
use App\Models\Region;
use App\Models\UMKM;
use App\Models\Tourism;
use App\Models\Statistic;
use App\Models\GovernmentStructure;
use App\Models\Gallery;

class PageController extends Controller
{
    public function home()
    {
        return view('index', [
            'latestNews' => News::latest('published_at')->limit(5)->get(),
            'latestAgendas' => Agenda::where('date', '>=', today())->orderBy('date')->limit(3)->get(),
            'tourismHighlights' => Tourism::limit(3)->get(),
            'featuredUMKM' => UMKM::limit(4)->get(),
            'galleryImages' => Gallery::limit(8)->get(),
            'stats' => [
                'total_umkm' => UMKM::count(),
                'total_tourism' => Tourism::count(),
                'total_products' => UMKM::count(),
                'total_population' => 5000,
            ]
        ]);
    }

    public function history()
    {
        return view('pages.history', [
            'histories' => History::orderBy('created_at', 'desc')->paginate(10),
        ]);
    }

    public function regions()
    {
        return view('pages.regions', [
            'regions' => Region::all(),
        ]);
    }

    public function umkm()
    {
        return view('pages.umkm', [
            'umkms' => UMKM::paginate(12),
        ]);
    }

    public function tourism()
    {
        return view('pages.tourism', [
            'tourisms' => Tourism::paginate(12),
        ]);
    }

    public function statistics()
    {
        return view('pages.statistics', [
            'statistics' => Statistic::all(),
        ]);
    }

    public function government()
    {
        return view('pages.government', [
            'government' => GovernmentStructure::all(),
        ]);
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'galleries' => Gallery::paginate(12),
        ]);
    }
}
