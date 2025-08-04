<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 3 user dummy
        $user1 = User::firstOrCreate(
            ['email' => 'john@example.com'],
            ['name' => 'John Doe', 'password' => bcrypt('password')]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'jane@example.com'],
            ['name' => 'Jane Smith', 'password' => bcrypt('password')]
        );

        $user3 = User::firstOrCreate(
            ['email' => 'mike@example.com'],
            ['name' => 'Mike Johnson', 'password' => bcrypt('password')]
        );

        // Buat 5 postingan
        $post1 = Post::create([
            'user_id' => $user1->id,
            'content' => 'Hari ini cuaca sangat cerah! Perfect untuk foto outdoor 📸',
            'is_banned' => false,
        ]);

        $post2 = Post::create([
            'user_id' => $user2->id,
            'content' => 'Baru saja selesai photoshoot wedding. Hasilnya amazing! 💍',
            'is_banned' => false,
        ]);

        $post3 = Post::create([
            'user_id' => $user3->id,
            'content' => 'Tips fotografi: Golden hour adalah waktu terbaik untuk portrait',
            'is_banned' => true, // Post yang di-ban
        ]);

        $post4 = Post::create([
            'user_id' => $user1->id,
            'content' => 'Equipment baru datang! Canon EOS R5 siap beraksi 📷',
            'is_banned' => false,
        ]);

        $post5 = Post::create([
            'user_id' => $user2->id,
            'content' => 'Behind the scenes dari sesi foto kemarin. So much fun!',
            'is_banned' => false,
        ]);

        // Buat komentar untuk post1
        Comment::create([
            'post_id' => $post1->id,
            'user_id' => $user2->id,
            'content' => 'Keren banget! Hasilnya pasti bagus',
        ]);

        Comment::create([
            'post_id' => $post1->id,
            'user_id' => $user3->id,
            'content' => 'Setuju, cuaca cerah emang perfect untuk outdoor',
        ]);

        // Buat komentar untuk post2
        Comment::create([
            'post_id' => $post2->id,
            'user_id' => $user1->id,
            'content' => 'Congratulations! Pasti couple nya senang',
        ]);

        Comment::create([
            'post_id' => $post2->id,
            'user_id' => $user3->id,
            'content' => 'Wedding photography emang challenging tapi rewarding',
        ]);

        Comment::create([
            'post_id' => $post2->id,
            'user_id' => $user1->id,
            'content' => 'Boleh lihat hasil fotonya dong!',
        ]);

        // Buat likes
        Like::create(['post_id' => $post1->id, 'user_id' => $user2->id]);
        Like::create(['post_id' => $post1->id, 'user_id' => $user3->id]);

        Like::create(['post_id' => $post2->id, 'user_id' => $user1->id]);
        Like::create(['post_id' => $post2->id, 'user_id' => $user3->id]);

        Like::create(['post_id' => $post4->id, 'user_id' => $user2->id]);
        Like::create(['post_id' => $post4->id, 'user_id' => $user3->id]);

        Like::create(['post_id' => $post5->id, 'user_id' => $user1->id]);
    }
}
