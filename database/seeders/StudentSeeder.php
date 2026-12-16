<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Sample students so the student page has more than one page of results.
     * updateOrCreate (matched on email) means running the seeder twice does not
     * create duplicates.
     */
    public function run(): void
    {
        $names = [
            'Aarav Shrestha', 'Anisha Gurung', 'Bibek Thapa', 'Binita Rai',
            'Chiran Magar', 'Deepa Tamang', 'Dipesh Karki', 'Gita Adhikari',
            'Hari Bhandari', 'Ishita Joshi', 'John Lama', 'Johnny Basnet',
            'Kabita Sherpa', 'Kiran Poudel', 'Manish Koirala', 'Nisha Maharjan',
            'Pooja Khadka', 'Prakash Dahal', 'Rajesh Pandey', 'Sabina Limbu',
            'Sanjay Bista', 'Sita Ghimire', 'Suman Rana', 'Yamuna Oli',
        ];

        foreach ($names as $i => $name) {
            $email = strtolower(str_replace(' ', '.', $name)).'@example.com';

            Student::updateOrCreate(
                ['email' => $email],
                [
                    'name'          => $name,
                    'phone'         => '98'.str_pad((string) (41000000 + $i * 137), 8, '0', STR_PAD_LEFT),
                    'address'       => 'Kathmandu, Nepal',
                    'date_of_birth' => now()->subYears(18 + $i % 10)->subDays($i * 11)->toDateString(),
                ]
            );
        }
    }
}
