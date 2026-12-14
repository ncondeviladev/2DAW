<?php

namespace App\Http\Controllers;


use Illuminate\View\View;
use App\Models\Label;

class HomeController
{
    public function __invoke(): View
    {
        return view('home', [
            'labels' => Label::with(['user', 'category'])->latest('id')->paginate(6)
        ]);
    }
}