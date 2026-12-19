<?php

namespace Database\Seeders;

use App\Enums\BoardDivisionKind;
use App\Enums\BoardPosition;
use App\Models\BoardPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Susunan Pengurus Wilayah ARSADA Provinsi Bali periode 2026–2030
 * sesuai SK PP ARSADA No. 47/ARSADA/Peng.Org/XI/2026 tanggal 17 November 2026.
 * Jangan ubah tanpa SK/sumber resmi.
 */
class BoardSeeder extends Seeder
{
    public const ADVISORY = [
        'Gubernur Bali',
        'Kepala Dinas Kesehatan Provinsi Bali',
        'Ketua PERSI Wilayah Bali',
        'dr. I. Nyoman Gunarta, MPH',
    ];

    public const EXECUTIVE = [
        [BoardPosition::Ketua, 'dr. I Gusti Ngurah Putra Dharma Jaya, M.Kes'],
        [BoardPosition::WakilKetua, 'dr. I Ketut Widiyasa, MPH., S.H., M.H.'],
        [BoardPosition::Sekretaris, 'dr. I Wayan Doddy Setiawan'],
        [BoardPosition::Bendahara, 'dr. Ketut Suteja Wibawa, Sp.DVE, M.Kes, FINSDV, FAADV.'],
    ];

    /** Bidang => [koordinator, [anggota...]] */
    public const DIVISIONS = [
        'Organisasi' => [
            'dr. Kadek Iwan Darmawan, M.P.H.',
            ['dr. I Wayan Sudira', 'dr. I Gusti Ngurah Bagus Juniada, MM.', 'Ns. Putu Widiastuti, S.Kep., MPH.', 'I Wayan Periawan, S.Kep.'],
        ],
        'Hukum, Etik, Advokasi dan Mediasi' => [
            'dr. Anak Agung Made Widiasa, Sp.A., MARS., M.H.Kes',
            ['dr. I. Wayan Darta, M.H.Kes', 'dr. I Dewa Gede Oka Darsana, Sp.An.', 'Dr. I Dewa Agung Gede Manu, S.H., M.H.', 'Gede Krisna Udiana, S.KM., M.H.Kes.'],
        ],
        'Mutu, Akreditasi dan Tata Kelola Klinis' => [
            'dr. Ni Made Suryanadi, Sp.M(K)',
            ['Ns. I Wayan Arsiawan Adi, S.Pd, SE, S.Kep, MPH, FISQua', 'Ns. Ni Putu Sri Wahyuni, S.Kep., MARS', 'Hari Sujadi, S.Kep., Ns., M.Nurs', 'dr. Ni Putu Sagita Dewi, Ph.D.', 'dr. I Nengah Winata, Sp.B-KBD'],
        ],
        'Jaminan Kesehatan, Pembiayaan dan PPK-BLUD' => [
            'dr. Ni Nyoman Tri Darmayanti, MARS.',
            ['dr. I Gusti Ngurah Gede Putra, S.Ked., M.Si.', 'dr. I Made Pujawan, M.Kes.', 'dr. Ida Ayu Megawati, M.Kes', 'dr. I Wayan Edi Wirawan', 'I Ketut Indrawan, SE., M.Kes', 'dr. Gede Suputra, M.Biomed., Sp.N, FISQua, Dip.Of Pain, FMIN'],
        ],
        'Pendidikan, Pelatihan dan Pengembangan SDM' => [
            'dr. Ni Luh Ketut Ayu Ratnawati, M.Kes.',
            ['dr. Tjokorda Dalem Pemayun, Sp.D.V.E, FINSDV, FAADV', 'Ns. I Kade Iman Darmawan, S.Kep., M.Kep', 'Ns. Ni Luh Maya Maheri, S.Kep., M.Kes.'],
        ],
        'Hubungan Antar Lembaga, Jejaring dan Komunikasi' => [
            'dr. Ni Wayan Murdani, M.A.P.',
            ['dr. Ketut Parining', 'dr. I Ketut Sukerta', 'dr. I Made Karnabinawa Nesa'],
        ],
        'Transformasi Digital, Data dan Inovasi' => [
            'dr. I Nyoman Bayu Widhiartha, M.M.',
            ['dr. I Putu Angga Wirayogi', 'dr. Luh Gede Devita Yudiari, M.Kes.', 'I Gusti Putu Urip Yogantara, S.Kom., M.Kom'],
        ],
        'Pengabdian Masyarakat dan Kemitraan Sosial' => [
            'dr. I Gusti Agung Putu Arisantha, M.P.H.',
            ['dr. I Ketut Rai Sutapa, S.Ked.', 'dr. Kadek Ari Arthati Semarini', 'dr. Putu Ayu Widiastuti, MPH'],
        ],
        'Kesekretariatan' => [
            'drg. Gusti Ayu Cahya Pramana Putri, M.M.',
            ['drg. Kadek Silvia Pradnya Paramitha', 'Ns. Sukma Wisnu Yoga, S.Kep., M.Kep', 'Tika Krismayani, S.KM.'],
        ],
    ];

    public const EXTRAORDINARY = [
        'dr. I Gede Wiryana Patra Jaya, M.Kes',
        'dr. Agus Bintang Suryadhi',
        'dr. Ni Made Yuniti, M.M.',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $period = BoardPeriod::updateOrCreate(
                ['name' => '2026–2030'],
                [
                    'decree_number' => '47/ARSADA/Peng.Org/XI/2026',
                    'decree_date' => '2026-11-17',
                ],
            );
            $period->makeCurrent();

            // Rebuild the structure so re-running the seeder stays in sync with the SK.
            $period->divisions()->each(fn ($division) => $division->delete());

            $sort = 0;

            $advisory = $period->divisions()->create(['name' => 'Dewan Pembina', 'kind' => BoardDivisionKind::Advisory, 'sort_order' => $sort++]);
            foreach (self::ADVISORY as $i => $name) {
                $advisory->members()->create(['name' => $name, 'position' => BoardPosition::Pembina, 'sort_order' => $i]);
            }

            $executive = $period->divisions()->create(['name' => 'Pengurus Harian', 'kind' => BoardDivisionKind::Executive, 'sort_order' => $sort++]);
            foreach (self::EXECUTIVE as $i => [$position, $name]) {
                $executive->members()->create(['name' => $name, 'position' => $position, 'sort_order' => $i]);
            }

            foreach (self::DIVISIONS as $divisionName => [$coordinator, $members]) {
                $division = $period->divisions()->create(['name' => $divisionName, 'kind' => BoardDivisionKind::Division, 'sort_order' => $sort++]);
                $division->members()->create(['name' => $coordinator, 'position' => BoardPosition::Koordinator, 'sort_order' => 0]);

                foreach ($members as $i => $name) {
                    $division->members()->create(['name' => $name, 'position' => BoardPosition::Anggota, 'sort_order' => $i + 1]);
                }
            }

            $extraordinary = $period->divisions()->create(['name' => 'Anggota Luar Biasa', 'kind' => BoardDivisionKind::Extraordinary, 'sort_order' => $sort++]);
            foreach (self::EXTRAORDINARY as $i => $name) {
                $extraordinary->members()->create(['name' => $name, 'position' => BoardPosition::AnggotaLuarBiasa, 'sort_order' => $i]);
            }
        });
    }
}
