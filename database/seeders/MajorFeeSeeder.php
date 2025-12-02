<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorFeeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'RPL' => 4570000,
            'TKJ' => 4450000,
            'AKL' => 4300000,
            'DKV' => 4300000,
        ];
        
        foreach ($data as $code => $fee) {
            Major::where('code', $code)->update(['fee' => $fee]);
        }
        
    }
}
