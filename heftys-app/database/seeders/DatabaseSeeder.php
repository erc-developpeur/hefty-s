<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Hefty\'s',
            'email' => 'admin@heftys.test',
            'password' => 'password',
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name' => 'Client Test',
            'email' => 'client@heftys.test',
            'password' => 'password',
            'loyalty_points' => 42,
        ]);

        // [nom, description, prix en centimes, image, mis en avant, nouveau]
        $menu = [
            'Burgers' => [
                ['The Hefty Classic', 'Steak de bœuf 150 g, cheddar fondu, tomate, salade croquante, sauce maison.', 990, 'menu/classic.png', true, false],
                ['Triple Trouble', 'Trois steaks smashés, triple cheddar, pickles, oignons rouges, sauce Hefty\'s.', 1490, 'menu/triple-cheese.png', true, true],
                ['Double Cheese', 'Deux steaks, double cheddar, oignons grillés, ketchup et moutarde.', 1190, 'menu/double-cheese.svg', true, false],
                ['Smoky Bacon', 'Steak de bœuf, bacon croustillant, cheddar fumé, sauce barbecue.', 1290, 'menu/smoky-bacon.svg', false, false],
                ['Veggie Heat', 'Galette végétale, avocat, jalapeños, cheddar, sauce chipotle.', 1150, 'menu/veggie-heat.svg', false, true],
            ],
            'Poulet' => [
                ['Crispy Chicken', 'Filet de poulet pané, salade, mayo citronnée.', 1050, 'menu/crispy-chicken.svg', false, false],
                ['Spicy Chicken', 'Poulet pané épicé, pickles, sauce sriracha-mayo.', 1090, 'menu/spicy-chicken.svg', false, true],
                ['Tenders x6', 'Six tenders croustillants et leur sauce au choix.', 790, 'menu/tenders.svg', false, false],
            ],
            'Accompagnements' => [
                ['Frites maison', 'Pommes de terre fraîches, double cuisson.', 350, 'menu/frites.svg', false, false],
                ['Cheesy Fries', 'Frites maison nappées de sauce cheddar et oignons frits.', 490, 'menu/cheesy-fries.svg', false, false],
                ['Onion Rings x8', 'Rondelles d\'oignon panées.', 450, 'menu/onion-rings.svg', false, false],
            ],
            'Desserts' => [
                ['Milkshake Vanille', 'Glace vanille, lait entier, chantilly.', 490, 'menu/milkshake.svg', false, false],
                ['Cookie Géant', 'Cookie aux trois chocolats, servi tiède.', 350, 'menu/cookie.svg', false, true],
                ['Sundae Caramel', 'Glace vanille, caramel beurre salé, éclats de cacahuète.', 390, 'menu/sundae.svg', false, false],
            ],
            'Boissons' => [
                ['Cola 33 cl', null, 250, 'menu/cola.svg', false, false],
                ['Thé glacé pêche 33 cl', null, 250, 'menu/the-peche.svg', false, false],
                ['Eau minérale 50 cl', null, 200, 'menu/eau.svg', false, false],
            ],
        ];

        $position = 0;

        foreach ($menu as $categoryName => $products) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'position' => $position++,
            ]);

            foreach ($products as [$name, $description, $price, $image, $featured, $new]) {
                $category->products()->create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $description,
                    'price' => $price,
                    'image' => $image,
                    'is_featured' => $featured,
                    'is_new' => $new,
                ]);
            }
        }
    }
}
