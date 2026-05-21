<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    public static function getRawData()
    {
        return [
            [
                'name' => 'Andi',
                'city' => 'Denpasar'
            ],
            [
                'name' => 'Budi',
                'city' => 'Jakarta'
            ],
        ];
    }

    public function index()
    {
        return response()->json(
            self::getRawData()
        );
    }

    public function city(string $city)
    {
        $customers = self::getRawData();

        $result = [];

        foreach ($customers as $customer)
        {
            if (
                strtolower($customer['city'])
                == strtolower($city)
            )
            {
                $result[] = $customer;
            }
        }

        return response()->json($result);
    }
    public function search(Request $request)
{
    $name = strtolower(
        $request->query('name')
    );

    $customers =
        self::getRawData();

    $result = [];

    foreach($customers as $customer)
    {
        if(
            strtolower(
                $customer['name']
            ) == $name
        )
        {
            $result[] = $customer;
        }
    }

    return response()->json(
        $result
    );
}
}