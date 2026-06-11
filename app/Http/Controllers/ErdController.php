<?php

namespace App\Http\Controllers;

use App\Models\SapTable;

class ErdController extends Controller
{
    public function index()
    {
        $tables = SapTable::orderBy('table_name')->get()->keyBy('table_name');

        return view('erd.index', compact('tables'));
    }
}
