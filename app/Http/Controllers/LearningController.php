<?php

namespace App\Http\Controllers;

use App\Models\LearningTopic;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(): View
    {
        $topics = LearningTopic::orderBy('category')->orderBy('order')->get()->groupBy('category');

        return view('learning.index', compact('topics'));
    }

    public function show(string $slug): View
    {
        $topic = LearningTopic::where('slug', $slug)->firstOrFail();

        return view('learning.show', compact('topic'));
    }
}
