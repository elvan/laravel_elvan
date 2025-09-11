<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [
            [
                'nama_pasien' => 'Ahmad Wijaya',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'no_telepon' => '081234567890',
                'hospital_id' => 1
            ],
            [
                'nama_pasien' => 'Siti Nurhaliza',
                'alamat' => 'Jl. Sudirman No. 456, Jakarta Selatan',
                'no_telepon' => '081987654321',
                'hospital_id' => 1
            ],
            [
                'nama_pasien' => 'Budi Santoso',
                'alamat' => 'Jl. Thamrin No. 789, Jakarta Pusat',
                'no_telepon' => '081122334455',
                'hospital_id' => 2
            ],
            [
                'nama_pasien' => 'Dewi Lestari',
                'alamat' => 'Jl. Kebon Jeruk No. 321, Jakarta Barat',
                'no_telepon' => '081567890123',
                'hospital_id' => 2
            ],
            [
                'nama_pasien' => 'Andi Setiawan',
                'alamat' => 'Jl. Cempaka Putih No. 654, Jakarta Pusat',
                'no_telepon' => '081890123456',
                'hospital_id' => 3
            ],
            [
                'nama_pasien' => 'Maya Sari',
                'alamat' => 'Jl. Kelapa Gading No. 987, Jakarta Utara',
                'no_telepon' => '081445566778',
                'hospital_id' => 3
            ],
            [
                'nama_pasien' => 'Rudi Hermawan',
                'alamat' => 'Jl. Pondok Indah No. 147, Jakarta Selatan',
                'no_telepon' => '081998877665',
                'hospital_id' => 4
            ],
            [
                'nama_pasien' => 'Linda Kusuma',
                'alamat' => 'Jl. Jatinegara No. 258, Jakarta Timur',
                'no_telepon' => '081776655443',
                'hospital_id' => 5
            ]
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }
    }
}
