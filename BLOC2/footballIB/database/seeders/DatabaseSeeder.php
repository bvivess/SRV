<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\CountrySeeder;
use Database\Seeders\ProvinceSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\RefereeSeeder;
use Database\Seeders\PlayerSeeder;
use Database\Seeders\EventSeeder;
use App\Models\User;
use App\Models\Comment;
use App\Models\Image;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Activar la protecció d'assignació massiva $fillable[] i $guarded[]
        Model::reguard(); 

        // Seeders / JSON
        $this->command->info('Executant Seeders ...');
        $this->call([ RoleSeeder::class,
                      UserSeeder::class,
                      CountrySeeder::class,
                      ProvinceSeeder::class,
                      LocationSeeder::class,
                      RefereeSeeder::class,
                      PlayerSeeder::class,
                      EventSeeder::class, ]);

        // factories
        $this->command->info('Executant Factories ...');
        User::factory(100)->create();
        Comment::factory(100)->create();
        Image::factory(100)->create();

    }
}
