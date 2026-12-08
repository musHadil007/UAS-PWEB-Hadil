<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@blog.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'name' => 'John Doe',
            'email' => 'user@blog.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $tech = Category::create(['name' => 'Teknologi', 'slug' => 'teknologi']);
        $edu = Category::create(['name' => 'Pendidikan', 'slug' => 'pendidikan']);
        Category::create(['name' => 'Hiburan', 'slug' => 'hiburan']);

        Post::create([
            'user_id' => $admin->id,
            'category_id' => $tech->id,
            'title' => 'Mengenal Framework Laravel',
            'slug' => 'mengenal-framework-laravel',
            'body' => "Laravel adalah framework PHP yang elegan dan ekspresif untuk pengembangan web modern.\n\nDengan fitur-fitur seperti Eloquent ORM, Blade templating engine, routing yang bersih, dan sistem middleware yang kuat, Laravel memudahkan developer membangun aplikasi web yang terstruktur dan aman.",
        ]);

        Post::create([
            'user_id' => $user->id,
            'category_id' => $edu->id,
            'title' => 'Tips Belajar Pemrograman',
            'slug' => 'tips-belajar-pemrograman',
            'body' => "Belajar pemrograman membutuhkan konsistensi dan latihan langsung dengan membuat proyek nyata.\n\nMulailah dari konsep dasar seperti variabel, percabangan, perulangan, lalu pelajari struktur data serta framework yang relevan dengan tujuan karier kamu.",
        ]);
    }
}
