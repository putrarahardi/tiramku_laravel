<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerAdminController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:10240', // Max 10MB
        ]);

        $imagePath = $request->file('image')->store('banners', 'public');

        Banner::create([
            'image' => $imagePath,
        ]);

        return redirect()->route('banners.index')->with('success', 'Banner header baru berhasil diunggah.');
    }

    public function destroy(Banner $banner)
    {
        $oldImage = $banner->getRawOriginal('image');
        if ($oldImage && !filter_var($oldImage, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($oldImage);
        }
        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'Banner header berhasil dihapus.');
    }
}
