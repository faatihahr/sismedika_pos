<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 24; $i++) {
            $status = 'available';
            
            if (in_array($i, [6, 12, 18, 24])) {
                $status = 'occupied';
            }
            
            Table::create([
                'table_number' => $i,
                'status' => $status,
            ]);
        }
    }
}
