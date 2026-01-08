<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Destination;
use App\Models\Accommodation;
use App\Models\CulinaryPlace;
use App\Models\TourismPackage;
use App\Models\CulturalEvent;
use App\Models\Souvenir;
use App\Models\PhotoGallery;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder Destinasi Wisata
        Destination::create([
            'name' => 'Gunung Bromo',
            'slug' => 'gunung-bromo',
            'description' => 'Gunung Bromo adalah salah satu gunung berapi paling ikonik di Indonesia dengan pemandangan yang menakjubkan, terutama saat matahari terbit.',
            'category' => 'alam',
            'location' => 'Probolinggo, Jawa Timur',
            'latitude' => -7.9425,
            'longitude' => 112.9519,
            'rating' => 4.8,
            'visit_count' => 1250,
            'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=500&fit=crop'
        ]);

        Destination::create([
            'name' => 'Tanjung Puting',
            'slug' => 'tanjung-puting',
            'description' => 'Taman nasional yang terkenal karena populasi orangutan liar terbesar. Pengalaman safari sungai yang tak terlupakan.',
            'category' => 'alam',
            'location' => 'Kalimantan Tengah',
            'latitude' => -2.7283,
            'longitude' => 111.9113,
            'rating' => 4.7,
            'visit_count' => 890,
            'image' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=500&h=500&fit=crop'
        ]);

        Destination::create([
            'name' => 'Taman Hiburan Roller Coaster',
            'slug' => 'taman-hiburan-roller-coaster',
            'description' => 'Taman hiburan modern dengan berbagai wahana permainan yang menarik untuk seluruh keluarga.',
            'category' => 'buatan',
            'location' => 'Bandung, Jawa Barat',
            'latitude' => -6.9175,
            'longitude' => 107.6062,
            'rating' => 4.5,
            'visit_count' => 2100,
            'image' => 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=500&h=500&fit=crop'
        ]);

        Destination::create([
            'name' => 'Pulau Komodo',
            'slug' => 'pulau-komodo',
            'description' => 'Habitat alami komodo, reptil terbesar di dunia. Destinasi untuk petualangan dan diving yang luar biasa.',
            'category' => 'alam',
            'location' => 'Nusa Tenggara Timur',
            'latitude' => -8.6500,
            'longitude' => 119.3667,
            'rating' => 4.9,
            'visit_count' => 1560,
            'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=500&h=500&fit=crop'
        ]);

        // Seeder Penginapan
        Accommodation::create([
            'name' => 'Luxury Resort Bromo View',
            'slug' => 'luxury-resort-bromo-view',
            'description' => 'Resort bintang 5 dengan pemandangan spektakuler gunung Bromo. Fasilitas lengkap dan layanan bintang lima.',
            'hotel_type' => 'resort',
            'location' => 'Probolinggo, Jawa Timur',
            'latitude' => -7.9425,
            'longitude' => 112.9519,
            'star_rating' => 5,
            'price_per_night' => 1500000,
            'total_rooms' => 45,
            'available_rooms' => 12,
            'amenities' => json_encode(['Swimming Pool', 'Restaurant', 'Spa', 'WiFi', 'Airport Transfer', 'Hiking Guide']),
            'phone' => '(0335) 541234',
            'email' => 'info@luxurybromoresort.id',
            'website' => 'https://luxurybromoresort.id',
            'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=500&fit=crop'
        ]);

        Accommodation::create([
            'name' => 'Budget Hotel Central',
            'slug' => 'budget-hotel-central',
            'description' => 'Hotel budget yang nyaman dan terjangkau, dekat dengan pusat kota dan tempat wisata utama.',
            'hotel_type' => 'hotel',
            'location' => 'Bandung, Jawa Barat',
            'latitude' => -6.9175,
            'longitude' => 107.6062,
            'star_rating' => 3,
            'price_per_night' => 350000,
            'total_rooms' => 60,
            'available_rooms' => 25,
            'amenities' => json_encode(['WiFi', 'Restaurant', 'Parking', 'Front Desk 24 Jam']),
            'phone' => '(0274) 551234',
            'email' => 'budget@hotelcentral.id',
            'website' => null,
            'image' => 'https://images.unsplash.com/photo-1562962034-bc672a91530f?w=500&h=500&fit=crop'
        ]);

        Accommodation::create([
            'name' => 'Beachfront Villa Lombok',
            'slug' => 'beachfront-villa-lombok',
            'description' => 'Villa pribadi di tepi pantai dengan akses langsung ke pantai pasir putih yang indah.',
            'hotel_type' => 'villa',
            'location' => 'Lombok, Nusa Tenggara Barat',
            'latitude' => -8.6500,
            'longitude' => 116.5000,
            'star_rating' => 4,
            'price_per_night' => 950000,
            'total_rooms' => 20,
            'available_rooms' => 8,
            'amenities' => json_encode(['Private Beach', 'Kitchen', 'Pool', 'BBQ Area', 'WiFi', 'Maid Service']),
            'phone' => '(0370) 631234',
            'email' => 'reservasi@vilalombok.id',
            'website' => 'https://vilalombok.id',
            'image' => 'https://images.unsplash.com/photo-1579208572170-7d92e21f7d3f?w=500&h=500&fit=crop'
        ]);

        // Seeder Tempat Kuliner
        CulinaryPlace::create([
            'name' => 'Restoran Soto Ayam Tradisional',
            'slug' => 'restoran-soto-ayam-tradisional',
            'description' => 'Restoran legendaris yang menyajikan soto ayam dengan resep warisan turun-temurun. Cita rasa autentik yang tidak terlupakan.',
            'location' => 'Yogyakarta, DIY',
            'latitude' => -7.7956,
            'longitude' => 110.3688,
            'rating' => 4.9,
            'specialty_menu' => json_encode(['Soto Ayam', 'Perkedel', 'Tahu Goreng', 'Nasi Kuning']),
            'average_price' => 45000,
            'operating_hours' => '06:00 - 22:00',
            'phone' => '(0274) 812345',
            'email' => null,
            'image' => 'https://images.unsplash.com/photo-1551632786-de41ec4a385e?w=500&h=500&fit=crop'
        ]);

        CulinaryPlace::create([
            'name' => 'Seafood Grilling House',
            'slug' => 'seafood-grilling-house',
            'description' => 'Restoran seafood premium dengan bahan-bahan segar langsung dari nelayan lokal. Cocok untuk makan malam istimewa.',
            'location' => 'Bali',
            'latitude' => -8.6705,
            'longitude' => 115.2126,
            'rating' => 4.7,
            'specialty_menu' => json_encode(['Bakar Ikan Snapper', 'Lobster Bakar', 'Udang Jumbo', 'Cumi-cumi Goreng']),
            'average_price' => 250000,
            'operating_hours' => '17:00 - 23:00',
            'phone' => '(0361) 751234',
            'email' => 'info@seafoodgrilling.id',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&h=500&fit=crop'
        ]);

        // Seeder Paket Wisata
        TourismPackage::create([
            'name' => 'Petualangan 3 Hari Bromo Sunrise',
            'slug' => 'petualangan-3-hari-bromo-sunrise',
            'description' => 'Paket wisata lengkap menjelajahi keindahan Gunung Bromo dengan pemandu wisata profesional.',
            'itinerary' => "Hari 1: Arrival dan istirahat\nHari 2: Sunrise di Bromo, jelajahi kawah, return hotel\nHari 3: Wisata tambang pasir, return ke kota",
            'duration_days' => 3,
            'price' => 1250000,
            'max_participants' => 20,
            'current_participants' => 15,
            'difficulty_level' => 'moderate',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(9),
            'included_items' => json_encode(['Transportasi', 'Hotel 2 malam', 'Pemandu wisata', 'Sarapan']),
            'not_included_items' => json_encode(['Makan siang & malam', 'Personal expenses', 'Asuransi perjalanan']),
            'guide_name' => 'Budi Santoso',
            'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=500&h=500&fit=crop'
        ]);

        TourismPackage::create([
            'name' => 'Petualangan Diving 5 Hari Pulau Komodo',
            'slug' => 'petualangan-diving-5-hari-pulau-komodo',
            'description' => 'Paket diving eksklusif ke pulau Komodo dengan pemandu bersertifikat internasional.',
            'itinerary' => "Hari 1-2: Persiapan dan latihan\nHari 3-4: Diving di spot terbaik\nHari 5: Pulang",
            'duration_days' => 5,
            'price' => 3500000,
            'max_participants' => 12,
            'current_participants' => 8,
            'difficulty_level' => 'hard',
            'start_date' => now()->addDays(14),
            'end_date' => now()->addDays(18),
            'included_items' => json_encode(['Transportasi', 'Hotel 4 malam', 'Perlengkapan diving', 'Makan 3x sehari', 'Asuransi']),
            'not_included_items' => json_encode(['Visa', 'Personal equipment', 'Tips']),
            'guide_name' => 'Yudi Hermawan',
            'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=500&h=500&fit=crop'
        ]);

        // Seeder Event Budaya
        CulturalEvent::create([
            'name' => 'Festival Krakatau',
            'slug' => 'festival-krakatau',
            'description' => 'Festival budaya tahunan dengan pertunjukan seni tradisional, pameran kerajinan, dan berbagai aktivitas budaya.',
            'location' => 'Anyer, Banten',
            'event_date' => now()->addDays(45),
            'end_date' => now()->addDays(47),
            'latitude' => -6.3792,
            'longitude' => 105.4044,
            'entry_price' => 150000,
            'highlights' => json_encode(['Pertunjukan Tari Tradisional', 'Pameran Kerajinan Lokal', 'Kuliner Nusantara', 'Musik Tradisional']),
            'organizer' => 'Dinas Pariwisata Banten',
            'contact' => '(0254) 401234',
            'image' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=500&h=500&fit=crop'
        ]);

        CulturalEvent::create([
            'name' => 'Perayaan Hari Raya Nyepi',
            'slug' => 'perayaan-hari-raya-nyepi',
            'description' => 'Perayaan tahun baru Saka dengan upacara keagamaan, ogoh-ogoh, dan suasana spiritual yang mendalam.',
            'location' => 'Ubud, Bali',
            'event_date' => now()->addDays(60),
            'end_date' => now()->addDays(61),
            'latitude' => -8.5069,
            'longitude' => 115.2625,
            'entry_price' => 50000,
            'highlights' => json_encode(['Upacara Melasti', 'Ogoh-ogoh Parade', 'Tari Kecak', 'Doa Bersama']),
            'organizer' => 'Komunitas Hindu Bali',
            'contact' => '(0361) 971234',
            'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=500&h=500&fit=crop'
        ]);

        // Seeder Oleh-Oleh
        Souvenir::create([
            'name' => 'Batik Tulis Asli Yogyakarta',
            'slug' => 'batik-tulis-asli-yogyakarta',
            'description' => 'Kain batik tulis autentik dengan motif tradisional yang dibuat langsung oleh pengrajin lokal berpengalaman.',
            'category' => 'Tekstil',
            'price' => 350000,
            'stock' => 25,
            'rating' => 4.8,
            'craftsman_name' => 'Siti Nurhaliza',
            'origin_location' => 'Yogyakarta',
            'materials' => json_encode(['Kain Primissima', 'Lilin Batik', 'Pewarna Alami']),
            'image' => 'https://images.unsplash.com/photo-1598193003000-1e103235db98?w=500&h=500&fit=crop'
        ]);

        Souvenir::create([
            'name' => 'Wayang Kulit Asli',
            'slug' => 'wayang-kulit-asli',
            'description' => 'Wayang kulit tradisional yang diukir dan dicat dengan tangan menggunakan teknik warisan turun-temurun.',
            'category' => 'Kerajinan',
            'price' => 500000,
            'stock' => 10,
            'rating' => 4.9,
            'craftsman_name' => 'Pak Dalang Purno',
            'origin_location' => 'Solo, Jawa Tengah',
            'materials' => json_encode(['Kulit Kambing', 'Cat Tradisional', 'Kayu Albasia']),
            'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=500&h=500&fit=crop'
        ]);

        Souvenir::create([
            'name' => 'Keramik Artistik Bandung',
            'slug' => 'keramik-artistik-bandung',
            'description' => 'Produk keramik unik dengan desain modern dan tradisional yang tergabung dengan sempurna.',
            'category' => 'Keramik',
            'price' => 200000,
            'stock' => 40,
            'rating' => 4.6,
            'craftsman_name' => 'Ibu Sinta',
            'origin_location' => 'Bandung',
            'materials' => json_encode(['Clay Berkualitas', 'Glaze Artistik']),
            'image' => 'https://images.unsplash.com/photo-1578500494198-246f612d03b3?w=500&h=500&fit=crop'
        ]);

        // Seeder Photo Gallery
        PhotoGallery::create([
            'title' => 'Sunrise di Gunung Bromo',
            'description' => 'Pemandangan matahari terbit yang spektakuler di atas awan dengan latar belakang Gunung Bromo.',
            'photographer_name' => 'Rudi Supriyanto',
            'location' => 'Gunung Bromo, Jawa Timur',
            'taken_date' => now()->subDays(7),
            'likes' => 342,
            'image_path' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=200&h=200&fit=crop'
        ]);

        PhotoGallery::create([
            'title' => 'Keindahan Pantai Pink Lombok',
            'description' => 'Pantai eksotis dengan pasir berwarna pink yang jarang ditemukan di tempat lain.',
            'photographer_name' => 'Eka Putra',
            'location' => 'Pantai Pink, Lombok',
            'taken_date' => now()->subDays(14),
            'likes' => 521,
            'image_path' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&h=600&fit=crop',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=200&h=200&fit=crop'
        ]);

        PhotoGallery::create([
            'title' => 'Tari Kecak di Bali',
            'description' => 'Pertunjukan tari Kecak tradisional Bali dengan ratusan penari menciptakan harmoni yang indah.',
            'photographer_name' => 'Made Wirawan',
            'location' => 'Ubud, Bali',
            'taken_date' => now()->subDays(21),
            'likes' => 285,
            'image_path' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&h=600&fit=crop',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=200&h=200&fit=crop'
        ]);

        PhotoGallery::create([
            'title' => 'Diving di Pulau Komodo',
            'description' => 'Pengalaman diving yang mendebarkan dengan kehidupan laut yang kaya dan terumbu karang yang menakjubkan.',
            'photographer_name' => 'Yudha Pratama',
            'location' => 'Pulau Komodo, NTT',
            'taken_date' => now()->subDays(28),
            'likes' => 418,
            'image_path' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=800&h=600&fit=crop',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=200&h=200&fit=crop'
        ]);
    }
}
