<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user_count = User::get()->count();
        $product_count = Product::get()->count();
        return Inertia::render('Dashboard', [
            'user_count' => $user_count,
            'product_count' => $product_count,
        ]);
    }
}
