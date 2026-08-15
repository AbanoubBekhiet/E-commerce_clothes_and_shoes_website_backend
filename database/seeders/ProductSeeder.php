<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sizeIds = Size::pluck('id')->toArray();

        $products = [
            [
                'name' => 'Classic Cotton T-Shirt',
                'description' => 'A premium quality cotton t-shirt with a comfortable fit. Perfect for everyday wear with soft breathable fabric that keeps you cool all day long.',
                'price' => 249.99,
                'category_id' => 1, // T-Shirts
                'variants' => [
                    ['color' => 'White', 'quantity' => 50, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 45, 'price_override' => null],
                    ['color' => 'Navy', 'quantity' => 30, 'price_override' => null],
                    ['color' => 'Red', 'quantity' => 25, 'price_override' => 269.99],
                ],
            ],
            [
                'name' => 'Graphic Print T-Shirt',
                'description' => 'Trendy graphic print t-shirt made from 100% organic cotton. Features bold artistic designs that make a statement.',
                'price' => 299.99,
                'category_id' => 1, // T-Shirts
                'variants' => [
                    ['color' => 'White', 'quantity' => 40, 'price_override' => null],
                    ['color' => 'Gray', 'quantity' => 35, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 50, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Slim Fit Oxford Shirt',
                'description' => 'A sophisticated oxford shirt with a slim fit design. Ideal for both casual and semi-formal occasions with premium button-down collar.',
                'price' => 549.99,
                'category_id' => 2, // Shirts
                'variants' => [
                    ['color' => 'White', 'quantity' => 30, 'price_override' => null],
                    ['color' => 'Light Blue', 'quantity' => 35, 'price_override' => null],
                    ['color' => 'Pink', 'quantity' => 20, 'price_override' => null],
                    ['color' => 'Striped Blue', 'quantity' => 15, 'price_override' => 579.99],
                ],
            ],
            [
                'name' => 'Linen Casual Shirt',
                'description' => 'Lightweight linen shirt perfect for hot Egyptian summers. Relaxed fit with a breathable weave that keeps you comfortable in the heat.',
                'price' => 499.99,
                'category_id' => 2, // Shirts
                'variants' => [
                    ['color' => 'Beige', 'quantity' => 25, 'price_override' => null],
                    ['color' => 'White', 'quantity' => 30, 'price_override' => null],
                    ['color' => 'Olive', 'quantity' => 20, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Chino Pants',
                'description' => 'Classic chino pants with a tailored fit. Versatile enough for office wear and weekend outings with stretch comfort fabric.',
                'price' => 599.99,
                'category_id' => 3, // Pants
                'variants' => [
                    ['color' => 'Khaki', 'quantity' => 40, 'price_override' => null],
                    ['color' => 'Navy', 'quantity' => 35, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 30, 'price_override' => null],
                    ['color' => 'Olive', 'quantity' => 25, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Slim Fit Jeans',
                'description' => 'Modern slim fit jeans crafted from premium denim. Features a comfortable stretch fabric with classic 5-pocket design.',
                'price' => 699.99,
                'category_id' => 4, // Jeans
                'variants' => [
                    ['color' => 'Dark Blue', 'quantity' => 50, 'price_override' => null],
                    ['color' => 'Light Blue', 'quantity' => 40, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 45, 'price_override' => null],
                    ['color' => 'Gray', 'quantity' => 20, 'price_override' => 749.99],
                ],
            ],
            [
                'name' => 'Ripped Skinny Jeans',
                'description' => 'Stylish ripped skinny jeans with a contemporary look. Made from high-quality stretch denim for all-day comfort.',
                'price' => 749.99,
                'category_id' => 4, // Jeans
                'variants' => [
                    ['color' => 'Blue', 'quantity' => 35, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 30, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Leather Bomber Jacket',
                'description' => 'Premium faux leather bomber jacket with a soft inner lining. A timeless piece that adds edge to any outfit.',
                'price' => 1299.99,
                'category_id' => 5, // Jackets
                'variants' => [
                    ['color' => 'Black', 'quantity' => 15, 'price_override' => null],
                    ['color' => 'Brown', 'quantity' => 10, 'price_override' => null],
                    ['color' => 'Tan', 'quantity' => 10, 'price_override' => 1349.99],
                ],
            ],
            [
                'name' => 'Denim Jacket',
                'description' => 'Classic denim jacket with a modern wash. A wardrobe essential that pairs perfectly with any casual outfit.',
                'price' => 899.99,
                'category_id' => 5, // Jackets
                'variants' => [
                    ['color' => 'Blue', 'quantity' => 25, 'price_override' => null],
                    ['color' => 'Light Blue', 'quantity' => 20, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 15, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Pullover Hoodie',
                'description' => 'Cozy pullover hoodie made from premium fleece. Features a kangaroo pocket and adjustable drawstring hood for ultimate comfort.',
                'price' => 449.99,
                'category_id' => 6, // Hoodies
                'variants' => [
                    ['color' => 'Black', 'quantity' => 50, 'price_override' => null],
                    ['color' => 'Gray', 'quantity' => 45, 'price_override' => null],
                    ['color' => 'Navy', 'quantity' => 35, 'price_override' => null],
                    ['color' => 'Maroon', 'quantity' => 25, 'price_override' => null],
                    ['color' => 'Forest Green', 'quantity' => 20, 'price_override' => 469.99],
                ],
            ],
            [
                'name' => 'Zip-Up Hoodie',
                'description' => 'Versatile zip-up hoodie with a soft cotton blend. Perfect layering piece for cooler evenings with two side pockets.',
                'price' => 499.99,
                'category_id' => 6, // Hoodies
                'variants' => [
                    ['color' => 'Charcoal', 'quantity' => 30, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 40, 'price_override' => null],
                    ['color' => 'Burgundy', 'quantity' => 20, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Summer Maxi Dress',
                'description' => 'Elegant maxi dress with flowing silhouette. Lightweight and breezy fabric perfect for warm weather occasions.',
                'price' => 799.99,
                'category_id' => 7, // Dresses
                'variants' => [
                    ['color' => 'Floral', 'quantity' => 20, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 25, 'price_override' => null],
                    ['color' => 'Navy', 'quantity' => 15, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Canvas Sneakers',
                'description' => 'Lightweight canvas sneakers with a rubber sole. Classic design that goes with everything from jeans to shorts.',
                'price' => 399.99,
                'category_id' => 8, // Shoes
                'variants' => [
                    ['color' => 'White', 'quantity' => 60, 'price_override' => null],
                    ['color' => 'Black', 'quantity' => 55, 'price_override' => null],
                    ['color' => 'Navy', 'quantity' => 30, 'price_override' => null],
                    ['color' => 'Red', 'quantity' => 20, 'price_override' => 429.99],
                ],
            ],
            [
                'name' => 'Leather Belt',
                'description' => 'Genuine leather belt with a polished buckle. A classic accessory that completes any formal or casual look.',
                'price' => 199.99,
                'category_id' => 9, // Accessories
                'variants' => [
                    ['color' => 'Black', 'quantity' => 40, 'price_override' => null],
                    ['color' => 'Brown', 'quantity' => 35, 'price_override' => null],
                    ['color' => 'Tan', 'quantity' => 20, 'price_override' => null],
                ],
            ],
            [
                'name' => 'Crossbody Bag',
                'description' => 'Stylish crossbody bag with multiple compartments. Made from durable materials with adjustable strap for everyday use.',
                'price' => 649.99,
                'category_id' => 10, // Bags
                'variants' => [
                    ['color' => 'Black', 'quantity' => 25, 'price_override' => null],
                    ['color' => 'Brown', 'quantity' => 20, 'price_override' => null],
                    ['color' => 'Camel', 'quantity' => 15, 'price_override' => 679.99],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'];
            unset($productData['variants']);

            $product = Product::create($productData);

            foreach ($variants as $variantData) {
                $randomSizeId = $sizeIds[array_rand($sizeIds)];

                $product->productVariants()->create([
                    'color' => $variantData['color'],
                    'size_id' => $randomSizeId,
                    'quantity' => $variantData['quantity'],
                    'price_override' => $variantData['price_override'],
                ]);
            }
        }
    }
}
