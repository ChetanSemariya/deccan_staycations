<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PrivacyPolicy;

class PrivacyPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $privacyPolicyRecords = [
            ['id'=>1, 'title'=>'Privacy Policy', 'description'=>'Lorem ipsum is simply dummy text of typesetting industry'],
        ];
        
        PrivacyPolicy::insert($privacyPolicyRecords);
    }
}
