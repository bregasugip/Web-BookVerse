<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $seller1 = User::where('email', 'seller1@bookverse.com')->first();
        $seller2 = User::where('email', 'seller2@bookverse.com')->first();
        
        $catFiksi = Category::where('name', 'Fiksi')->first();
        $catNonFiksi = Category::where('name', 'Non-Fiksi')->first();
        $catBisnis = Category::where('name', 'Bisnis & Ekonomi')->first();

        // Books for Seller 1
        Book::create([
            'seller_id' => $seller1->id,
            'category_id' => $catFiksi->id,
            'title' => 'Laskar Pelangi',
            'slug' => Str::slug('Laskar Pelangi'),
            'author' => 'Andrea Hirata',
            'price' => 75000,
            'stock' => 50,
            'is_bestseller' => true,
            'total_sold' => 1250,
            'description' => 'Buku novel fiksi populer tentang anak-anak Belitong.',
            'image' => 'https://via.placeholder.com/300x450?text=Laskar+Pelangi'
        ]);

        Book::create([
            'seller_id' => $seller1->id,
            'category_id' => $catBisnis->id,
            'title' => 'The Psychology of Money',
            'slug' => Str::slug('The Psychology of Money'),
            'author' => 'Morgan Housel',
            'price' => 120000,
            'stock' => 30,
            'is_bestseller' => true,
            'total_sold' => 840,
            'description' => 'Pelajaran abadi mengenai kekayaan, ketamakan, dan kebahagiaan.',
            'image' => 'https://via.placeholder.com/300x450?text=Psychology+of+Money'
        ]);

        // Books for Seller 2
        Book::create([
            'seller_id' => $seller2->id,
            'category_id' => $catNonFiksi->id,
            'title' => 'Sapiens: A Brief History of Humankind',
            'slug' => Str::slug('Sapiens'),
            'author' => 'Yuval Noah Harari',
            'price' => 150000,
            'stock' => 20,
            'is_bestseller' => false,
            'total_sold' => 450,
            'description' => 'Sejarah singkat umat manusia dari zaman batu hingga abad ke-21.',
            'image' => 'https://via.placeholder.com/300x450?text=Sapiens'
        ]);
    }
}
