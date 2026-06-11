<?php

namespace App\Http\Controllers;

use App\Models\LearningTopic;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(): View
    {
        $topics = LearningTopic::orderBy('category_order')->orderBy('order')->get()->groupBy('category');

        return view('learning.index', compact('topics'));
    }

    public function show(string $slug): View
    {
        $topic = LearningTopic::where('slug', $slug)->firstOrFail();

        $nextTopic = LearningTopic::where(function ($q) use ($topic) {
            $q->where('category_order', $topic->category_order)
              ->where('order', '>', $topic->order);
        })->orWhere(function ($q) use ($topic) {
            $q->where('category_order', '>', $topic->category_order)
              ->where('order', '>=', 1);
        })->orderBy('category_order')->orderBy('order')->first();

        $prevTopic = LearningTopic::where(function ($q) use ($topic) {
            $q->where('category_order', $topic->category_order)
              ->where('order', '<', $topic->order);
        })->orWhere(function ($q) use ($topic) {
            $q->where('category_order', '<', $topic->category_order);
        })->orderBy('category_order', 'desc')->orderBy('order', 'desc')->first();

        return view('learning.show', compact('topic', 'nextTopic', 'prevTopic'));
    }
}
