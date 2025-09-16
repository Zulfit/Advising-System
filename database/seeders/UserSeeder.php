<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected static ?string $password;

    public function run(): void
    {
        $users = [
            [
                'name' => 'Nurul Syahida binti Hishamuddin',
                'user_id' => 'IS01081959',
                'email' => 'IS01081959@student.uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Student',
                'profile_picture' => 'syida.png',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Muhammad Zulfitri Hakeem bin Masiran',
                'user_id' => 'SW01082144',
                'email' => 'SW01082144@student.uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Student',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'ROHAINI RAMLI, TS. DR.',
                'user_id' => 'UNI01081001',
                'email' => 'rohaini@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'profile_picture' => 'rohaini.png',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'HIDAYAH BTE SULAIMAN, DR.',
                'user_id' => 'UNI01081002',
                'email' => 'hidayah@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'profile_picture' => 'hidayah.png',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'ROSNAFISAH SULAIMAN, TS. DR.',
                'user_id' => 'UNI01081003',
                'email' => 'rosnafisah@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'profile_picture' => 'rosnafisah.jpg',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'AMMUTHAVALI A/P RAMASAMY, TS. DR.',
                'user_id' => 'UNI01081004',
                'email' => 'Ammutha@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'ESZLEEN BT SIES, PUAN',
                'user_id' => 'UNI01081005',
                'email' => 'Eszleen@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'EZE MANZURA BTE MOHD MAHIDIN, TS.',
                'user_id' => 'UNI01081006',
                'email' => 'Ezemanzura@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'JASPALJEET SINGH A.L RANJIT SINGH, PROF. MADYA TS. DR.',
                'user_id' => 'UNI01081007',
                'email' => 'Jaspaljeet@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'MD NABIL BIN AHMAD ZAWAWI, TS.',
                'user_id' => 'UNI01081008',
                'email' => 'MdNabil@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'MOHD ZIN BIN MOKHTAR, ENCIK',
                'user_id' => 'UNI01081009',
                'email' => 'Zin@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'NAZRITA BTE IBRAHIM, TS. DR.',
                'user_id' => 'UNI01081010',
                'email' => 'Nazrita@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'MUTAHIR BIN MOHAMED ARIFF, MR',
                'user_id' => 'UNI01081011',
                'email' => 'Mutahir@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'NUR LAILA BTE AB GHANI, TS.',
                'user_id' => 'UNI01081012',
                'email' => 'Laila@uniten.edu.my',
                'email_verified_at' => now(),
                'role' => 'Lecturer',
                'password' => static::$password ??= Hash::make('password'),
                'remember_token' => Str::random(10),
            ],
        ];

        foreach ($users as $user){
            User::create($user);
        }
    }
}
