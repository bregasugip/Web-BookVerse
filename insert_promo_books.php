<?php
use App\Models\Book;
use Illuminate\Support\Str;

$books = [
    ['title' => 'The Power of Now', 'author' => 'Eckhart Tolle', 'price' => 88000, 'desc' => 'Panduan menjalani hidup di masa kini dengan penuh kesadaran.'],
    ['title' => 'Zero to One', 'author' => 'Peter Thiel', 'price' => 94000, 'desc' => 'Catatan tentang startup dan cara membangun masa depan.'],
    ['title' => 'Humble the Poet', 'author' => 'Kanwer Singh', 'price' => 72000, 'desc' => 'Pandangan segar tentang hidup, cinta, dan kreativitas.'],
    ['title' => 'Dune', 'author' => 'Frank Herbert', 'price' => 135000, 'desc' => 'Epik fiksi ilmiah terbesar sepanjang masa.'],
];

foreach ($books as $b) {
    Book::firstOrCreate(['slug' => Str::slug($b['title'])], [
        'seller_id' => 2,
        'category_id' => 1,
        'title' => $b['title'],
        'author' => $b['author'],
        'price' => $b['price'],
        'description' => $b['desc'],
        'stock' => 100,
        'weight' => 500,
        'is_active' => 1,
        'is_bestseller' => 1
    ]);
}
echo "Books inserted\n";
