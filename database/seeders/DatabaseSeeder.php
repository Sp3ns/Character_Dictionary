<?php
// database/seeders/CharacterSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Character;

class CharacterSeeder extends Seeder
{
    public function run()
    {
        $characters = [
            [
                'name' => 'Balerina Capuchina Assasina',
                'power' => 'Dancing Special Move/ Kill split italian mobs',
                'universe' => 'italian mobs'
            ],
            [
                'name' => 'Bombardiro Gousini',
                'power' => 'Bombs away',
                'universe' => 'italian mobs'
            ],
            [
                'name' => 'Tralalero Tralala',
                'power' => 'Super Strenght',
                'universe' => 'italian mobs'
            ],
            [
                'name' => 'tung tung tung sahur',
                'power' => 'Eternal life',
                'universe' => 'italian mobs'
            ]
        ];

        foreach ($characters as $character) {
            Character::create($character);
        }
    }
}