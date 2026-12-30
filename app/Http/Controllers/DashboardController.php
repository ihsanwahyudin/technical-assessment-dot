<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $productCount = Product::query()->count();
        $activeCount = Product::query()->active()->count();

        $lowStockProducts = Product::query()
            ->lowStock()
            ->with('categories')
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(5)
            ->get();

        $categories = Category::query()->mostProducts()->get();

        $users = User::query()->mostProducts()->get();

        return view('dashboard', [
            'productCount' => $productCount,
            'activeCount' => $activeCount,
            'lowStockProducts' => $lowStockProducts,
            'categories' => $categories,
            'users' => $users,
        ]);
    }
}
