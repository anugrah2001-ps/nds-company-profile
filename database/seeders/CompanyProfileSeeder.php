<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Seed Akun Administrator Default NDS
        User::updateOrCreate(
            ['email' => 'admin@nusantaradigital.co.id'],
            [
                'name'     => 'Super Admin NDS',
                'password' => Hash::make('AdminNDS2026!'),
            ]
        );

        // 1. Seed Pengaturan Profil Perusahaan
        $settings = [
            'company_name'    => 'Nusantara Digital Solution',
            'company_tagline' => 'Mitra Transformasi Rekayasa Web & Keamanan Siber',
            'about_us'        => 'Nusantara Digital Solution (NDS) adalah perusahaan pengembang perangkat lunak dan konsultan infrastruktur TI yang berfokus pada kualitas arsitektur dan keamanan sistem.',
            'contact_email'   => 'info@nusantaradigital.co.id',
            'contact_phone'   => '+62 711 445566',
            'address'         => 'Jl. Jend. Sudirman KM 3.5, Palembang, Sumatera Selatan',
        ];

        foreach ($settings as $key => $value) {
            CompanySetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 2. Seed Kategori Portofolio (Termasuk Artificial Intelligence)
        $categoryNames = [
            'Web Application',
            'Network & Cloud Infrastructure',
            'Cybersecurity Audit',
            'Enterprise System',
            'Artificial Intelligence',
        ];

        $categories = [];
        foreach ($categoryNames as $name) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 3. Seed Layanan Perusahaan
        $services = [
            [
                'title'       => 'Custom Web Engineering',
                'icon'        => 'bi-window-stack',
                'excerpt'     => 'Pembangunan aplikasi web modern berbasis arsitektur MVC dan REST API.',
                'description' => 'Layanan pengembangan sistem informasi kustom mulai dari perancangan database, backend Laravel, hingga antarmuka responsif.',
            ],
            [
                'title'       => 'Server & Cloud Architecture',
                'icon'        => 'bi-hdd-network',
                'excerpt'     => 'Manajemen server Linux/Windows, virtualisasi, dan automasi backup.',
                'description' => 'Instalasi, konfigurasi, dan hardening infrastruktur server perusahaan untuk menjamin ketersediaan tinggi (High Availability).',
            ],
            [
                'title'       => 'Vulnerability Assessment & Pentest',
                'icon'        => 'bi-shield-lock',
                'excerpt'     => 'Pengujian penetrasi dan audit celah keamanan aplikasi web.',
                'description' => 'Identifikasi dini celah kerentanan sistem informasi berdasarkan standar OWASP Top 10 beserta rekomendasi perbaikan teknis.',
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(
                ['slug' => Str::slug($srv['title'])],
                [
                    'title'       => $srv['title'],
                    'icon'        => $srv['icon'],
                    'excerpt'     => $srv['excerpt'],
                    'description' => $srv['description'],
                    'is_active'   => true,
                ]
            );
        }

        // 4. Seed Data Portofolio Awal
        Portfolio::updateOrCreate(
            ['slug' => Str::slug('Portal Akademik Kampus Terpadu')],
            [
                'category_id'  => $categories['Web Application']->id,
                'title'        => 'Portal Akademik Kampus Terpadu',
                'client_name'  => 'Politeknik Nusantara',
                'image'        => 'portfolio-akademik.jpg',
                'description'  => 'Pengembangan sistem informasi manajemen perkuliahan, evaluasi nilai, dan repositori modul praktikum.',
                'project_date' => '2026-04-10',
                'status'       => 'published',
                'is_featured'  => false,
            ]
        );

        Portfolio::updateOrCreate(
            ['slug' => Str::slug('Audit Keamanan Sistem Pembayaran QRIS')],
            [
                'category_id'  => $categories['Cybersecurity Audit']->id,
                'title'        => 'Audit Keamanan Sistem Pembayaran QRIS',
                'client_name'  => 'PT. FinTech Sriwijaya',
                'image'        => 'portfolio-security.jpg',
                'description'  => 'Pelaksanaan pengujian penetrasi menyeluruh pada endpoint API transaksi pembayaran digital.',
                'project_date' => '2026-08-22',
                'status'       => 'published',
                'is_featured'  => false,
            ]
        );

        // Portofolio AI Baru (Tantangan Mandiri)
        Portfolio::updateOrCreate(
            ['slug' => Str::slug('System Customer Care Chatbot AI')],
            [
                'category_id'  => $categories['Artificial Intelligence']->id,
                'title'        => 'System Customer Care Chatbot AI',
                'client_name'  => 'PT. Nusantara Digital Solution',
                'image'        => 'portfolio-ai.jpg',
                'description'  => 'Pengembangan chatbot pintar berbasis AI untuk layanan pelanggan otomatis.',
                'project_date' => '2026-09-01',
                'status'       => 'published',
                'project_url'  => 'https://ai.nusantaradigital.co.id',
                'is_featured'  => true,
            ]
        );

        // 5. Data Pesan Masuk / Inquiry Baru (Tantangan Mandiri)
        Inquiry::create([
            'sender_name'  => 'Budi Santoso',
            'sender_email' => 'budi@example.com',
            'phone_number' => '081234567890',
            'subject'      => 'Penawaran Kerjasama Pentest',
            'message'      => 'Halo tim NDS, kami berminat untuk melakukan audit keamanan pada aplikasi web kami.',
            'is_read'      => false,
        ]);
    }
}