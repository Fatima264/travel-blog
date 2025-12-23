<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Blog;

class ThemeController extends Controller
{
    public function index()
    {
        // $blogs = Blog::latest()->take(3)->get();
        $blogs = Blog::paginate(4);
        return view('theme.index', compact('blogs'));
    }

    public function category($id)
    {
        $categoryName = Category::find($id)->name;
        $blogs = Blog::where('category_id', $id)->paginate(4);
        return view('theme.category', compact('blogs', 'categoryName'));
    }

    public function contact()
    {
        return view('theme.contact');
    }
    // public function singleBlog()
    // {
    //     $blog = Blog::all();
    //     return view('theme.singleBlog', compact('blog'));
    // }
    public function login()
    {
        return view('theme.login');
    }
    public function register()
    {
        return view('theme.register');
    }
}
