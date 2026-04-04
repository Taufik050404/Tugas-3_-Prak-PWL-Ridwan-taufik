<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //panggil seeder bookshelfs
        //panggil seeder users
        //panggil seeder categories
        //panggil seeder buku
        //panggil seeder return

        $this->call([
            BookshelfsSeeder::class,
            // UsersSeeder::class,
        ]);
    }
}
