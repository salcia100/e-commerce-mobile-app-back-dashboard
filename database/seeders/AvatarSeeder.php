<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Avatar;
use Illuminate\Support\Facades\Storage;


class AvatarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // List of avatar images
       $avatars = [
        'avatar_1.jpg',
        'avatar_2.jpg',
        'avatar_3.jpg',
        'avatar_4.jpg',
        'avatar_5.jpg',
        'avatar_6.jpg',
        'avatar_7.jpg',
        'avatar_8.jpg',
        'avatar_9.jpg',
    ];

    // Loop through the avatars and store their URL in the database
    foreach ($avatars as $avatar) {
        $imagePath = 'avatars/' . $avatar;  // Generate the URL
        $imageUrl = Storage::url($imagePath);  // Generate the public URL for the image
        $image = "http://127.0.0.1:8000" . $imageUrl; // convertir path de storage local ->url
        Avatar::create([
            'image_path' => $image  // Store the URL in the 'image_path' column
        ]);
    }
    }
}
