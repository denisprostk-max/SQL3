<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Manufacturer;
use App\Models\Person;
use App\Models\Room;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $manufacturers = Manufacturer::pluck('id')->toArray();
        $persons = Person::pluck('id')->toArray();
        $rooms = Room::pluck('id')->toArray();


        for ($i = 1; $i <= 12000; $i++) {

            $type = collect(['equipment', 'software', 'office_device'])->random();

            $asset = Asset::create([
                'type' => $type,
                'name' => $this->generateName($type, $i),
                'material_responsible_person_id' => fake()->randomElement($persons),
                'inventory_number' => 'INV-1111' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'purchase_price' => rand(10000, 500000),
                'purchase_date' => fake()->date(),
                'notes' => fake()->sentence(),
            ]);


            if ($type === 'equipment') {
                $asset->equipmentDetails()->create([
                    'model' => fake()->word() . '-' . rand(100, 999),
                    'specification' => 'CPU i' . rand(3, 9) . ', RAM ' . rand(4, 32) . 'GB',
                    'purpose' => fake()->word(),
                    'serial_number' => 'SN' . rand(100000, 999999),
                    'nr_info' => fake()->word(),
                ]);
            }

            if ($type === 'software') {
                $asset->softwareDetails()->create([
                    'version' => rand(1, 10) . '.0',
                    'software_specification' => fake()->sentence(),
                    'operating_system' => collect(['Windows', 'Linux', 'MacOS'])->random(),
                    'purpose' => fake()->word(),
                    'developer_country' => fake()->country(),
                    'nr_info' => fake()->word(),
                    'license_expiry_date' => fake()->date(),
                ]);
            }

            if ($type === 'office_device') {
                $asset->officeDeviceDetails()->create([
                    'model' => 'Model-' . rand(100, 999),
                    'specification' => fake()->sentence(),
                    'purpose' => fake()->word(),
                    'serial_number' => 'SN' . rand(100000, 999999),
                    'nr_info' => fake()->word(),
                ]);
            }
        }
    }

    private function generateName($type, $i): string
    {
        return match ($type) {
            'equipment' => 'ПК №' . $i,
            'software' => 'ПО №' . $i,
            'office_device' => 'Оргтехника №' . $i,
        };
    }
}
