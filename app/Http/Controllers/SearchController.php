<?php

namespace App\Http\Controllers;

use App\Models\SapTable;
use App\Models\TCode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->get('q'));

        $tcodes = collect();
        $tables = collect();

        if ($query !== '') {
            $tcodes = TCode::where('code', 'like', "%{$query}%")
                ->orWhere('name', 'like', "%{$query}%")
                ->get();

            $tables = SapTable::where('table_name', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->get();
        }

        return view('search.index', compact('query', 'tcodes', 'tables'));
    }
}
