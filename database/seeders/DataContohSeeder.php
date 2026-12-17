<?php

namespace Database\Seeders;

use App\Models\Daftar;
use App\Models\Kunjungan;
use App\Models\Negara;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataContohSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@jelajah.test')->first();
        $admin = User::where('email', 'admin@jelajah.test')->first();

        $asia = Daftar::firstOrCreate(
            ['user_id' => $user->id, 'nama_daftar' => 'Jelajah Asia Timur'],
            ['deskripsi' => 'Rencana perjalanan keliling Asia Timur.']
        );

        $eropa = Daftar::firstOrCreate(
            ['user_id' => $admin->id, 'nama_daftar' => 'Eropa Impian'],
            ['deskripsi' => 'Target liburan tahun depan.']
        );

        $indonesia = Negara::firstOrCreate(
            ['daftar_id' => $asia->id, 'kode' => 'IDN'],
            [
                'nama' => 'Indonesia',
                'ibu_kota' => 'Jakarta',
                'bendera' => 'https://flags.restcountries.com/v5/w320/id.png',
                'region' => 'Asia',
                'populasi' => 280000000,
                'mata_uang' => 'IDR (Indonesian rupiah)',
                'status' => 'dikunjungi',
                'catatan' => 'Kampung sendiri, wajib masuk daftar.',
            ]
        );

        $jepang = Negara::firstOrCreate(
            ['daftar_id' => $asia->id, 'kode' => 'JPN'],
            [
                'nama' => 'Japan',
                'ibu_kota' => 'Tokyo',
                'bendera' => 'https://flags.restcountries.com/v5/w320/jp.png',
                'region' => 'Asia',
                'populasi' => 123000000,
                'mata_uang' => 'JPY (Japanese yen)',
                'status' => 'rencana',
                'catatan' => 'Mau lihat sakura di musim semi.',
            ]
        );

        Negara::firstOrCreate(
            ['daftar_id' => $eropa->id, 'kode' => 'FRA'],
            [
                'nama' => 'France',
                'ibu_kota' => 'Paris',
                'bendera' => 'https://flags.restcountries.com/v5/w320/fr.png',
                'region' => 'Europe',
                'populasi' => 68000000,
                'mata_uang' => 'EUR (Euro)',
                'status' => 'rencana',
                'catatan' => 'Museum Louvre dan menara Eiffel.',
            ]
        );

        Kunjungan::firstOrCreate(
            ['negara_id' => $indonesia->id, 'tanggal' => '2025-08-17'],
            ['rating' => 5, 'catatan' => 'Liburan ke Bali, seru.']
        );

        Kunjungan::firstOrCreate(
            ['negara_id' => $jepang->id, 'tanggal' => '2024-04-02'],
            ['rating' => 4, 'catatan' => 'Musim sakura, ramai tapi indah.']
        );
    }
}
