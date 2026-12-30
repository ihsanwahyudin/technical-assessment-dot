<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** @var array<string, array{prefix: string, products: array<string, array{string, int}>}> */
    private const CATALOGUE = [
        'Electronics' => ['prefix' => 'ELC', 'products' => [
            'Wireless Mouse' => ['2.4 GHz mouse with three DPI levels.', 145000],
            'Mechanical Keyboard' => ['87-key layout with brown switches.', 525000],
            '24-Inch Monitor' => ['Full HD IPS panel with an HDMI port.', 1650000],
            'Full HD Webcam' => ['1080p camera with a built-in microphone.', 385000],
            'Bluetooth Speaker' => ['Portable speaker with a 10-hour battery.', 299000],
            '10,000 mAh Power Bank' => ['Supports 20 W fast charging.', 225000],
        ]],
        'Stationery' => ['prefix' => 'STN', 'products' => [
            'Black Gel Pen' => ['0.5 mm tip, 12 per box.', 36000],
            'A5 Notebook' => ['80 gsm paper, 100 lined sheets.', 18000],
            'Whiteboard Marker' => ['Refillable, with easy-to-erase ink.', 12000],
            'A4 Copy Paper' => ['One ream of 500 sheets, 80 gsm.', 58000],
            'Plastic Folder' => ['Folio size with a snap closure.', 9000],
        ]],
        'Kitchenware' => ['prefix' => 'KIT', 'products' => [
            'Non-Stick Frying Pan' => ['26 cm wide, works on induction stoves.', 189000],
            'Chef\'s Knife' => ['20 cm stainless steel blade.', 135000],
            'Wooden Cutting Board' => ['Solid teak, 30 x 20 cm.', 95000],
            'Electric Kettle' => ['1.7-litre capacity with automatic shut-off.', 249000],
            'Ceramic Bowl Set' => ['Six microwave-safe bowls.', 165000],
        ]],
        'Sports' => ['prefix' => 'SPT', 'products' => [
            'Yoga Mat' => ['8 mm thick with a non-slip surface.', 159000],
            '5 kg Dumbbells' => ['A pair of neoprene-coated dumbbells.', 275000],
            'Futsal Ball' => ['Size 4 with a low bounce.', 210000],
            'Badminton Racket' => ['Carbon frame, 85 grams.', 445000],
            '1-Litre Water Bottle' => ['BPA-free with volume markings.', 69000],
        ]],
        'Furniture' => ['prefix' => 'FUR', 'products' => [
            'Ergonomic Office Chair' => ['Mesh backrest with lumbar support.', 1350000],
            'Folding Table' => ['120 x 60 cm top with a steel frame.', 325000],
            'Five-Tier Bookshelf' => ['Particle board with a wood-grain finish.', 480000],
            'LED Desk Lamp' => ['Three colour temperatures and a flexible arm.', 129000],
        ]],
    ];

    /**
     * Products that belong to more than one category.
     *
     * @var array<string, list<string>>
     */
    private const EXTRA_CATEGORIES = [
        'Wireless Mouse' => ['Office Supplies'],
        'Mechanical Keyboard' => ['Office Supplies'],
        '24-Inch Monitor' => ['Office Supplies'],
        'A4 Copy Paper' => ['Office Supplies'],
        'Electric Kettle' => ['Electronics'],
        '1-Litre Water Bottle' => ['Kitchenware'],
        'Ergonomic Office Chair' => ['Office Supplies'],
        'LED Desk Lamp' => ['Electronics', 'Office Supplies'],
    ];

    /** Safe to run repeatedly: existing rows are matched by their natural key. */
    public function run(): void
    {
        $admin = $this->user('Demo Admin', 'admin@example.com');
        $staff = $this->user('Warehouse Staff', 'staff@example.com');
        $creators = [$admin, $staff];

        foreach (self::CATALOGUE as $categoryName => ['prefix' => $prefix, 'products' => $products]) {
            $number = 0;

            foreach ($products as $name => [$description, $price]) {
                $sku = sprintf('%s-%03d', $prefix, ++$number);

                if (Product::query()->where('sku', $sku)->exists()) {
                    continue;
                }

                $categories = collect([$categoryName, ...self::EXTRA_CATEGORIES[$name] ?? []])
                    ->map(fn (string $name) => Category::query()->firstOrCreate(['name' => $name]));

                // Stock, status and specification come from Faker through the factories.
                Product::factory()
                    ->for($creators[$number % 2], 'creator')
                    ->hasAttached($categories)
                    ->create(compact('sku', 'name', 'description', 'price'));
            }
        }
    }

    private function user(string $name, string $email): User
    {
        return User::query()->firstOrCreate(['email' => $email], ['name' => $name, 'password' => 'password']);
    }
}
