<?php

namespace App\Http\Controllers;

use App\Models\TCode;
use Illuminate\View\View;

class TCodeController extends Controller
{
    public function index(): View
    {
        $tcodes = TCode::orderBy('code')->get();

        return view('tcodes.index', compact('tcodes'));
    }

    public function show(string $code): View
    {
        $tcode = TCode::where('code', $code)->firstOrFail();

        return view('tcodes.show', compact('tcode'));
    }
}
