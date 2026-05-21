<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public static function getRawData()
    {
        return [
            [
                'id' => 1,
                'name' => 'Laptop',
                'stock' => 20,
                'price' => 12000000,
                'category' => 'Elektronik'
            ],
            [
                'id' => 2,
                'name' => 'Keyboard',
                'stock' => 15,
                'price' => 350000,
                'category' => 'Elektronik'
            ],
            [
                'id' => 3,
                'name' => 'Mouse',
                'stock' => 10,
                'price' => 250000,
                'category' => 'Elektronik'
            ]
        ];
    }

    public function index()
    {
        return response()->json(
            self::getRawData()
        );
    }

    public function show(string $id)
    {
        $products = self::getRawData();

        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return response()->json(
                    $product
                );
            }
        }
        return response()->json([
            'message' => 'Product tidak ditemukan'
        ], 404);
    }

    public function search(Request $request)
    {
        $name = strtolower($request->query('name'));
        $products = self::getRawData();
        $result = [];

        foreach ($products as $product) {
            if (
                strtolower($product['name']) == $name
            ) {
                $result[] = $product;
            }
        }
        return response()->json($result);
    }
    public function filterStock(Request $request)
    {
        $stock = $request->query('stock');
        $products = self::getRawData();
        $result = [];

        foreach ($products as $product) {
            if (
                $product['stock'] > $stock
            ) {
                $result[] = $product;
            }
        }
        return response()->json($result);
    }
    public function category(
        string $category,
        Request $request
    ) {
        $minPrice =
            $request->min_price;

        $products =
            self::getRawData();

        $result = [];

        foreach ($products as $product) {
            if (
                strtolower(
                    $product['category']
                ) == strtolower($category)

                &&

                $product['price']
                >= $minPrice
            ) {
                $result[] = $product;
            }
        }

        return response()->json(
            $result
        );
    }
    public function minStock(string $stock)
    {
        $products = self::getRawData();

        $result = [];

        foreach ($products as $product) {
            if ($product['stock'] >= $stock) {
                $result[] = $product;
            }
        }

        return response()->json($result);
    }
    public function maxPrice(string $price)
    {
        $products = self::getRawData();

        $result = [];

        foreach ($products as $product) {
            if ($product['price'] <= $price) {
                $result[] = $product;
            }
        }

        return response()->json($result);
    }
}