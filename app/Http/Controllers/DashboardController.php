<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\PackageReturn;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data ringkasan untuk widget di dashboard
        $totalProducts = Product::sum('stock'); // Total seluruh fisik barang
        $totalOrders = Order::count(); // Total pesanan masuk
        $totalReturns = PackageReturn::count(); // Total paket retur/cancel

        return view('dashboard', compact('totalProducts', 'totalOrders', 'totalReturns'));
    }
}
