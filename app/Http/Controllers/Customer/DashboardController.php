<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 'active')->get();

        $services = Service::with('category')
                        ->where('status', 'active')
                        ->latest()
                        ->get();

        return view('customer.dashboard', compact('categories', 'services'));
    }
}
