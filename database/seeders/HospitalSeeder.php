<?php

namespace Database\Seeders;

use App\Enums\HospitalType;
use App\Models\Hospital;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 21 RS anggota biasa, urut sesuai SK PP ARSADA No. 47/ARSADA/Peng.Org/XI/2026.
 * website_url & director_name sengaja null sampai diisi admin (jangan menebak).
 */
class HospitalSeeder extends Seeder
{
    public const HOSPITALS = [
        ['RSUD Bali Mandara', 'Provinsi Bali'],
        ['RSU Dharma Yadnya', 'Provinsi Bali'],
        ['RSUD Wangaya', 'Kota Denpasar'],
        ['RSUD Mangusada', 'Kab. Badung'],
        ['RSUD Giri Asih', 'Kab. Badung'],
        ['RSUD Suwiti', 'Kab. Badung'],
        ['RSUD Bangli', 'Kab. Bangli'],
        ['RSUD Kabupaten Buleleng', 'Kab. Buleleng'],
        ['RSUD Giri Emas', 'Kab. Buleleng'],
        ['RSUD Tangguwisia', 'Kab. Buleleng'],
        ['RSUD Sanjiwani', 'Kab. Gianyar'],
        ['RSUD Payangan', 'Kab. Gianyar'],
        ['RSU Negara', 'Kab. Jembrana'],
        ['RSUD Karangasem', 'Kab. Karangasem'],
        ['RS Pratama Kubu', 'Kab. Karangasem'],
        ['RSUD Klungkung', 'Kab. Klungkung'],
        ['RSUD Gema Santi Nusa Penida', 'Kab. Klungkung'],
        ['RSUD Tabanan', 'Kab. Tabanan'],
        ['RSUD Singasana', 'Kab. Tabanan'],
        ['RS Mata Bali Mandara', 'Provinsi Bali'],
        ['RSJ Manah Shanti Mahottama', 'Provinsi Bali'],
    ];

    public function run(): void
    {
        $regions = Region::pluck('id', 'name');

        foreach (self::HOSPITALS as $index => [$name, $region]) {
            Hospital::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'region_id' => $regions[$region],
                    'name' => $name,
                    'type' => self::typeFromName($name),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }

    public static function typeFromName(string $name): HospitalType
    {
        return match (true) {
            str_starts_with($name, 'RSUD ') => HospitalType::Rsud,
            str_starts_with($name, 'RSU ') => HospitalType::Rsu,
            str_starts_with($name, 'RSJ ') => HospitalType::Rsj,
            str_starts_with($name, 'RS Mata ') => HospitalType::RsMata,
            default => HospitalType::RsPratama,
        };
    }
}
