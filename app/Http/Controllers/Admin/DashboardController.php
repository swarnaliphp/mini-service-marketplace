<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.dashboard', compact('categories'));
    }
}
