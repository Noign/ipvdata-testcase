<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    public function index()
    {
        $productData = Product::query()
            ->whereYear('created_at', date('Y'));

        return view('pages.chart', compact('productData'));
    }
}
