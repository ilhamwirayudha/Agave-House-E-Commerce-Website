<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('payment_methods')->insert([
            [
                'id_payment' => 'CSH',
                'name_payment' => 'Cash-on-Delivery',
                'account_number_payment' => 1,
                'description_payment' => 'Cash on Delivery payment method',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_payment' => 'CRD',
                'name_payment' => 'Card',
                'account_number_payment' => 2,
                'description_payment' => 'Card payment method',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_payment' => 'EMN',
                'name_payment' => 'E-Money',
                'account_number_payment' => 3,
                'description_payment' => 'E-Money on Delivery payment method',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
