<?php

namespace App\Http\Controllers;

use App\Models\LearningTopic;
use App\Models\SapTable;
use App\Models\TCode;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_tcode' => TCode::count(),
            'total_table' => SapTable::count(),
            'total_project' => 0,
            'total_bsp' => 0,
            'total_learning' => LearningTopic::count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
