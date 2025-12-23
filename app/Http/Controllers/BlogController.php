<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;


class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     * @method middleware(string|array $middleware)
     */

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */

    public function myBlogs()
    {
        if (Auth::check()) {
            $blogs = Blog::where('user_id', Auth::user()->id)->paginate(10);
            return view('theme.blogs.myblogs', compact('blogs'));
        }
        abort(403, 'Unauthorized action.');
    }

    public function create()
    {
        $categories = Category::get();
        return view('theme.blogs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogRequest $request)
    {
        $data = $request->validated();

        //get the image from request
        $image = $request->image;

        //change it's current name
        $imageName = time() . '-' . $image->getClientOriginalName();

        //move the image to my project
        $image->storeAs('blogs', $imageName, 'public');
        // $image->move(public_path('storage/blogs'), $imageName);

        //save the new image name to database
        $data['image'] = $imageName;
        $data['user_id'] = Auth::user()->id;


        // dd($request->all());
        // $data['user_id'] = Auth::id();
        // if ($request->hasFile('image')) {
        //     $imagePath = $request->file('image')->store('blogs', 'public');
        //     $data['image'] = $imagePath;
        // }

        Blog::create($data);

        return back()->with('Blogstatus', 'Blog created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('theme.singleBlog', compact('blog'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        if ($blog->user_id == Auth::user()->id) {
            $categories = Category::get();
            return view('theme.blogs.edit', compact('blog', 'categories'));
        }
        abort(403);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        if ($blog->user_id == Auth::user()->id) {

            $data = $request->all();

            if ($request->hasFile('image')) {

                //change it's current name
                if ($request->hasFile('image')) {

                    Storage::delete('public/blogs/$blog->image');
                    $image = $request->image;
                    //$imagePath = $request->file('image')->store('blogs', 'public');
                    $imageName = time() . '-' . $image->getClientOriginalName();
                    //move the image to my project
                    $image->storeAs('blogs', $imageName, 'public');
                    //save the new image name to database
                    $data['image'] = $imageName;


                }

            }

            $blog->update($data);

            return back()->with('Blogstatus', 'Blog updated successfully.');
        }
        abort(403);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // dd($blog);
        if ($blog->user_id == Auth::user()->id) {
            Storage::delete('public/blogs/$blog->image');
            $blog->delete();
            return back()->with('BlogDeletestatus', 'Blog deleted successfully.');
        }
        abort(403);
    }
}
