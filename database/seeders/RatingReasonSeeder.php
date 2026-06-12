<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RatingReason;

class RatingReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ratingReasonRecords = [
            ['id'=>1, 'title'=>'Rude / Unprofessional Behavior'],
            ['id'=>2, 'title'=>'Unsafe Driving'],
            ['id'=>3, 'title'=>'Cargo Mishandling'],
            ['id'=>4, 'title'=>'Vehicle Condition'],
            ['id'=>5, 'title'=>'Violation of Instructions'],
            ['id'=>6, 'title'=>'Theft Suspicion'],
            ['id'=>7, 'title'=>'Improper Documentation'],
            ['id'=>8, 'title'=>'Substance Use (Alcohol / Drugs)'],
            ['id'=>9, 'title'=>'Unauthorized Personnel'],
            ['id'=>10, 'title'=>'Lack of ID or Credentials'],
            ['id'=>11, 'title'=>'Communication Issue'],
        ];

        RatingReason::insert($ratingReasonRecords);
    }
}
