<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $faq = Faq::get();

        return view('faq', [
            'faq' => $faq
        ]);
    }
}
