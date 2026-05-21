<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public static function getRawData()
    {
        return [
            [
                'invoice' => 'INV001',
                'customer' => 'Andi',
                'total' => 500000
            ]
        ];
    }

    public function index()
    {
        return response()->json(
            self::getRawData()
        );
    }

    public function summary()
    {
        $transactions = self::getRawData();

        $totalTransaction = count($transactions);

        $totalNominal = 0;

        foreach ($transactions as $transaction) {
            $totalNominal += $transaction['total'];
        }

        $average =
            $totalNominal / $totalTransaction;

        return response()->json([
            'total_transaction' =>
                $totalTransaction,

            'total_nominal' =>
                $totalNominal,

            'average_transaction' =>
                $average
        ]);
    }
}