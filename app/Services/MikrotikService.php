<?php

namespace App\Services;

use App\Models\HotspotUserRecord;
use App\Services\Mikrotik\MikrotikException;
use App\Services\Mikrotik\RouterOsClient;
use Illuminate\Support\Facades\Config;

/**
 * Gateway antara aplikasi dan router MikroTik.
 *
 * Semua data akun hotspot dan sesi aktif diambil langsung dari router.
 * Aplikasi tidak pernah menggantinya dengan data dummy.
 */
class MikrotikService
{
    protected ?RouterOsClient $client = null;

    protected bool $available = false;

    protected ?string $unavailableReason = null;

    /**
     * @throws MikrotikException
     */
    protected function client(): RouterOsClient
    {
        if ($this->client === null) {
            $client = new RouterOsClient(
                (string) Config::get('mikrotik.host'),
                (int) Config::get('mikrotik.port', 8728),
                (float) Config::get('mikrotik.timeout', 10),
            );
            $client->connect(
                (string) Config::get('mikrotik.username'),
                (string) Config::get('mikrotik.password'),
            );
            $this->client = $client;
        }

        return $this->client;
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    public function unavailableReason(): ?string
    {
        return $this->unavailableReason;
    }

    /**
     * Coba koneksi; untuk ditampilkan pada status integrasi (ADM-08).
     */
    public function checkConnection(): array
    {
        try {
            $this->client();
            $this->available = true;
            $this->unavailableReason = null;

            return ['available' => true, 'message' => null];
        } catch (MikrotikException $e) {
            $this->available = false;
            $this->unavailableReason = $e->getMessage();

            return ['available' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Ambil daftar sesi aktif dari /ip/hotspot/active.
     *
     * @return array<int, array<string, string|int|null>>
     */
    public function getActiveSessions(): array
    {
        $rows = $this->client()->execOrThrow(['/ip/hotspot/active/print']);

        return array_values(array_map(
            fn (array $row) => [
                'id' => $row['.id'] ?? null,
                'user' => $row['user'] ?? '-',
                'address' => $row['address'] ?? '-',
                'mac-address' => $row['mac-address'] ?? '-',
                'uptime' => $row['uptime'] ?? '-',
                'session-time-left' => $row['session-time-left'] ?? null,
                'bytes-in' => isset($row['bytes-in-nice']) ? null : (int) ($row['bytes-in'] ?? 0),
                'bytes-in-nice' => $row['bytes-in-nice'] ?? null,
                'bytes-out' => (int) ($row['bytes-out'] ?? 0),
                'bytes-out-nice' => $row['bytes-out-nice'] ?? null,
                'login-by' => $row['login-by'] ?? '-',
                'comment' => $row['comment'] ?? null,
            ],
            array_filter($rows, fn ($r) => isset($r['.id'])),
        ));
    }

    /**
     * Ambil daftar akun hotspot dari /ip/hotspot/user.
     *
     * @return array<int, array<string, string|int|null>>
     */
    public function getHotspotUsers(): array
    {
        $rows = $this->client()->execOrThrow(['/ip/hotspot/user/print']);

        return array_values(array_map(
            fn (array $row) => [
                'id' => $row['.id'] ?? null,
                'name' => $row['name'] ?? '',
                'profile' => $row['profile'] ?? 'default',
                'uptime' => $row['uptime'] ?? '0s',
                'limit-uptime' => $row['limit-uptime'] ?? null,
                'comment' => $row['comment'] ?? null,
                'disabled' => ($row['disabled'] ?? 'false') === 'true',
            ],
            array_filter($rows, fn ($r) => isset($r['.id'])),
        ));
    }

    /**
     * Buat akun hotspot baru pada router.
     */
    public function createHotspotUser(
        string $username,
        string $password,
        ?string $profile = null,
        ?string $limitUptime = null,
        ?string $comment = null,
    ): array {
        $words = ['/ip/hotspot/user/add', "name={$username}", "password={$password}"];
        if ($profile) {
            $words[] = "profile={$profile}";
        }
        if ($limitUptime) {
            $words[] = "limit-uptime={$limitUptime}";
        }
        if ($comment) {
            $words[] = "comment={$comment}";
        }

        $this->client()->execOrThrow($words);

        // Verifikasi hasil dengan membaca ulang data dari MikroTik.
        return $this->findHotspotUserByName($username)
            ?? throw new MikrotikException("Akun dibuat tetapi tidak ditemukan saat diverifikasi: {$username}");
    }

    /**
     * Cari akun hotspot berdasarkan username.
     *
     * @return array<string, mixed>|null
     */
    public function findHotspotUserByName(string $username): ?array
    {
        foreach ($this->getHotspotUsers() as $user) {
            if ($user['name'] === $username) {
                return $user;
            }
        }

        return null;
    }

    /**
     * Perbarui akun hotspot pada router.
     */
    public function updateHotspotUser(
        string $routerId,
        ?string $password = null,
        ?string $profile = null,
        ?string $limitUptime = null,
        ?string $comment = null,
    ): void {
        $words = ['/ip/hotspot/user/set', ".id={$routerId}"];
        if ($password !== null && $password !== '') {
            $words[] = "password={$password}";
        }
        if ($profile !== null) {
            $words[] = "profile={$profile}";
        }
        if ($limitUptime !== null) {
            $words[] = "limit-uptime={$limitUptime}";
        }
        if ($comment !== null) {
            $words[] = "comment={$comment}";
        }

        $this->client()->execOrThrow($words);
    }

    /**
     * Hapus akun hotspot dari router.
     */
    public function deleteHotspotUser(string $routerId): void
    {
        $this->client()->execOrThrow(['/ip/hotspot/user/remove', ".id={$routerId}"]);
    }

    /**
     * Putuskan sesi aktif (disconnect).
     */
    public function disconnectActiveSession(string $activeId): void
    {
        $this->client()->execOrThrow(['/ip/hotspot/active/remove', ".id={$activeId}"]);
    }

    /**
     * Format bytes RouterOS (angka) menjadi teks mudah dibaca.
     */
    public static function formatBytes(int $bytes): string
    {
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];
        $i = 0;
        $value = (float) $bytes;
        while ($value >= 1024 && $i < count($units) - 1) {
            $value /= 1024;
            $i++;
        }

        return round($value, $i === 0 ? 0 : 2).' '.$units[$i];
    }

    /**
     * Sinkronkan metadata lokal (opsional) dengan hasil dari router.
     */
    public function syncLocalRecord(
        int $adminId,
        string $username,
        ?string $profile,
        ?string $limitUptime,
        string $status = 'synced',
    ): HotspotUserRecord {
        $record = HotspotUserRecord::updateOrCreate(
            ['username' => $username],
            [
                'created_by' => $adminId,
                'profile_name' => $profile,
                'limit_uptime' => $limitUptime,
                'sync_status' => $status,
                'last_synced_at' => now(),
            ],
        );

        return $record;
    }
}
