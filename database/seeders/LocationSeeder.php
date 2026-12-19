<?php

namespace Database\Seeders;

use App\Modules\Location\Enums\LocationType;
use App\Modules\Location\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'yangon-region' => ['name' => 'Yangon Region', 'type' => LocationType::Region, 'cities' => [
                'yangon' => 'Yangon',
            ]],
            'mandalay-region' => ['name' => 'Mandalay Region', 'type' => LocationType::Region, 'cities' => [
                'mandalay' => 'Mandalay',
            ]],
            'naypyidaw-union-territory' => ['name' => 'Naypyidaw Union Territory', 'type' => LocationType::Region, 'cities' => [
                'naypyidaw' => 'Naypyidaw',
            ]],
            'bago-region' => ['name' => 'Bago Region', 'type' => LocationType::Region, 'cities' => [
                'bago' => 'Bago',
            ]],
            'ayeyarwady-region' => ['name' => 'Ayeyarwady Region', 'type' => LocationType::Region, 'cities' => [
                'pathein' => 'Pathein',
            ]],
            'mon-state' => ['name' => 'Mon State', 'type' => LocationType::Region, 'cities' => [
                'mawlamyine' => 'Mawlamyine',
            ]],
            'shan-state' => ['name' => 'Shan State', 'type' => LocationType::Region, 'cities' => [
                'taunggyi' => 'Taunggyi',
            ]],
        ];

        foreach ($locations as $regionSlug => $region) {
            $parent = Location::query()->updateOrCreate(
                ['slug' => $regionSlug],
                [
                    'parent_id' => null,
                    'name' => $region['name'],
                    'type' => $region['type'],
                ],
            );

            foreach ($region['cities'] as $citySlug => $cityName) {
                Location::query()->updateOrCreate(
                    ['slug' => $citySlug],
                    [
                        'parent_id' => $parent->id,
                        'name' => $cityName,
                        'type' => LocationType::City,
                    ],
                );
            }
        }
    }
}
