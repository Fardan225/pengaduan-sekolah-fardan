<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('siswa.aspirations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $request->user()->aspirations()->create($request->only('category_id', 'title', 'description'));

        return redirect()->route('siswa.dashboard')->with('success', 'Aspirasi berhasil dikirim!');
    }
}
