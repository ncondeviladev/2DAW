<?php

namespace App\Http\Controllers\Panel;
use App\Models\Label;



use Illuminate\View\View;

class LabelController
{
    public function index(): View
    {
        return view('panel.labels.index', ['labels' => Label::with('category')->get()]);
    }
}