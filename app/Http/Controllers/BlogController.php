<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Blog;

class BlogController extends Controller
{
    public function create(){
        
        return view('admin.blogCreate');
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'slug' => 'nullable|unique:blogs',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'content' => 'required',
    ]);

    $slug = $request->slug ?? Str::slug($request->title);

    $imagename = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imagename = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('blog'), $imagename);
    }
    

    Blog::create([
        'title' => $request->title,
        'slug' => $slug,
        'image' => $imagename,
        'content' => $request->content,
    ]);

    return redirect('/blogcreate')->with('success', 'Blog post created successfully!');
}

    public function update($id){
        $blog = Blog::find($id);
        return view('admin.blog_update', compact('blog'));
    }

    public function update_confirm(Request $request, $id)
{
    // Validate form input
    $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|unique:blogs,slug,' . $id,
        'content' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
    ]);

    // Get blog by ID
    $blog = Blog::findOrFail($id);

    // Update title, slug, content
    $blog->title = $request->title;
    $blog->slug = $request->slug ?? Str::slug($request->title);
    $blog->content = $request->content;

    // Handle new image upload
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($blog->image && File::exists(public_path('blog' . $blog->image))) {
            File::delete(public_path('blog' . $blog->image));
        }

        // Upload new image to public/blog
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('blog'), $imageName);

        // Save new image name
        $blog->image = $imageName;
    }

    // Save updates
    $blog->save();

    // Redirect back with success
    return redirect()->back()->with('success', 'Blog post updated successfully!');
}

public function index() {
    $blogs = Blog::latest()->get();
    return view('admin.blog_list', compact('blogs'));
}

public function delete($id)
{
    $blog = Blog::findOrFail($id);

    // Delete image if it exists
    if ($blog->image && File::exists(public_path('blog/' . $blog->image))) {
        File::delete(public_path('blog/' . $blog->image));
    }

    $blog->delete();

    return redirect()->back()->with('success', 'Blog post deleted successfully.');
}
   
}
