<?php

namespace Database\Seeders;

use App\Models\Kelurahan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelurahanSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Run the database seeds. */
    public function run(): void
    {
        $kelurahans = [
            ['nama' => 'Kelurahan Sapa', 'kode' => 'KL-SAP', 'is_active' => true],
            ['nama' => 'Kelurahan Tengah', 'kode' => 'KL-TNG', 'is_active' => true],
            ['nama' => 'Kelurahan Sejahtera', 'kode' => 'KL-SJH', 'is_active' => true],
            ['nama' => 'Kelurahan Damai', 'kode' => 'KL-DMI', 'is_active' => false],
        ];

        foreach ($kelurahans as $kelurahan) {
            Kelurahan::firstOrCreate(
                ['kode' => $kelurahan['kode']],
                $kelurahan
            );
        }
    }
}
