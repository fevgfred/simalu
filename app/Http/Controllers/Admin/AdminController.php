<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Agenda;
use App\Models\Gallery;
use App\Models\UMKM;
use App\Models\Tourism;
use App\Models\Statistic;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalNews' => News::count(),
            'totalAgenda' => Agenda::count(),
            'totalGallery' => Gallery::count(),
            'totalUMKM' => UMKM::count(),
            'totalTourism' => Tourism::count(),
            'totalStatistic' => Statistic::count(),
        ]);
    }
}
