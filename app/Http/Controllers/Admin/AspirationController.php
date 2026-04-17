<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function show(Aspiration $aspiration)
    {
        $aspiration->load(['user', 'category']);
        return view('admin.aspirations.show', compact('aspiration'));
    }

    public function update(Request $request, Aspiration $aspiration)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed',
            'feedback' => 'nullable|string',
        ]);

        $aspiration->update($request->only('status', 'feedback'));

        return redirect()->route('admin.aspirations.show', $aspiration)
            ->with('success', 'Aspirasi berhasil diperbarui!');
    }
}
