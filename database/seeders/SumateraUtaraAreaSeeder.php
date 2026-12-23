<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CoverageArea;
use App\Services\CacheService;
use Illuminate\Database\Seeder;

class SumateraUtaraAreaSeeder extends Seeder
{
    /**
     * Enrich Provinsi Sumatera Utara and its 8 anchor cities/regencies (Kota Medan + Mebidangro
     * + Pematangsiantar + Tebing Tinggi) with unique hyperlocal plumbing profiles & dispatch routes.
     * Strictly idempotent and non-destructive (preserves existing manual CMS edits).
     */
    public function run(): void
    {
        foreach (self::provinceDefinitions() as $item) {
            $area = CoverageArea::where('slug', $item['slug'])
                ->orWhere(function ($query) use ($item) {
                    $query->where('city', $item['province_name'])
                        ->where('district', '[PROVINSI]');
                })
                ->first();

            if ($area) {
                $dirty = false;
                if (blank($area->local_problem_profile)) {
                    $area->local_problem_profile = $item['local_problem_profile'];
                    $dirty = true;
                }
                if (blank($area->dispatch_route_note)) {
                    $area->dispatch_route_note = $item['dispatch_route_note'];
                    $dirty = true;
                }
                if ($dirty) {
                    $area->save();
                }

                continue;
            }

            CoverageArea::create([
                'type' => 'province',
                'province_name' => $item['province_name'],
                'city' => $item['province_name'],
                'district' => '[PROVINSI]',
                'slug' => $item['slug'],
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }

        foreach (self::anchorCityDefinitions() as $item) {
            $area = CoverageArea::where('slug', $item['slug'])
                ->orWhere(function ($query) use ($item) {
                    $query->where('city', $item['city'])
                        ->where(function ($sub) {
                            $sub->where('type', 'city')
                                ->orWhere('district', '[KOTA]')
                                ->orWhereNull('district')
                                ->orWhere('district', '');
                        });
                })
                ->first();

            if ($area) {
                $dirty = false;
                if (blank($area->local_problem_profile)) {
                    $area->local_problem_profile = $item['local_problem_profile'];
                    $dirty = true;
                }
                if (blank($area->dispatch_route_note)) {
                    $area->dispatch_route_note = $item['dispatch_route_note'];
                    $dirty = true;
                }
                if (! $area->is_priority) {
                    $area->is_priority = true;
                    $dirty = true;
                }
                if ($dirty) {
                    $area->save();
                }

                continue;
            }

            CoverageArea::create([
                'type' => 'city',
                'province_name' => $item['province_name'],
                'city' => $item['city'],
                'district' => '[KOTA]',
                'slug' => $item['slug'],
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }

        CacheService::clearPublicCache();
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function provinceDefinitions(): array
    {
        return [
            [
                'province_name' => 'Sumatera Utara',
                'slug' => 'sumatera-utara',
                'local_problem_profile' => 'Cakupan Sumatera Utara membentang dari koridor metropolitan dan ruko kuliner Mebidangro (Kota Medan, Deli Serdang, Binjai, Karo), kawasan pesisir rob Belawan-Marelan, kota perdagangan Pematangsiantar dan Tebing Tinggi, kawasan wisata Danau Toba, hingga Tapanuli dan Kepulauan Nias. Kendala dominan meliputi lemak masakan bersantan di grease trap dan wastafel ruko, sedimentasi lumpur saat curah hujan tinggi, serta jalur pipa rumah deret panjang.',
                'dispatch_route_note' => 'Koordinasi armada Sumatera Utara berpusat di Kota Medan melalui koridor Tol Belmera, Tol Medan-Binjai, Tol Medan-Kualanamu-Tebing Tinggi, Tol Kutepat, dan Ring Road Gagak Hitam, siap meluncur secepatnya.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function anchorCityDefinitions(): array
    {
        return [
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kota Medan',
                'slug' => 'medan',
                'local_problem_profile' => 'Kota Medan memiliki kepadatan tinggi rumah toko (ruko) kuliner di Kesawan, Petisah, Medan Baru, dan Medan Kota, klaster residensial di Medan Johor, Sunggal, Helvetia, dan Selayang, serta kawasan pesisir rawan rob di Belawan, Labuhan, dan Marelan. Penumpukan lemak minyak masakan bersantan di wastafel dan grease trap, sedimen lumpur bak kontrol, serta sumbatan kloset menjadi masalah paling sering.',
                'dispatch_route_note' => 'Armada siaga Kota Medan tersebar di koridor Ring Road, Jalan Sisingamangaraja, Jalan Gatot Subroto, dan akses Tol Belmera untuk menjangkau seluruh 21 kecamatan Kota Medan secepatnya.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kabupaten Deli Serdang',
                'slug' => 'kabupaten-deli-serdang',
                'local_problem_profile' => 'Kawasan penyangga padat Kota Medan di Percut Sei Tuan, Sunggal, Tanjung Morawa, Lubuk Pakam, Deli Tua, dan Patumbak didominasi perumahan baru, pergudangan logistik, dan kawasan industri KIM/Tanjung Morawa dengan kendala jalur pipa dapur panjang di bawah carport serta endapan pasir bak kontrol.',
                'dispatch_route_note' => 'Teknisi bergerak cepat via Tol Medan-Kualanamu-Tebing Tinggi, jalur arteri Tanjung Morawa, dan koridor Tembung-Percut menuju seluruh kecamatan utama Deli Serdang.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kota Binjai',
                'slug' => 'binjai',
                'local_problem_profile' => 'Hunian keluarga, ruko niaga Jalan Soekarno-Hatta, serta sentra kuliner di Binjai Kota, Binjai Timur, dan Binjai Utara kerap mengalami penyumbatan wastafel lemak dapur, floor drain kamar mandi, dan talang air saat hujan lebat.',
                'dispatch_route_note' => 'Tim siaga meluncur langsung melalui Tol Medan-Binjai dan arteri Binjai-Sunggal untuk respon secepatnya di seluruh 5 kecamatan Kota Binjai.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kota Pematangsiantar',
                'slug' => 'pematangsiantar',
                'local_problem_profile' => 'Sebagai kota perdagangan dan transit utama menuju Danau Toba, ruko kuliner, hotel, serta rumah tinggal di Siantar Barat, Siantar Timur, Siantar Utara, dan Siantar Martoba sering menghadapi kerak lemak padat pada pipa pembuangan dan endapan bak kontrol.',
                'dispatch_route_note' => 'Akses armada terhubung cepat via Tol Tebing Tinggi-Sinaksak (Kutepat) menuju seluruh 8 kecamatan Kota Pematangsiantar.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kota Tebing Tinggi',
                'slug' => 'tebing-tinggi',
                'local_problem_profile' => 'Kawasan permukiman dan rumah makan jalur lintas timur Sumatera di Tebing Tinggi Kota, Padang Hilir, Padang Hulu, Rambutan, dan Bajenis rawan genangan bak kontrol akibat endapan lumpur hujan dan tumpukan lemak dapur.',
                'dispatch_route_note' => 'Mobilisasi armada melintasi gerbang Tol Tebing Tinggi dan jalur lintas Sumatera menuju 5 kecamatan Kota Tebing Tinggi secepatnya.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kabupaten Karo',
                'slug' => 'kabupaten-karo',
                'local_problem_profile' => 'Suhu dataran tinggi sejuk di Kabanjahe dan Berastagi membuat lemak minyak dapur dan sisa masakan restoran/hotel cepat membeku membatu di dalam pipa PVC serta talang air rawan sumbatan lumut dan daun.',
                'dispatch_route_note' => 'Tim meluncur membawa mesin spiral baja torsi tinggi melalui koridor Jalan Jamin Ginting menuju Kabanjahe, Berastagi, dan kawasan wisata Karo.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kabupaten Serdang Bedagai',
                'slug' => 'kabupaten-serdang-bedagai',
                'local_problem_profile' => 'Rumah tinggal, ruko jalur lintas Sumatera, serta vila dan restoran pesisir di Perbaungan, Sei Rampah, dan Pantai Cermin kerap mengalami penyumbatan pasir halus di floor drain serta lemak dapur di saluran cuci piring.',
                'dispatch_route_note' => 'Teknisi bergerak melalui Tol Medan-Kualanamu-Tebing Tinggi dengan akses keluar Perbaungan dan Sei Rampah untuk penanganan secepatnya.',
            ],
            [
                'province_name' => 'Sumatera Utara',
                'city' => 'Kabupaten Langkat',
                'slug' => 'kabupaten-langkat',
                'local_problem_profile' => 'Kawasan permukiman Stabat, Selesai, Secanggang, Tanjung Pura, hingga Pangkalan Brandan didominasi rumah tinggal halaman luas dan ruko dengan kendala akar tanaman menembus bak kontrol, lumpur hujan, dan lemak wastafel.',
                'dispatch_route_note' => 'Armada meluncur via Tol Binjai-Langsa (gerbang Stabat & Tanjung Pura) membawa unit rooter panjang dan kamera CCTV pipa.',
            ],
        ];
    }
}
