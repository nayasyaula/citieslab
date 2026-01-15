<?php

namespace App\Http\Controllers;

use App\Models\Nua;
use Illuminate\Http\Request;

class NuaController extends Controller
{
    /**
     * Menampilkan halaman edit URL NUA
     */
    public function edit()
    {
        $nua = Nua::firstOrCreateDefault();
        return view('auth.nua', compact('nua'));
    }

    /**
     * Mengupdate URL NUA
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nua_url' => 'required|url|max:500',
        ]);

        $nua = Nua::firstOrCreateDefault();
        $nua->update($validated);

        return back()->with('success', 'NUA URL updated successfully!');
    }

    /**
     * Mendapatkan URL NUA untuk API/public use
     */
    public function getUrl()
    {
        $nua = Nua::firstOrCreateDefault();
        return response()->json([
            'url' => $nua->nua_url
        ]);
    }
}