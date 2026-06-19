<?php

namespace App\Http\Controllers;

use App\Models\StockMutation;

class StockMutationController extends Controller
{
    public function index() {
        // Mengambil seluruh riwayat mutasi otomatis dari sistem
        $mutations = StockMutation::with(['product', 'supplier', 'user'])->latest()->get();
        return view('stock_mutations.index', compact('mutations'));
    }
}
