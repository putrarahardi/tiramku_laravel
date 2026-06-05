<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleAdminController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240', // Max 10MB
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('articles', 'public');
        }

        Article::create($validated);

        return redirect()->route('articles.index')->with('success', 'Artikel edukasi berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists in local disk storage
            $oldImage = $article->getRawOriginal('image');
            if ($oldImage && !filter_var($oldImage, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($oldImage);
            }
            $validated['image'] = $request->file('image')->store('articles', 'public');
        } else {
            // Prevent overwriting the existing image with null
            unset($validated['image']);
        }

        $article->update($validated);

        return redirect()->route('articles.index')->with('success', 'Artikel edukasi berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $oldImage = $article->getRawOriginal('image');
        if ($oldImage && !filter_var($oldImage, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($oldImage);
        }
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Artikel edukasi berhasil dihapus.');
    }
}
