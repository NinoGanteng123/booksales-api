<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    private $authors = [
        [
            'id' => 1,
            'name' => 'Tere Liye',
            'bio' => 'Penulis novel populer asal Indonesia.'
        ],
        [
            'id' => 2,
            'name' => 'Andrea Hirata',
            'bio' => 'Penulis novel Laskar Pelangi.'
        ],
        [
            'id' => 3,
            'name' => 'J.K. Rowling',
            'bio' => 'Penulis seri fantasi Harry Potter.'
        ],
        [
            'id' => 4,
            'name' => 'Agatha Christie',
            'bio' => 'Penulis novel misteri dan detektif terkenal.'
        ],
        [
            'id' => 5,
            'name' => 'Pramoedya Ananta Toer',
            'bio' => 'Sastrawan legendaris Indonesia penulis Bumi Manusia.'
        ]
    ];

    public function getAuthors()
    {
        return $this->authors;
    }
}