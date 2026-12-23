<?php

namespace App\Http\Controllers;

use App\Support\Prices;
use Illuminate\Contracts\View\View;

class PriceController extends Controller
{
    /**
     * Show the starting prices and what they depend on.
     */
    public function __invoke(): View
    {
        $prices = Prices::all();

        return view('site.prices', [
            'content' => __('prices', $prices),
            'prices' => $prices,
        ]);
    }
}
