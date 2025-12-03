<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->paginate(10); // Tambahkan pagination
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title . '-' . time());

        if ($request->hasFile('image')) {
            $data['thumbnail'] = $request->file('image')->store('news', 'public'); // Perbaiki field name
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'News added successfully!'); // Tambahkan admin.
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada
            if ($news->thumbnail && file_exists(public_path('storage/' . $news->thumbnail))) {
                unlink(public_path('storage/' . $news->thumbnail));
            }
            $data['thumbnail'] = $request->file('image')->store('news', 'public'); // Perbaiki field name
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully!'); // Tambahkan admin.
    }

    public function destroy(News $news)
    {
        // Hapus foto jika ada
        if ($news->thumbnail && file_exists(public_path('storage/' . $news->thumbnail))) {
            unlink(public_path('storage/' . $news->thumbnail));
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully!'); // Tambahkan admin.
    }
}
