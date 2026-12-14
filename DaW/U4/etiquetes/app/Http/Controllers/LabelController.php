<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Illuminate\View\View;

class LabelController extends Controller
{
    public function show(Label $label): View
    {
        return view('labels.show', ['label' => $label]);
    }
}