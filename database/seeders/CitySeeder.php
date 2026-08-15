<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'القاهرة', 'shipping_price' => 30.00, 'allowed_shipping' => true],
            ['name' => 'الجيزة', 'shipping_price' => 30.00, 'allowed_shipping' => true],
            ['name' => 'الإسكندرية', 'shipping_price' => 40.00, 'allowed_shipping' => true],
            ['name' => 'القليوبية', 'shipping_price' => 35.00, 'allowed_shipping' => true],
            ['name' => 'الشرقية', 'shipping_price' => 45.00, 'allowed_shipping' => true],
            ['name' => 'الدقهلية', 'shipping_price' => 45.00, 'allowed_shipping' => true],
            ['name' => 'الغربية', 'shipping_price' => 45.00, 'allowed_shipping' => true],
            ['name' => 'المنوفية', 'shipping_price' => 40.00, 'allowed_shipping' => true],
            ['name' => 'البحيرة', 'shipping_price' => 45.00, 'allowed_shipping' => true],
            ['name' => 'كفر الشيخ', 'shipping_price' => 50.00, 'allowed_shipping' => true],
            ['name' => 'دمياط', 'shipping_price' => 50.00, 'allowed_shipping' => true],
            ['name' => 'بورسعيد', 'shipping_price' => 50.00, 'allowed_shipping' => true],
            ['name' => 'الإسماعيلية', 'shipping_price' => 50.00, 'allowed_shipping' => true],
            ['name' => 'السويس', 'shipping_price' => 50.00, 'allowed_shipping' => true],
            ['name' => 'الفيوم', 'shipping_price' => 50.00, 'allowed_shipping' => true],
            ['name' => 'بني سويف', 'shipping_price' => 55.00, 'allowed_shipping' => true],
            ['name' => 'المنيا', 'shipping_price' => 55.00, 'allowed_shipping' => true],
            ['name' => 'أسيوط', 'shipping_price' => 60.00, 'allowed_shipping' => true],
            ['name' => 'سوهاج', 'shipping_price' => 60.00, 'allowed_shipping' => true],
            ['name' => 'قنا', 'shipping_price' => 65.00, 'allowed_shipping' => true],
            ['name' => 'الأقصر', 'shipping_price' => 65.00, 'allowed_shipping' => true],
            ['name' => 'أسوان', 'shipping_price' => 70.00, 'allowed_shipping' => true],
            ['name' => 'البحر الأحمر', 'shipping_price' => 75.00, 'allowed_shipping' => true],
            ['name' => 'مطروح', 'shipping_price' => 75.00, 'allowed_shipping' => true],
            ['name' => 'شمال سيناء', 'shipping_price' => 80.00, 'allowed_shipping' => false],
            ['name' => 'جنوب سيناء', 'shipping_price' => 80.00, 'allowed_shipping' => true],
            ['name' => 'الوادي الجديد', 'shipping_price' => 85.00, 'allowed_shipping' => true],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}
