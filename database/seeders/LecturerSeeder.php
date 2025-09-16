<?php

namespace Database\Seeders;

use App\Models\Lecturer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected static ?string $password;

    public function run(): void
    {
        $lecturers = [
            [
                'lecturer_name' => 'ROHAINI RAMLI, TS. DR.',
                'lecturer_id' => 'UNI01081001',
                'lecturer_email' => 'rohaini@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => 'TC4-023 (Library)',
                'contact_num' => '03-8991 2392',
                'profile_picture' => 'rohaini.png'
            ],
            [
                'lecturer_name' => 'HIDAYAH BTE SULAIMAN, DR.',
                'lecturer_id' => 'UNI01081002',
                'lecturer_email' => 'hidayah@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => 'BA-2-21',
                'contact_num' => '03-89212020',
                'profile_picture' => 'hidayah.png'
            ],
            [
                'lecturer_name' => 'ROSNAFISAH SULAIMAN, TS. DR.',
                'lecturer_id' => 'UNI01081003',
                'lecturer_email' => 'rosnafisah@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => 'BA-3-C55',
                'contact_num' => '03-89212020',
                'profile_picture' => 'rosnafisah.jpg'
            ],
            [
                'lecturer_name' => 'AMMUTHAVALI A/P RAMASAMY, TS. DR.',
                'lecturer_id' => 'UNI01081004',
                'lecturer_email' => 'Ammutha@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'ammutha.jpg'
            ],
            [
                'lecturer_name' => 'ESZLEEN BT SIES, PUAN',
                'lecturer_id' => 'UNI01081005',
                'lecturer_email' => 'Eszleen@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'eszleen.jpg'
            ],
            [
                'lecturer_name' => 'EZE MANZURA BTE MOHD MAHIDIN, TS.',
                'lecturer_id' => 'UNI01081006',
                'lecturer_email' => 'Ezemanzura@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'eze.jpg'
            ],
            [
                'lecturer_name' => 'JASPALJEET SINGH A.L RANJIT SINGH, PROF. MADYA TS. DR.',
                'lecturer_id' => 'UNI01081007',
                'lecturer_email' => 'Jaspaljeet@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'jaspa.jpg'
            ],
            [
                'lecturer_name' => 'MD NABIL BIN AHMAD ZAWAWI, TS.',
                'lecturer_id' => 'UNI01081008',
                'lecturer_email' => 'MdNabil@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'nabil.jpg'
            ],
            [
                'lecturer_name' => 'MOHD ZIN BIN MOKHTAR, ENCIK',
                'lecturer_id' => 'UNI01081009',
                'lecturer_email' => 'Zin@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'zin.jpg'
            ],
            [
                'lecturer_name' => 'NAZRITA BTE IBRAHIM, TS. DR.',
                'lecturer_id' => 'UNI01081010',
                'lecturer_email' => 'Nazrita@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'nazrita.jpg'
            ],
            [
                'lecturer_name' => 'MUTAHIR BIN MOHAMED ARIFF, MR',
                'lecturer_id' => 'UNI01081011',
                'lecturer_email' => 'Mutahir@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'mutahir.jpg'
            ],
            [
                'lecturer_name' => 'NUR LAILA BTE AB GHANI, TS.',
                'lecturer_id' => 'UNI01081012',
                'lecturer_email' => 'Laila@uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'room_num' => '-',
                'contact_num' => '03-89212020',
                'profile_picture' => 'laila.jpg'
            ],
        ];

        foreach ($lecturers as $lecturer){
            Lecturer::create($lecturer);
        }
    }
}
