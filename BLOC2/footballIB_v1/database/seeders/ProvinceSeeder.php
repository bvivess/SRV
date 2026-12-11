<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\Country;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $files = [
            'provincias_espana.json',
            'provincias_francia.json'
        ];
        try {
            foreach ($files as $file) {
                $jsonData = file_get_contents(env('APP_TEMP') . $file);
                $provinces = json_decode($jsonData, true);
                $countries = Country::all()->keyBy('name')->toArray(); // Crea un array asociatiu [ 'name' => Country ]

                foreach ($provinces as $province) {
                    Province::create([
                        'name' => $province['DESCRIPCION'],
                        'country_id' => $countries[$province['PAIS_ID']]->id,
                    ]);
                }
            }
        } catch (\Exception $e) {
            echo "Error al crear provincias: " . $e->getMessage();
        }
    }
}
