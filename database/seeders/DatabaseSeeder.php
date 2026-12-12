<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Otomatis buat tabel password_reset_tokens jika belum ada (tanpa ubah migration, aman untuk Railway)
        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        Storage::disk('public')->makeDirectory('destinations');
        Storage::disk('public')->makeDirectory('galleries');

        // 1. Prioritaskan data lengkap hasil export (data lama + data tambahan dari localhost)
        $jsonPath = database_path('seeders/backup_data.json');
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);

            $tables = [
                'users',
                'categories',
                'facilities',
                'destinations',
                'destination_facility',
                'galleries',
                'reports',
            ];

            foreach ($tables as $table) {
                if (!empty($data[$table])) {
                    DB::table($table)->insertOrIgnore($data[$table]);
                }
            }

            return;
        }

        // 2. Cadangan (fallback) seeder bawaan jika backup_data.json tidak ditemukan
        User::updateOrCreate(
            ['email' => 'nuscapeid@gmail.com'],
            [
                'name' => 'Administrator NUSCAPE',
                'role' => 'admin',
                'password' => Hash::make('admin12345'),
            ]
        );

        $sampleUser = User::updateOrCreate(
            ['email' => 'wisatawan@nuscape.id'],
            [
                'name' => 'Raka Pratama',
                'role' => 'user',
                'password' => Hash::make('user12345'),
            ]
        );

        $categories = [
            'Wisata Bahari & Pantai' => 'Pesona pesisir selatan Kabupaten Jember dengan panorama tebing karang, teluk, dan ombak Samudra Hindia.',
            'Wisata Alam & Pegunungan' => 'Kawasan dataran tinggi, perkebunan lereng Argopuro, air terjun alami, dan udara sejuk Kabupaten Jember.',
            'Agrowisata & Edukasi' => 'Destinasi wisata berbasis perkebunan kopi, kakao, botani, dan pembelajaran alam khas Jember.',
            'Wisata Budaya & Sejarah' => 'Ruang edukasi literasi, sejarah aksara nusantara, dan kekayaan budaya masyarakat Pandhalungan Jember.',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $desc) {
            $categoryModels[$name] = Category::create([
                'name' => $name,
                'description' => $desc,
            ]);
        }

        $facilityNames = [
            'Area Parkir Luas',
            'Toilet Umum',
            'Mushola',
            'Warung Kuliner & Kafe',
            'Gazebo & Area Istirahat',
            'Spot Foto Panorama',
            'Pusat Informasi Wisata',
            'Akses Ramah Keluarga',
        ];

        $facilityModels = [];
        foreach ($facilityNames as $fName) {
            $facilityModels[$fName] = Facility::create(['name' => $fName]);
        }

        $destinationsData = [
            [
                'name' => 'Pantai Tanjung Papuma',
                'image' => 'destinations/jz4cfuVe3VD4TWwrsYnSccNRBoW9WvBfAd35kDYb.jpg',
                'category' => 'Wisata Bahari & Pantai',
                'description' => 'Pantai Tanjung Papuma (Pasir Putih Malikan) merupakan ikon wisata bahari unggulan Kabupaten Jember. Dikelilingi hutan lindung dan gugusan batu karang eksotis seperti Siti Hinggil, pantai ini menawarkan panorama matahari terbit dan terbenam dengan hamparan pasir putih bersih.',
                'address' => 'Desa Lojejer, Kecamatan Wuluhan, Kabupaten Jember, Jawa Timur 68162',
                'ticket_price' => 25000,
                'opening_hours' => '06.00 - 18.00 WIB',
                'latitude' => -8.4316820,
                'longitude' => 113.5539240,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Gazebo & Area Istirahat', 'Spot Foto Panorama'],
            ],
            [
                'name' => 'Pantai Payangan & Bukit Samboja',
                'image' => 'destinations/UNk14ryyRCCqPZeQXh0cgFPjjgT5Fc9leb6YKD4y.jpg',
                'category' => 'Wisata Bahari & Pantai',
                'description' => 'Pantai Payangan terkenal dengan deretan perahu nelayan tradisional yang bersandar di teluk alami serta Bukit Samboja yang menawarkan pemandangan garis pantai selatan Jember dari ketinggian 360 derajat.',
                'address' => 'Dusun Payangan, Desa Sumberejo, Kecamatan Ambulu, Kabupaten Jember, Jawa Timur 68172',
                'ticket_price' => 10000,
                'opening_hours' => '24 Jam',
                'latitude' => -8.4357210,
                'longitude' => 113.5824510,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Spot Foto Panorama'],
            ],
            [
                'name' => 'Puncak Rembangan',
                'image' => 'destinations/gvnwzknNvFSue1f0odts8a6QFuaoUN6aPWVvYeh1.webp',
                'category' => 'Wisata Alam & Pegunungan',
                'description' => 'Terletak di lereng Pegunungan Argopuro pada ketinggian sekitar 650 mdpl, Puncak Rembangan menyajikan udara sejuk, hamparan perkebunan kopi dan buah naga, serta panorama gemerlap lampu Kota Jember pada malam hari.',
                'address' => 'Desa Kemuning Lor, Kecamatan Arjasa, Kabupaten Jember, Jawa Timur 68191',
                'ticket_price' => 15000,
                'opening_hours' => '07.00 - 21.00 WIB',
                'latitude' => -8.0819440,
                'longitude' => 113.6880560,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Gazebo & Area Istirahat', 'Akses Ramah Keluarga'],
            ],
            [
                'name' => 'Air Terjun Tancak',
                'image' => 'destinations/rNTcU8SX3VnIsIszhMzZNjrdMcNCxvfZzfRCCp0V.jpg',
                'category' => 'Wisata Alam & Pegunungan',
                'description' => 'Air Terjun Tancak adalah air terjun tertinggi di Kabupaten Jember dengan ketinggian sekitar 82 meter. Perjalanan menuju lokasi melewati perkebunan kopi rakyat dan jalur trekking hutan hujan tropis lereng Gunung Argopuro.',
                'address' => 'Area Pegunungan Argopuro, Desa Suci, Kecamatan Panti, Kabupaten Jember, Jawa Timur 68153',
                'ticket_price' => 10000,
                'opening_hours' => '07.00 - 16.00 WIB',
                'latitude' => -8.0468120,
                'longitude' => 113.6354180,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Spot Foto Panorama'],
            ],
            [
                'name' => 'Taman Botani Sukorambi',
                'image' => 'destinations/CGGya0qIIPNBCJ6dC821mgZqcPZKZOVS5uLSO7po.jpg',
                'category' => 'Agrowisata & Edukasi',
                'description' => 'Wisata edukasi alam seluas 8 hektare yang memadukan koleksi ratusan spesies flora, taman herbal, wahana rekreasi keluarga, dan pemandangan perbukitan hijau yang asri tidak jauh dari pusat Kota Jember.',
                'address' => 'Jl. Mujahir, Krajan, Kecamatan Sukorambi, Kabupaten Jember, Jawa Timur 68151',
                'ticket_price' => 20000,
                'opening_hours' => '07.00 - 16.30 WIB',
                'latitude' => -8.1517220,
                'longitude' => 113.6611110,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Gazebo & Area Istirahat', 'Pusat Informasi Wisata', 'Akses Ramah Keluarga'],
            ],
            [
                'name' => 'Agrowisata Puslitkoka Jember',
                'image' => 'destinations/x4c6FtPVArkvVXzDHY0P4OEuMMP3D5Wudmu22DHt.jpg',
                'category' => 'Agrowisata & Edukasi',
                'description' => 'Pusat Penelitian Kopi dan Kakao Indonesia (Puslitkoka) menghadirkan wisata edukasi proses pengolahan kopi dan cokelat dari kebun hingga penyajian, dilengkapi tur kereta kayu keliling kebun riset.',
                'address' => 'Jl. PB Sudirman No. 90, Desa Nogosari, Kecamatan Rambipuji, Kabupaten Jember, Jawa Timur 68152',
                'ticket_price' => 15000,
                'opening_hours' => '08.00 - 16.00 WIB',
                'latitude' => -8.2580560,
                'longitude' => 113.6083330,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Pusat Informasi Wisata', 'Akses Ramah Keluarga'],
            ],
            [
                'name' => 'Museum Huruf Jember',
                'image' => 'destinations/BKNICCseQR2ImKPgpD56ICek1In7SpvfCx4XphuB.jpg',
                'category' => 'Wisata Budaya & Sejarah',
                'description' => 'Satu-satunya museum di Indonesia yang secara khusus mendokumentasikan sejarah perkembangan aksara dunia dan aksara nusantara mulai dari piktogram, aksara Jawa, Lontara, hingga tipografi modern.',
                'address' => 'Jl. Bengawan Solo No. 27, Tegal Boto Lor, Kecamatan Sumbersari, Kabupaten Jember, Jawa Timur 68121',
                'ticket_price' => 0,
                'opening_hours' => '09.00 - 17.00 WIB',
                'latitude' => -8.1726390,
                'longitude' => 113.7048610,
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Pusat Informasi Wisata', 'Akses Ramah Keluarga'],
            ],
        ];

        foreach ($destinationsData as $index => $item) {
            $slug = Str::slug($item['name']);

            $destination = Destination::create([
                'category_id' => $categoryModels[$item['category']]->id,
                'name' => $item['name'],
                'slug' => $slug,
                'description' => $item['description'],
                'address' => $item['address'],
                'ticket_price' => $item['ticket_price'],
                'opening_hours' => $item['opening_hours'],
                'latitude' => $item['latitude'],
                'longitude' => $item['longitude'],
                'main_image' => $item['image'],
            ]);

            $facilityIds = collect($item['facilities'])
                ->map(fn ($f) => $facilityModels[$f]->id)
                ->toArray();
            $destination->facilities()->sync($facilityIds);

            Gallery::create([
                'destination_id' => $destination->id,
                'image' => $item['image'],
                'caption' => 'Suasana kawasan ' . $item['name'] . ', Kabupaten Jember',
            ]);

            if ($index === 0) {
                Report::create([
                    'user_id' => $sampleUser->id,
                    'destination_id' => $destination->id,
                    'report_type' => 'Harga tiket',
                    'description' => 'Saat akhir pekan dan hari libur nasional, tarif tiket masuk mengalami penyesuaian menjadi Rp 35.000 per orang.',
                    'status' => 'Menunggu',
                    'admin_note' => null,
                ]);
            }
        }
    }
}
