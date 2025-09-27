<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Elasticsearch\Client;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private $elasticsearch;

    public function __construct(Client $elasticsearch)
    {
        $this->elasticsearch = $elasticsearch;
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $product = Product::search($query)->first();

        if ($product) {
            return redirect()->route('catalog.show', $product);
        }

        return view('search.results', ['products' => collect(), 'query' => $query]);
    }
}
