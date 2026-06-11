<?php

namespace App\Http\Controllers;

use App\Models\SapTable;
use Illuminate\View\View;

class SapTableController extends Controller
{
    public function index(): View
    {
        $tables = SapTable::orderBy('table_name')->get();

        return view('tables.index', compact('tables'));
    }

    public function show(string $tableName): View
    {
        $table = SapTable::where('table_name', $tableName)->firstOrFail();

        return view('tables.show', compact('table'));
    }
}
