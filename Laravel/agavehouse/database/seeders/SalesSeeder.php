<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sales')->insert([
            [
                'id_sales' => 'A230423001010',
                'id_user' => 'A230423010',
                'id_pickup' => 'PU230423010',
                'id_cart' => 'CA23042301001',
                'id_product' => 'PR0001', // Menambahkan id_product
                'price_sales' => 250000.00,
                'discount_sales' => 5000.00,
                'id_payment' => 'CSH',
                'date_sales' => '2023-04-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'B190523002020',
                'id_user' => 'B190523020',
                'id_pickup' => 'PU190523020',
                'id_cart' => 'CB19052302001',
                'id_product' => 'PR0002', // Menambahkan id_product
                'price_sales' => 300000.00,
                'discount_sales' => 4000.00,
                'id_payment' => 'CRD',
                'date_sales' => '2023-05-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'C230623003030',
                'id_user' => 'C230623030',
                'id_pickup' => 'PU230623030',
                'id_cart' => 'CC23062303001',
                'id_product' => 'PR0003', // Menambahkan id_product
                'price_sales' => 150000.00,
                'discount_sales' => 2000.00,
                'id_payment' => 'EMN',
                'date_sales' => '2023-06-23',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'D230723004040',
                'id_user' => 'D230723040',
                'id_pickup' => 'PU230723040',
                'id_cart' => 'CD23072304001',
                'id_product' => 'PR0004', // Menambahkan id_product
                'price_sales' => 500000.00,
                'discount_sales' => 7000.00,
                'id_payment' => 'CSH',
                'date_sales' => '2023-07-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'E230823005050',
                'id_user' => 'E230823050',
                'id_pickup' => 'PU230823050',
                'id_cart' => 'CE23082305001',
                'id_product' => 'PR0005', // Menambahkan id_product
                'price_sales' => 200000.00,
                'discount_sales' => 3000.00,
                'id_payment' => 'CRD',
                'date_sales' => '2023-08-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'F230923006060',
                'id_user' => 'F230923060',
                'id_pickup' => 'PU230923060',
                'id_cart' => 'CF23092306001',
                'id_product' => 'PR0006', // Menambahkan id_product
                'price_sales' => 350000.00,
                'discount_sales' => 2500.00,
                'id_payment' => 'EMN',
                'date_sales' => '2023-09-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'G231023007070',
                'id_user' => 'G231023070',
                'id_pickup' => 'PU231023070',
                'id_cart' => 'CG23102307001',
                'id_product' => 'PR0007', // Menambahkan id_product
                'price_sales' => 450000.00,
                'discount_sales' => 10000.00,
                'id_payment' => 'CSH',
                'date_sales' => '2023-10-23',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'H231123008080',
                'id_user' => 'H231123080',
                'id_pickup' => 'PU231123080',
                'id_cart' => 'CH23112308001',
                'id_product' => 'PR0008', // Menambahkan id_product
                'price_sales' => 100000.00,
                'discount_sales' => 1500.00,
                'id_payment' => 'CRD',
                'date_sales' => '2023-11-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'I231223009090',
                'id_user' => 'I231223090',
                'id_pickup' => 'PU231223090',
                'id_cart' => 'CI23122309001',
                'id_product' => 'PR0009', // Menambahkan id_product
                'price_sales' => 220000.00,
                'discount_sales' => 3000.00,
                'id_payment' => 'EMN',
                'date_sales' => '2023-12-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'J231123010012',
                'id_user' => 'J231123012',
                'id_pickup' => 'PU231223012',
                'id_cart' => 'CJ23112301201',
                'id_product' => 'PR0010', // Menambahkan id_product
                'price_sales' => 400000.00,
                'discount_sales' => 6000.00,
                'id_payment' => 'CSH',
                'date_sales' => '2023-11-23',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'K231223011016',
                'id_user' => 'K231223016',
                'id_pickup' => 'PU231323016',
                'id_cart' => 'CK23122301601',
                'id_product' => 'PR0011', // Menambahkan id_product
                'price_sales' => 280000.00,
                'discount_sales' => 5000.00,
                'id_payment' => 'CRD',
                'date_sales' => '2023-12-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'L231123012019',
                'id_user' => 'L231123019',
                'id_pickup' => 'PU240123019',
                'id_cart' => 'CL23112301901',
                'id_product' => 'PR0012', // Menambahkan id_product
                'price_sales' => 350000.00,
                'discount_sales' => 4500.00,
                'id_payment' => 'EMN',
                'date_sales' => '2023-10-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'M201023013001',
                'id_user' => 'M201023001',
                'id_pickup' => 'PU240223001',
                'id_cart' => 'CM20102300101',
                'id_product' => 'PR0013', // Menambahkan id_product
                'price_sales' => 120000.00,
                'discount_sales' => 1000.00,
                'id_payment' => 'CSH',
                'date_sales' => '2023-11-23',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'N231223014013',
                'id_user' => 'N231123013',
                'id_pickup' => 'PU240323013',
                'id_cart' => 'CN23122301301',
                'id_product' => 'PR0014', // Menambahkan id_product
                'price_sales' => 500000.00,
                'discount_sales' => 12000.00,
                'id_payment' => 'CRD',
                'date_sales' => '2023-12-23',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sales' => 'O240423015018',
                'id_user' => 'O231023018',
                'id_pickup' => 'PU240423018',
                'id_cart' => 'CO23102301801',
                'id_product' => 'PR0015', // Menambahkan id_product
                'price_sales' => 450000.00,
                'discount_sales' => 10000.00,
                'id_payment' => 'CRD',
                'date_sales' => '2023-12-24',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
