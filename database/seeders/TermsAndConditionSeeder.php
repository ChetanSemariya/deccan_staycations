<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TermsAndCondition;

class TermsAndConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tncRecords = [
            ['id'=>1,'title'=>'Terms and Conditions', 'description'=>'Lorem Ipsum is simply dummy text of typesetting industry'],
        ];
        
        TermsAndCondition::insert($tncRecords);
    }
}
