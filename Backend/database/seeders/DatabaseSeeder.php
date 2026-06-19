<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Url;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run(): void
{
    $users = User::factory()->count(10)->create();

    $urls = Url::factory()->count(5)->create([
        'user_id' => $users->random()->id,
    ]);

    $comments = Comment::factory()->count(20)->create([
        'user_id' => $users->random()->id,
        'url_id' => $urls->random()->id,
    ]);

    for ($i = 0; $i < 30; $i++) {
        Like::firstOrCreate([
            'user_id' => $users->random()->id,
            'comment_id' => $comments->random()->id,
        ]);
    }
}

}

