<?php

namespace App\Models;

class Author {

    private $authors = [
        [
            'id' => 1,
            'name' => 'Dewi Lestari',
            'photo' => 'dee.jpg',
            'bio' => 'Penulis novel Supernova yang terkenal dengan gaya filosofis.'
        ],
        [
            'id' => 2,
            'name' => 'Ahmad Fuadi',
            'photo' => 'fuadi.jpg',
            'bio' => 'Penulis Negeri 5 Menara yang inspiratif.'
        ],
        [
            'id' => 3,
            'name' => 'Boy Candra',
            'photo' => 'boy.jpg',
            'bio' => 'Penulis novel tentang cinta dan kehidupan anak muda.'
        ],
        [
            'id' => 4,
            'name' => 'Ika Natassa',
            'photo' => 'ika.jpg',
            'bio' => 'Penulis novel romance dengan latar dunia kerja modern.'
        ],
        [
            'id' => 5,
            'name' => 'Tere Liye',
            'photo' => 'tere.jpg',
            'bio' => 'Penulis produktif dengan berbagai genre cerita.'
        ],
    ];

    public function getAuthors() {
        return $this->authors;
    }
}