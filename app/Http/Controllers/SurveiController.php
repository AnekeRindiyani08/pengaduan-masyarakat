<?php

namespace App\Http\Controllers;

use App\Models\Survei;
use Illuminate\Http\Request;

class SurveiController extends Controller
{
    public function create()
    {
        return view('survei.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable|string'
        ]);

        Survei::create([
            'rating' => $request->rating,
            'catatan' => $request->catatan
        ]);

        return redirect('/survei')
            ->with('success', 'Terima kasih, survei berhasil dikirim.');
    }
}