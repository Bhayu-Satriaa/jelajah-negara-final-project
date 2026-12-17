<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;

class CountryService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('services.restcountries.url'),
            'timeout'  => 8,
            'headers'  => [
                'Authorization' => 'Bearer ' . config('services.restcountries.key'),
                'Accept'        => 'application/json',
            ],
        ]);
    }

    /**
     * Cari negara berdasarkan nama.
     * null = API gagal dihubungi, [] = data tidak ditemukan.
     */
    public function cari(string $kata): ?array
    {
        return Cache::remember('negara-cari:' . md5(strtolower($kata)), 600, function () use ($kata) {
            try {
                $res = $this->client->get('countries/v5', [
                    'query' => [
                        'q'               => $kata,
                        'limit'           => 10,
                        'response_fields' => 'names.common,codes.alpha_3,capitals,flag,region,population,currencies',
                    ],
                ]);
            } catch (GuzzleException $e) {
                return null;
            }

            $data = json_decode($res->getBody(), true);
            $hasil = $data['data']['objects'] ?? [];

            return array_map([$this, 'rapikan'], $hasil);
        });
    }

    /**
     * Ambil satu negara berdasarkan kode alpha-3 (mis. IDN).
     */
    public function detail(string $kode): ?array
    {
        try {
            $res = $this->client->get('countries/v5/codes.alpha_3/' . $kode, [
                'query' => [
                    'response_fields' => 'names.common,codes.alpha_3,capitals,flag,region,population,currencies',
                ],
            ]);
        } catch (GuzzleException $e) {
            return null;
        }

        $data = json_decode($res->getBody(), true);
        $negara = $data['data']['objects'][0] ?? null;

        return $negara ? $this->rapikan($negara) : null;
    }

    /**
     * Samakan bentuk data dari REST Countries v5.
     */
    private function rapikan(array $o): array
    {
        $uang = $o['currencies'][0] ?? null;

        return [
            'kode'      => $o['codes']['alpha_3'] ?? '-',
            'nama'      => $o['names']['common'] ?? '-',
            'ibu_kota'  => $o['capitals'][0]['name'] ?? '-',
            'bendera'   => $o['flag']['url_png'] ?? null,
            'region'    => $o['region'] ?? '-',
            'populasi'  => $o['population'] ?? null,
            'mata_uang' => $uang ? $uang['code'] . ' (' . $uang['name'] . ')' : '-',
        ];
    }
}
