<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;

class ExtraPostDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil post pertama untuk ditambahkan lebih banyak interaksi
        $post = Post::first();
        
        if (!$post) {
            $this->command->info('Tidak ada post yang ditemukan. Jalankan PostSeeder terlebih dahulu.');
            return;
        }

        // Buat beberapa user tambahan
        $extraUsers = [];
        for ($i = 1; $i <= 3; $i++) {
            $extraUsers[] = User::firstOrCreate(
                ['email' => "photographer$i@example.com"],
                [
                    'name' => "Photographer $i",
                    'password' => bcrypt('password')
                ]
            );
        }

        // Tambahkan lebih banyak komentar ke post pertama
        $moreComments = [
            'Wah, foto outdoor emang paling asik kalau cuaca cerah gini!',
            'Tips dong untuk setting kamera saat outdoor',
            'Lokasi dimana nih? Bagus banget viewnya',
            'Golden hour photography is the best! 🌅',
            'Pengen ikut hunting foto outdoor juga',
            'Equipment apa yang dipake untuk foto ini?',
            'Hasil fotonya pasti keren banget!',
            'Cuaca cerah emang bikin mood foto jadi bagus',
            'Next time ajak-ajak dong kalau ada hunting foto',
            'Inspiratif banget! Keep up the good work!'
        ];

        foreach ($moreComments as $commentText) {
            Comment::create([
                'post_id' => $post->id,
                'user_id' => $extraUsers[array_rand($extraUsers)]->id,
                'content' => $commentText,
                'created_at' => now()->subMinutes(rand(1, 60)),
            ]);
        }

        // Tambahkan lebih banyak likes
        foreach ($extraUsers as $user) {
            // Cek apakah user sudah like post ini
            if (!Like::where('post_id', $post->id)->where('user_id', $user->id)->exists()) {
                Like::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'created_at' => now()->subMinutes(rand(1, 120)),
                ]);
            }
        }

        $this->command->info('Extra data berhasil ditambahkan ke post pertama!');
    }
}
