<?php

namespace Database\Seeders;

use App\Models\User; // Pastikan ini 'App\Models\User', bukan 'app\...'
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $usersData = [
            [
                'id_user' => 'A230423010',
                'phone_user' => '081234567890',
                'username' => 'alexjar',
                'email' => 'AlexJar@gmail.com',
                'password' => 'Alx2023',
                'role' => 'admin'
            ],
            [
                'id_user' => 'B190523020',
                'phone_user' => '082345678901',
                'username' => 'budi_setiawan',
                'email' => 'BudiSetiawan@gmail.com',
                'password' => 'BudiSet',
                'role' => 'customer'
            ],
            [
                'id_user' => 'C230623030',
                'phone_user' => '083456789012',
                'username' => 'citrawijaya',
                'email' => 'CitraWijaya@gmail.com',
                'password' => 'Citra@23',
                'role' => 'admin'
            ],
            [
                'id_user' => 'D230723040',
                'phone_user' => '084567890123',
                'username' => 'dianputri',
                'email' => 'DianPutri@gmail.com',
                'password' => 'Diap89',
                'role' => 'customer'
            ],
            [
                'id_user' => 'E230823050',
                'phone_user' => '085678901234',
                'username' => 'erwwinsutrisno',
                'email' => 'ErwwinSutrisno@gmail.com',
                'password' => 'Erwn20',
                'role' => 'admin'
            ],
            [
                'id_user' => 'F230923060',
                'phone_user' => '086789012345',
                'username' => 'fajarbudi',
                'email' => 'FajarBudi@gmail.com',
                'password' => 'Far203$',
                'role' => 'customer'
            ],
            [
                'id_user' => 'G231023070',
                'phone_user' => '087890123456',
                'username' => 'ginarahmawati',
                'email' => 'GinaRahmawati@gmail.com',
                'password' => 'Ginahm23',
                'role' => 'admin'
            ],
            [
                'id_user' => 'H231123080',
                'phone_user' => '088901234567',
                'username' => 'hadisutanto',
                'email' => 'HadiSutanto@gmail.com',
                'password' => '2023Suta',
                'role' => 'customer'
            ],
            [
                'id_user' => 'I231223090',
                'phone_user' => '089012345678',
                'username' => 'indrapermana',
                'email' => 'IndraPermana@gmail.com',
                'password' => 'Indr12$',
                'role' => 'admin'
            ],
            [
                'id_user' => 'J231123012',
                'phone_user' => '081234567891',
                'username' => 'jasmineayu',
                'email' => 'JasmineAyu@gmail.com',
                'password' => 'Ja!Ayu',
                'role' => 'customer'
            ],
            [
                'id_user' => 'K231223016',
                'phone_user' => '082345678902',
                'username' => 'kurniatama',
                'email' => 'KurniawanTama@gmail.com',
                'password' => 'Kurn23',
                'role' => 'admin'
            ],
            [
                'id_user' => 'L231123019',
                'phone_user' => '083456789013',
                'username' => 'liliswulandari',
                'email' => 'LilisWulandari@gmail.com',
                'password' => 'Li23!',
                'role' => 'customer'
            ],
            [
                'id_user' => 'M201023001',
                'phone_user' => '084567890124',
                'username' => 'mikoaldi',
                'email' => 'MikoAldi@gmail.com',
                'password' => 'Mio023',
                'role' => 'admin'
            ],
            [
                'id_user' => 'N231123013',
                'phone_user' => '085678901235',
                'username' => 'ninaratnasari',
                'email' => 'NinaRatnasari@gmail.com',
                'password' => 'Niaw23$',
                'role' => 'customer'
            ],
            [
                'id_user' => 'O231023018',
                'phone_user' => '086789012346',
                'username' => 'omarhendri',
                'email' => 'OmarHendri@gmail.com',
                'password' => 'Oar3',
                'role' => 'admin'
            ]
        ];

        // LANGKAH 2: GUNAKAN variabel $usersData di dalam loop
        foreach ($usersData as $userData) {
            // Membuat record user di tabel 'users'.
            $user = User::create([
                'id_user' => $userData['id_user'],
                'phone_user' => $userData['phone_user'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'email_verified_at' => now(),
            ]);

            // Memberitahu Spatie untuk membuat 'link' di tabel 'model_has_roles'.
            $user->assignRole($userData['role']);
        }
    }
}
