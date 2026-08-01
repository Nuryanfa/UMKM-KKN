<?php

namespace App\Services\Dashboard;

use App\Models\Umkm;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Carbon\Carbon;

class DashboardRepository
{
    public function getTotalUmkm(): int
    {
        return Umkm::count();
    }

    public function getActiveUmkm(): int
    {
        return Umkm::where('status', 'aktif')->count();
    }

    public function getTotalProducts(): int
    {
        return Product::count();
    }

    public function getActiveProducts(): int
    {
        return Product::where('is_active', true)->count();
    }

    public function getTotalCategories(): int
    {
        return Category::count();
    }

    public function getNewOrdersCount(): int
    {
        return Order::whereDate('created_at', Carbon::today())->count();
    }

    public function getMonthlyOrdersCount(): int
    {
        return Order::whereMonth('created_at', Carbon::now()->month)->count();
    }

    public function getRecentOrders(int $limit = 5)
    {
        return Order::orderBy('created_at', 'desc')->take($limit)->get();
    }
}
