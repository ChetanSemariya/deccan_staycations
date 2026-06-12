<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CancellationReason;

class CancellationReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cancellationRecords = [
            ['id'=>1, 'title'=>'Need to change delivery date / time'],
            ['id'=>2, 'title'=>'The shipping cost is too high / has changed'],
            ['id'=>3, 'title'=>'Items are not ready'],
            ['id'=>4, 'title'=>'Wrong delivery information'],
            ['id'=>5, 'title'=>'The delivery time is too long'],
            ['id'=>6, 'title'=>'Communication issue with the driver'],
            ['id'=>7, 'title'=>'The driver asked to cancel'],
            ['id'=>8, 'title'=>'The driver is not arriving at the specified time'],
            ['id'=>9, 'title'=>'Vehicle or Driver information is different'],
            ['id'=>10, 'title'=>'Need to change order with different details'],
        ];
        
        CancellationReason::insert($cancellationRecords);
    }
}
