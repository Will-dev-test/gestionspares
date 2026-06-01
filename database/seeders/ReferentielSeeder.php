<?php

namespace Database\Seeders;

use App\Enums\StockCondition;
use App\Models\Category;
use App\Models\Location;
use App\Models\Site;
use App\Models\Source;
use App\Models\Spare;
use App\Models\Stock;
use Illuminate\Database\Seeder;

class ReferentielSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::create(['category_name' => 'Réseau']);
        $location = Location::create(['location_name' => 'A1']);
        Site::create(['site_name' => 'Chantier Nord']);
        Source::create(['source_name' => 'Fournisseur principal']);

        $router = Spare::create([
            'spare_name' => 'Routeur 4G',
            'reference' => 'RT-001',
            'category_id' => $category->id,
            'has_serial' => false,
            'unit' => 'piece',
            'min_quantity' => 10,
        ]);

        $switch = Spare::create([
            'spare_name' => 'Switch PoE',
            'reference' => 'SW-100',
            'category_id' => $category->id,
            'has_serial' => true,
            'unit' => 'piece',
            'min_quantity' => 5,
        ]);

        Stock::create([
            'spare_id' => $router->id,
            'location_id' => $location->id,
            'quantity_new' => 25,
            'quantity_repaired' => 0,
            'quantity_reused' => 0,
        ]);

        Stock::create([
            'spare_id' => $switch->id,
            'location_id' => $location->id,
            'serial_number' => 'SW-100-001',
            'condition' => StockCondition::New,
        ]);

        Stock::create([
            'spare_id' => $switch->id,
            'location_id' => $location->id,
            'serial_number' => 'SW-100-002',
            'condition' => StockCondition::New,
        ]);
    }
}
