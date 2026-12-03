<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndUsersSeeder::class,
            CatalogSeeder::class,
            BooksSeeder::class,
            CommerceAndOrdersSeeder::class,
            PublishingAndCmsSeeder::class,
            RealNewReleasesSeeder::class,
        ]);
    }
}
