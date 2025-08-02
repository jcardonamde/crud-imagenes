<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear algunos items de ejemplo
        $items = [
            [
                'title' => 'Paisaje de Montaña',
                'image_filename' => 'sample_mountain.jpg',
            ],
            [
                'title' => 'Ciudad Moderna',
                'image_filename' => 'sample_city.jpg',
            ],
            [
                'title' => 'Playa Tropical',
                'image_filename' => 'sample_beach.jpg',
            ],
            [
                'title' => 'Bosque Mágico',
                'image_filename' => 'sample_forest.jpg',
            ],
            [
                'title' => 'Desierto Dorado',
                'image_filename' => 'sample_desert.jpg',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }

        $this->command->info('Items de ejemplo creados exitosamente!');
    }
} 