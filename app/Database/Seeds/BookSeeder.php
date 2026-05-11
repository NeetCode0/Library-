<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'titlle' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'year' => 2005,
            ],
            [
                'titlle' => 'Bumi',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia',
                'year' => 2014,
            ],
        ];

        $this->db->table('books')->insertBatch($data);
    }
}

?>