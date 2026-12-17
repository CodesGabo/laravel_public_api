<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MovementsTableSeeder extends Seeder
{
    public function run(): void
    {
        $totalMovements = 500;
        $movementDate = Carbon::create(2000, 1, 1, 0, 0, 0);
        
        $movements = [];

        for ($i = 1; $i <= $totalMovements; $i++) {
            $movements[] = [
                'product_id' => rand(1, 9),
                'quantity' => rand(1, 100),
                'movement_type' => rand(0, 1) ? 'in' : 'out',
                'created_at' => $movementDate->format('Y-m-d H:i:s'),
                'updated_at' => $movementDate->format('Y-m-d H:i:s'),
            ];
            
            $hoursToAdd = rand(1, 6); 
            $movementDate->modify("+{$hoursToAdd} hours");
        }

        // insert batch
        DB::table('movements')->insert($movements);
    }
}
