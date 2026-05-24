<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PickupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pickup_order')->insert([
            [
                'id_pickup' => 'PU230423010',
                'id_user' => 'A230423010',
                'date_pickup' => '2023-04-23',
                'time_pickup' => '10:00:00',
                'location_pickup' => 'Jakarta',
                'customer_id' => 1,
                'customer_name' => 'Alex',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU190523020',
                'id_user' => 'B190523020',
                'date_pickup' => '2023-05-23',
                'time_pickup' => '14:00:00',
                'location_pickup' => 'Bandung',
                'customer_id' => 2,
                'customer_name' => 'Budi',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU230623030',
                'id_user' => 'C230623030',
                'date_pickup' => '2023-06-23',
                'time_pickup' => '09:30:00',
                'location_pickup' => 'Surabaya',
                'customer_id' => 3,
                'customer_name' => 'Citra',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU230723040',
                'id_user' => 'D230723040',
                'date_pickup' => '2023-07-23',
                'time_pickup' => '16:00:00',
                'location_pickup' => 'Yogyakarta',
                'customer_id' => 4,
                'customer_name' => 'Dian',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU230823050',
                'id_user' => 'E230823050',
                'date_pickup' => '2023-08-23',
                'time_pickup' => '11:15:00',
                'location_pickup' => 'Medan',
                'customer_id' => 5,
                'customer_name' => 'Erwin',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU230923060',
                'id_user' => 'F230923060',
                'date_pickup' => '2023-09-23',
                'time_pickup' => '08:45:00',
                'location_pickup' => 'Malang',
                'customer_id' => 6,
                'customer_name' => 'Fajar',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU231023070',
                'id_user' => 'G231023070',
                'date_pickup' => '2023-10-23',
                'time_pickup' => '12:30:00',
                'location_pickup' => 'Bali',
                'customer_id' => 7,
                'customer_name' => 'Gina',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU231123080',
                'id_user' => 'H231123080',
                'date_pickup' => '2023-11-23',
                'time_pickup' => '13:00:00',
                'location_pickup' => 'Lampung',
                'customer_id' => 8,
                'customer_name' => 'Hadi',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pickup' => 'PU231223090',
                'id_user' => 'I231223090',
                'date_pickup' => '2023-12-23',
                'time_pickup' => '15:00:00',
                'location_pickup' => 'Palembang',
                'customer_id' => 9,
                'customer_name' => 'Indra',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU231223012',
                'id_user' => 'J231123012',
                'date_pickup' => '2023-12-23',
                'time_pickup' => '17:00:00',
                'location_pickup' => 'Semarang',
                'customer_id' => 10,
                'customer_name' => 'Jasmine',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU231323016',
                'id_user' => 'K231223016',
                'date_pickup' => '2023-12-31',
                'time_pickup' => '10:00:00',
                'location_pickup' => 'Jakarta',
                'customer_id' => 11,
                'customer_name' => 'Kurniawan',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU240123019',
                'id_user' => 'L231123019',
                'date_pickup' => '2024-01-24',
                'time_pickup' => '11:30:00',
                'location_pickup' => 'Bandung',
                'customer_id' => 12,
                'customer_name' => 'Lili',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU240223001',
                'id_user' => 'M201023001',
                'date_pickup' => '2024-02-24',
                'time_pickup' => '14:45:00',
                'location_pickup' => 'Surabaya',
                'customer_id' => 13,
                'customer_name' => 'Miko',
                'status_sales' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU240323013',
                'id_user' => 'N231123013',
                'date_pickup' => '2024-03-24',
                'time_pickup' => '16:30:00',
                'location_pickup' => 'Yogyakarta',
                'customer_id' => 14,
                'customer_name' => 'Nina',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_pickup' => 'PU240423018',
                'id_user' => 'O231023018',
                'date_pickup' => '2024-04-24',
                'time_pickup' => '18:00:00',
                'location_pickup' => 'Medan',
                'customer_id' => 15,
                'customer_name' => 'Omar',
                'status_sales' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
