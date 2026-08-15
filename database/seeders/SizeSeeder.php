<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = [
            ['name' => 'XS', 'size_from' => 34, 'size_to' => 36],
            ['name' => 'S', 'size_from' => 36, 'size_to' => 38],
            ['name' => 'M', 'size_from' => 38, 'size_to' => 40],
            ['name' => 'L', 'size_from' => 40, 'size_to' => 42],
            ['name' => 'XL', 'size_from' => 42, 'size_to' => 44],
            ['name' => 'XXL', 'size_from' => 44, 'size_to' => 46],
            ['name' => '3XL', 'size_from' => 46, 'size_to' => 48],
        ];

        foreach ($sizes as $size) {
            Size::create($size);
        }
    }
}
