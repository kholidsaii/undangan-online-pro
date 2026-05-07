<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class SettingsController extends Controller
{
    public function uploadMusic(Request $request)
    {
        $request->validate([
            'music' => 'required|mimes:mp3|max:10240', // Maks 10MB
        ]);

        if ($request->hasFile('music')) {
            // Simpan ke storage/app/public/music
            $path = $request->file('music')->store('music', 'public');
            
            return response()->json([
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['message' => 'Upload gagal'], 400);
    }
    // app/Http/Controllers/SettingsController.php

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // Maks 5MB
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            return response()->json([
                'url' => asset('storage/' . $path)
            ]);
        }
        return response()->json(['message' => 'Upload gagal'], 400);
    }
    // app/Http/Controllers/SettingsController.php
    public function getSettings() {
        $settings = DB::table('settings')->first();
        return response()->json($settings ? json_decode($settings->content) : null);
    }

    public function saveSettings(Request $request) {
        DB::table('settings')->updateOrInsert(
            ['id' => 1],
            ['content' => json_encode($request->all()), 'updated_at' => now()]
        );
        return response()->json(['message' => 'Settings saved!']);
    }
}
