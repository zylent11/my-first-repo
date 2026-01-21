<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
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
        // User::factory(10)->create();

//        User::factory()->create([
//            'first_name' => 'Test',
//            'last_name' => 'User',
//            'email' => 'test@example.com',
//        ]);
        Category::factory()
            ->count(10)
            ->sequence(
                ['name' => 'All',               'slug' => null],
                ['name' => 'For Men',           'slug' => 'for-men'],
                ['name' => 'For Women',         'slug' => 'for-women'],
                ['name' => 'For The Family',    'slug' => 'for-the-family'],
                ['name' => 'Devotionals',       'slug' => 'devotionals'],
                ['name' => 'Theology',          'slug' => 'theology'],
                ['name' => 'Christian Living',  'slug' => 'christian-living'],
                ['name' => 'Christian History', 'slug' => 'christian-history'],
                ['name' => 'Bibles',            'slug' => 'bibles'],
                ['name' => 'Studies',           'slug' => 'studies'],
    )
    ->create();

        Author::factory(10)->create();

        Book::factory(20)->create()->each(function ($book) {
            $book->update([
                'category_id' => Category::inRandomOrder()->first()->id,
                'author_id'   => Author::inRandomOrder()->first()->id,
            ]);
        });


        User::factory(1)->admin()->create();
        User::factory(5)->user()->create();

    }
}
