<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SyllabusClass;

class SyllabusController extends Controller
{
    public function index()
    {
        $classes = SyllabusClass::with('subjects.chapters.topics')->get();
        return response()->json($classes);
    }
}
