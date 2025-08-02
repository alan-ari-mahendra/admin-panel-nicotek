<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Sushi\Sushi;

class Product extends Model
{
    use Sushi;

    /**
     * Model Rows
     *
     * @return void
     */
    // public function getRows()
    // {
    //     //API
    //     $products = Http::get('https://dummyjson.com/products')->json();

    //     //filtering some attributes
    //     $products = Arr::map($products['products'], function ($item) {
    //         return Arr::only(
    //             $item,
    //             [
    //                 'id',
    //                 'title',
    //                 'description',
    //                 'price',
    //                 'rating',
    //                 'brand',
    //                 'category',
    //                 'thumbnail',
    //             ]
    //         );
    //     });
    //     // dd($products);
    //     return $products;
    // }
    public function getRows(): array
    {
        $response = Http::get('https://dummyjson.com/products');

        $products = collect($response->json('products'))
            ->map(fn($item) => Arr::only($item, [
                'id',
                'title',
                'description',
                'price',
                'rating',
                'brand',
                'category',
                'thumbnail',
            ]))
            ->toArray();

        // return $products;
        dd($products);
    }
}
