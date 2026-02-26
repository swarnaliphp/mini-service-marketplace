<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Category;

class ServiceController extends Controller
{
     public function index(Request $request)
    {
        $categories = Category::where('status', 'active')->get();

        $query = Service::with('category')
                    ->where('status', 'active')
                    ->whereHas('category', function ($q) {
                        $q->where('status', 'active');
                    });

        // Search by title
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by price range
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        $services = $query->latest()->paginate(9);

        return view('customer.services.index',
            compact('services', 'categories'));
        
    }

    public function byCategory($id)
{
    $category = Category::where('status', 'active')
                    ->findOrFail($id);

    $services = Service::where('category_id', $id)
                    ->where('status', 'active')
                    ->get();

    return view('customer.services', compact('category', 'services'));
}

}