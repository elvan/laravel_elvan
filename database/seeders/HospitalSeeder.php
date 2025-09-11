<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hospitals = [
            [
                'nama_rumah_sakit' => 'RS Siloam Hospitals',
                'alamat' => 'Jl. Gatot Subroto No. 42, Jakarta Selatan',
                'email' => 'info@siloam.co.id',
                'telepon' => '021-7505500'
            ],
            [
                'nama_rumah_sakit' => 'RS Mayapada Hospital',
                'alamat' => 'Jl. Lebak Bulus I No. 29, Jakarta Selatan',
                'email' => 'info@mayapadahospital.com',
                'telepon' => '021-29217777'
            ],
            [
                'nama_rumah_sakit' => 'RSUD Fatmawati',
                'alamat' => 'Jl. RS Fatmawati Raya No. 4, Jakarta Selatan',
                'email' => 'rsupfatmawati@kemkes.go.id',
                'telepon' => '021-7501524'
            ],
            [
                'nama_rumah_sakit' => 'RS Pondok Indah',
                'alamat' => 'Jl. Metro Duta Kav. UE, Jakarta Selatan',
                'email' => 'info@rspondokindah.co.id',
                'telepon' => '021-7657525'
            ],
            [
                'nama_rumah_sakit' => 'RS Premier Jatinegara',
                'alamat' => 'Jl. Raya Jatinegara Timur No. 85-87, Jakarta Timur',
                'email' => 'info@premierhospitals.com',
                'telepon' => '021-29406000'
            ]
        ];

        foreach ($hospitals as $hospital) {
            Hospital::create($hospital);
        }
    }
}
