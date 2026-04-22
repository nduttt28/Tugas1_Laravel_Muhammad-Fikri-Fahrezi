<?php

namespace App\Models;

class Genre {

    private $genres = [
        [
            'id' => 1,
            'name' => 'Petualangan',
            'description' => 'Cerita penuh perjalanan dan tantangan.'
        ],
        [
            'id' => 2,
            'name' => 'Drama',
            'description' => 'Cerita yang menggambarkan emosi dan konflik kehidupan.'
        ],
        [
            'id' => 3,
            'name' => 'Fantasi',
            'description' => 'Cerita dengan dunia imajinasi dan kekuatan magis.'
        ],
        [
            'id' => 4,
            'name' => 'Misteri',
            'description' => 'Cerita penuh teka-teki dan penyelidikan.'
        ],
        [
            'id' => 5,
            'name' => 'Sejarah',
            'description' => 'Cerita berdasarkan kejadian masa lalu.'
        ],
    ];

    public function getGenres() {
        return $this->genres;
    }
}