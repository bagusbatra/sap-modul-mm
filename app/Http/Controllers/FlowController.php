<?php

namespace App\Http\Controllers;

use App\Models\TCode;
use App\Models\SapTable;

class FlowController extends Controller
{
    public function index()
    {
        $tcodes = TCode::orderBy('code')->get();
        $tables = SapTable::orderBy('table_name')->get();

        return view('flow.index', compact('tcodes', 'tables'));
    }
}
