<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;


class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected static ?string $password;
    public function run(): void
    {
        $students = [
            [
                'student_name' => 'Nurul Syahida binti Hishamuddin',
                'student_id' => 'IS01081959',
                'student_email' => 'IS01081959@student.uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'program' => 'Bachelor of Information Technology (Information System)(Hons.)',
                'advisor' => 'Rubijesmin Bt Abdul Latif, Ts.',
                'contact_num' => '013-89212020',
                'profile_picture' => 'syida.png',
            ],
            [
                'student_name' => 'Muhammad Zulfitri Hakeem bin Masiran',
                'student_id' => 'SW01082144',
                'student_email' => 'SW01082144@student.uniten.edu.my',
                'password' => static::$password ??= Hash::make('password'),
                'program' => 'Bachelor of Computer Science(Software Engineering)(Hons.)',
                'advisor' => 'Rubijesmin Bt Abdul Latif, Ts.',
                'contact_num' => '013-89212020',
            ],
        ];

        foreach ($students as $student){
            Student::create($student);
        }
    }
}
