<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * RajaOngkirService (Komerce API v1)
 * ----------------------------------
 * Base URL : https://rajaongkir.komerce.id/api/v1
 * Auth     : header `key: <API_KEY>`
 *
 * Endpoint yang dipakai:
 *  - GET  /destination/domestic-destination?search=...  -> cari id wilayah tujuan
 *  - POST /calculate/domestic-cost                       -> hitung ongkir
 *
 * Catatan: hasil pencarian wilayah di-cache karena jarang berubah, dan
 * RajaOngkir melarang request bertubi tanpa aksi user.
 */
class RajaOngkirService
{
    private string $baseUrl;
    private ?string $apiKey;
    private ?string $originId;
    private string $couriers;

    public function __construct()
    {
        $this->baseUrl  = rtrim((string) config('services.rajaongkir.base_url'), '/');
        $this->apiKey   = config('services.rajaongkir.key');
        $this->originId = config('services.rajaongkir.origin_id');
        $this->couriers = (string) config('services.rajaongkir.couriers', 'jne');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey) && ! empty($this->originId);
    }

    /**
     * Cari wilayah tujuan berdasarkan keyword (kota/kecamatan).
     * @return array<int,array{id:string,label:string}>
     */
    public function searchDestination(string $keyword): array
    {
        $keyword = trim($keyword);
        if (mb_strlen($keyword) < 3 || ! $this->apiKey) {
            return [];
        }

        $cacheKey = 'ro:dest:' . md5(mb_strtolower($keyword));

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($keyword) {
            try {
                $res = Http::withHeaders(['key' => $this->apiKey])
                    ->timeout(10)
                    ->get($this->baseUrl . '/destination/domestic-destination', [
                        'search' => $keyword,
                        'limit'  => 10,
                        'offset' => 0,
                    ]);

                if (! $res->successful()) {
                    Log::warning('RajaOngkir destination error', ['status' => $res->status()]);
                    return [];
                }

                $rows = $res->json('data') ?? [];

                return collect($rows)->map(fn ($r) => [
                    'id'    => (string) ($r['id'] ?? ''),
                    'label' => trim(implode(', ', array_filter([
                        $r['subdistrict_name'] ?? null,
                        $r['district_name'] ?? null,
                        $r['city_name'] ?? null,
                        $r['province_name'] ?? null,
                        $r['zip_code'] ?? null,
                    ]))),
                ])->filter(fn ($r) => $r['id'] !== '')->values()->all();
            } catch (\Throwable $e) {
                Log::error('RajaOngkir destination exception', ['msg' => $e->getMessage()]);
                return [];
            }
        });
    }

    /**
     * Hitung ongkir dari origin toko ke destinationId dengan berat (gram).
     * @return array<int,array{courier:string,service:string,description:string,cost:int,etd:string}>
     */
    public function calculateCost(string $destinationId, int $weightGram): array
    {
        if (! $this->isConfigured() || $destinationId === '') {
            return [];
        }

        $weightGram = max(1, $weightGram);

        try {
            $res = Http::withHeaders(['key' => $this->apiKey])
                ->asForm()
                ->timeout(15)
                ->post($this->baseUrl . '/calculate/domestic-cost', [
                    'origin'      => $this->originId,
                    'destination' => $destinationId,
                    'weight'      => $weightGram,
                    'courier'     => $this->couriers,
                ]);

            if (! $res->successful()) {
                Log::warning('RajaOngkir cost error', ['status' => $res->status(), 'body' => $res->body()]);
                return [];
            }

            $rows = $res->json('data') ?? [];

            return collect($rows)->map(fn ($r) => [
                'courier'     => strtoupper((string) ($r['code'] ?? $r['courier'] ?? '')),
                'service'     => (string) ($r['service'] ?? ''),
                'description' => (string) ($r['description'] ?? ''),
                'cost'        => (int) ($r['cost'] ?? 0),
                'etd'         => (string) ($r['etd'] ?? '-'),
            ])->filter(fn ($r) => $r['cost'] > 0)
              ->sortBy('cost')
              ->values()
              ->all();
        } catch (\Throwable $e) {
            Log::error('RajaOngkir cost exception', ['msg' => $e->getMessage()]);
            return [];
        }
    }
}
