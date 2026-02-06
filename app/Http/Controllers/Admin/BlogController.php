<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_en'   => 'required|string|max:255',
            'title_er'   => 'required|string|max:255',
            'content_en' => 'required',
            'content_er' => 'required',
            'image'   => 'nullable|image',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('blogs', 'public');
        }

        BlogPost::create([
            'title_en'   => $request->title_en,
            'title_er'   => $request->title_er,
            'content_er' => $request->content_er,
            'content_en' => $request->content_en,
            'image'   => $image,
        ]);

        return redirect()->back()->with('success', 'تم إنشاء المقال بنجاح');
    }
    public function index()
    {
        $blogs = BlogPost::latest()->get();
        return view('admin.blog.index', compact('blogs'));
    }

    public function edit($id)
    {
        $blog = BlogPost::findOrFail($id);
        return view('admin.blog.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = BlogPost::findOrFail($id);

        $request->validate([
            'title_en'   => 'required|string|max:255',
            'title_er'   => 'required|string|max:255',
            'content_en' => 'required',
            'content_er' => 'required',
            'image'   => 'nullable|image',
        ]);

        $image = $blog->image;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'title_en'   => $request->title_en,
            'title_er'   => $request->title_er,
            'content_er' => $request->content_er,
            'content_en' => $request->content_en,
            'image'   => $image,
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'تم تحديث المقال بنجاح');
    }
    public function destroy($id)
    {
        $blog = BlogPost::findOrFail($id);

        // حذف الصورة من التخزين إذا موجودة
        if ($blog->image) {
            \Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', 'تم حذف المقال بنجاح');
    }
    public function indexp()
    {
        $blogs = BlogPost::latest()->paginate(8);
        return view('blogs', compact('blogs'));
    }
    public function show($id)
    {
        $blog = BlogPost::findOrFail($id);

        // $blogs = BlogPost::where('id', '!=', $blog->id)
        //     ->latest()
        //     ->take(5)
        //     ->get();
        $blogs = BlogPost::latest()->take(5)->get();



        return view('show', compact('blog', 'blogs'));
    }
}
