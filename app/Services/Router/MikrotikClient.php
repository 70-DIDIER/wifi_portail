<?php

namespace App\Services\Router;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class MikrotikClient
{
    private string $baseUrl;
    private string $username;
    private string $password;
    private bool $verifySsl;
    private string $bindingType;

    public function __construct()
    {
        $cfg = config('services.mikrotik');
        $protocol = $cfg['protocol'] ?? 'https';
        $host = $cfg['host'] ?? '192.168.88.1';
        $port = (string) ($cfg['port'] ?? 443);
        $this->baseUrl = rtrim($protocol . '://' . $host . ':' . $port, '/');
        $this->username = (string) ($cfg['username'] ?? 'admin');
        $this->password = (string) ($cfg['password'] ?? '');
        $this->verifySsl = (bool) ($cfg['verify_ssl'] ?? false);
        $this->bindingType = (string) ($cfg['hotspot_binding_type'] ?? 'bypassed');
    }

    public function authorizeMac(string $macAddress, int $durationHours, string $comment = ''): bool
    {
        $expiresAt = Carbon::now()->addHours($durationHours);
        $expiresAtRouterOs = $expiresAt->format('Y-m-d\TH:i:s');

        // 1) Créer/mettre à jour un ip-binding Hotspot en 'bypassed' pour la MAC
        $added = $this->hotspotAddOrUpdateIpBinding($macAddress, $this->bindingType, $comment);
        if (!$added) {
            return false;
        }

        // 2) Créer un scheduler pour retirer le binding à l'expiration
        $scheduleName = 'wifi_portail_expire_' . preg_replace('/[^A-Za-z0-9]/', '', $macAddress);
        $script = ":log info \"wifi_portail: removing ip-binding for {$macAddress}\"; /ip/hotspot/ip-binding/remove [/ip/hotspot/ip-binding find where mac-address=\"{$macAddress}\"]; /system/scheduler/remove [find where name=\"{$scheduleName}\"];";
        $this->createOrUpdateScheduler($scheduleName, $expiresAtRouterOs, $script);

        return true;
    }

    private function httpClient()
    {
        return Http::withBasicAuth($this->username, $this->password)
            ->withOptions(['verify' => $this->verifySsl]);
    }

    private function hotspotAddOrUpdateIpBinding(string $mac, string $type, string $comment): bool
    {
        // Tente un find puis add/set via l'API REST RouterOS (/rest) si activée
        // GET /rest/ip/hotspot/ip-binding
        $client = $this->httpClient();
        $listResp = $client->get($this->baseUrl . '/rest/ip/hotspot/ip-binding');
        if (!$listResp->ok()) {
            return false;
        }
        $existing = collect($listResp->json())->first(function ($row) use ($mac) {
            return isset($row['mac-address']) && strcasecmp($row['mac-address'], $mac) === 0;
        });

        if ($existing) {
            $id = $existing['.id'] ?? $existing['id'] ?? null;
            if (!$id) return false;
            $upd = $client->patch($this->baseUrl . '/rest/ip/hotspot/ip-binding/' . urlencode($id), [
                'type' => $type,
                'comment' => $comment,
            ]);
            return $upd->ok();
        }

        $add = $client->post($this->baseUrl . '/rest/ip/hotspot/ip-binding', [
            'mac-address' => $mac,
            'type' => $type,
            'comment' => $comment,
        ]);
        return $add->status() === 201 || $add->ok();
    }

    private function createOrUpdateScheduler(string $name, string $startTimeIso, string $onEventScript): bool
    {
        $client = $this->httpClient();
        // RouterOS /rest scheduler time formats accept start-date + start-time; we'll set 'start-time' only, relying on ISO if supported.
        // Fallback: immediate add and let it run at the given time.
        $listResp = $client->get($this->baseUrl . '/rest/system/scheduler');
        if (!$listResp->ok()) {
            return false;
        }
        $existing = collect($listResp->json())->first(fn($row) => ($row['name'] ?? '') === $name);

        $body = [
            'name' => $name,
            'on-event' => $onEventScript,
            'start-time' => $startTimeIso,
            'policy' => 'read,write,policy,test,sensitive',
            'run-count' => 0,
            'interval' => '0s',
            'disabled' => false,
        ];

        if ($existing) {
            $id = $existing['.id'] ?? $existing['id'] ?? null;
            if (!$id) return false;
            $upd = $client->patch($this->baseUrl . '/rest/system/scheduler/' . urlencode($id), $body);
            return $upd->ok();
        }

        $add = $client->post($this->baseUrl . '/rest/system/scheduler', $body);
        return $add->status() === 201 || $add->ok();
    }
}


