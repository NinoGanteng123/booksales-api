<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = [
            [
                'order_number' => 'ORD-0001',
                'customer_id' => 2,
                'book_id' => 1,
                'total_amount' => 170000,
            ],
            [
                'order_number' => 'ORD-0002',
                'customer_id' => 2,
                'book_id' => 2,
                'total_amount' => 79000,
            ],
            [
                'order_number' => 'ORD-0003',
                'customer_id' => 2,
                'book_id' => 3,
                'total_amount' => 240000,
            ],
            [
                'order_number' => 'ORD-0004',
                'customer_id' => 2,
                'book_id' => 4,
                'total_amount' => 95000,
            ],
            [
                'order_number' => 'ORD-0005',
                'customer_id' => 2,
                'book_id' => 5,
                'total_amount' => 220000,
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }
    }
}
