<?php

namespace App\Http\Controllers;

use App\Models\LearningTopic;
use App\Models\SapTable;
use App\Models\TCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalTcodes' => TCode::count(),
            'totalTables' => SapTable::count(),
            'totalTopics' => LearningTopic::count(),
            'recentTcodes' => TCode::latest()->take(5)->get(),
            'recentTables' => SapTable::latest()->take(5)->get(),
        ]);
    }

    // ─── TCode CRUD ─────────────────────────────────────

    public function tcodeIndex(Request $request)
    {
        $query = TCode::query();
        if ($s = $request->q) {
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")->orWhere('name', 'like', "%{$s}%");
            });
        }
        $tcodes = $query->orderBy('code')->paginate(20);
        return view('admin.tcodes.index', compact('tcodes'));
    }

    public function tcodeCreate()
    {
        return view('admin.tcodes.create');
    }

    public function tcodeStore(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|max:20|unique:t_codes,code',
            'name' => 'required|max:100',
            'module' => 'required|max:10',
            'purpose' => 'nullable',
            'related_tables' => 'nullable',
            'flow' => 'nullable',
            'tips' => 'nullable',
            'common_error' => 'nullable',
        ]);

        TCode::create($data);
        return redirect()->route('admin.tcodes.index')->with('status', 'TCode berhasil ditambahkan.');
    }

    public function tcodeEdit(TCode $tcode)
    {
        return view('admin.tcodes.edit', compact('tcode'));
    }

    public function tcodeUpdate(Request $request, TCode $tcode)
    {
        $data = $request->validate([
            'code' => 'required|max:20|unique:t_codes,code,' . $tcode->id,
            'name' => 'required|max:100',
            'module' => 'required|max:10',
            'purpose' => 'nullable',
            'related_tables' => 'nullable',
            'flow' => 'nullable',
            'tips' => 'nullable',
            'common_error' => 'nullable',
        ]);

        $tcode->update($data);
        return redirect()->route('admin.tcodes.index')->with('status', 'TCode berhasil diperbarui.');
    }

    public function tcodeDestroy(TCode $tcode)
    {
        $tcode->delete();
        return redirect()->route('admin.tcodes.index')->with('status', 'TCode berhasil dihapus.');
    }

    // ─── SapTable CRUD ──────────────────────────────────

    public function tableIndex(Request $request)
    {
        $query = SapTable::query();
        if ($s = $request->q) {
            $query->where(function ($q) use ($s) {
                $q->where('table_name', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%");
            });
        }
        $tables = $query->orderBy('table_name')->paginate(20);
        return view('admin.tables.index', compact('tables'));
    }

    public function tableCreate()
    {
        return view('admin.tables.create');
    }

    public function tableStore(Request $request)
    {
        $data = $request->validate([
            'table_name' => 'required|max:20|unique:sap_tables,table_name',
            'description' => 'nullable',
            'key_fields' => 'nullable',
            'important_fields' => 'nullable',
            'relations' => 'nullable',
            'sample_query' => 'nullable',
            'business_purpose' => 'nullable',
        ]);

        SapTable::create($data);
        return redirect()->route('admin.tables.index')->with('status', 'Tabel berhasil ditambahkan.');
    }

    public function tableEdit(SapTable $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function tableUpdate(Request $request, SapTable $table)
    {
        $data = $request->validate([
            'table_name' => 'required|max:20|unique:sap_tables,table_name,' . $table->id,
            'description' => 'nullable',
            'key_fields' => 'nullable',
            'important_fields' => 'nullable',
            'relations' => 'nullable',
            'sample_query' => 'nullable',
            'business_purpose' => 'nullable',
        ]);

        $table->update($data);
        return redirect()->route('admin.tables.index')->with('status', 'Tabel berhasil diperbarui.');
    }

    public function tableDestroy(SapTable $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('status', 'Tabel berhasil dihapus.');
    }

    // ─── LearningTopic CRUD ─────────────────────────────

    public function topicIndex(Request $request)
    {
        $query = LearningTopic::query();
        if ($s = $request->q) {
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")->orWhere('category', 'like', "%{$s}%");
            });
        }
        $topics = $query->orderBy('category_order')->orderBy('order')->paginate(20);
        return view('admin.learning.index', compact('topics'));
    }

    public function topicCreate()
    {
        return view('admin.learning.create');
    }

    public function topicStore(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|max:50',
            'title' => 'required|max:200',
            'slug' => 'required|max:200|unique:learning_topics,slug',
            'content' => 'nullable',
            'order' => 'required|integer|min:1',
            'category_order' => 'required|integer|min:1',
        ]);

        LearningTopic::create($data);
        return redirect()->route('admin.learning.index')->with('status', 'Topik berhasil ditambahkan.');
    }

    public function topicEdit(LearningTopic $topic)
    {
        return view('admin.learning.edit', compact('topic'));
    }

    public function topicUpdate(Request $request, LearningTopic $topic)
    {
        $data = $request->validate([
            'category' => 'required|max:50',
            'title' => 'required|max:200',
            'slug' => 'required|max:200|unique:learning_topics,slug,' . $topic->id,
            'content' => 'nullable',
            'order' => 'required|integer|min:1',
            'category_order' => 'required|integer|min:1',
        ]);

        $topic->update($data);
        return redirect()->route('admin.learning.index')->with('status', 'Topik berhasil diperbarui.');
    }

    public function topicDestroy(LearningTopic $topic)
    {
        $topic->delete();
        return redirect()->route('admin.learning.index')->with('status', 'Topik berhasil dihapus.');
    }
}
