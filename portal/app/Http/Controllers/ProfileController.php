<?php

namespace App\Http\Controllers;

use App\Models\LegalCategory;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $categories = LegalCategory::query()->orderBy('name')->get();

        return view('public.profile', compact('categories'));
    }
}
