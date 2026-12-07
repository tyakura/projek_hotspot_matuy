<?php

namespace App\Services\Mikrotik;

/**
 * Minimal pure-PHP client for the MikroTik RouterOS API protocol (default port 8728).
 *
 * Implements the length-prefixed word encoding, login handshake, and
 * command execution needed by this project. No external dependency.
 */
class RouterOsClient
{
    /** @var resource|null */
    protected $socket = null;

    protected bool $loggedIn = false;

    public function __construct(
        protected string $host,
        protected int $port = 8728,
        protected float $timeout = 10.0,
    ) {}

    public function __destruct()
    {
        $this->disconnect();
    }

    /**
     * Open a connection and authenticate against the router.
     *
     * @throws MikrotikException
     */
    public function connect(string $username, string $password): void
    {
        $isValid = filter_var($this->host, FILTER_VALIDATE_IP)
            || filter_var($this->host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME);
        if (! $isValid) {
            throw new MikrotikException("Alamat MikroTik tidak valid: {$this->host}");
        }

        $errno = 0;
        $errstr = '';
        $this->socket = @fsockopen($this->host, $this->port, $errno, $errstr, $this->timeout);

        if (! $this->socket) {
            throw new MikrotikException(
                "Tidak dapat terhubung ke MikroTik di {$this->host}:{$this->port} ($errstr). ".
                'Pastikan layanan API aktif dan server dapat menjangkau IP router.'
            );
        }

        stream_set_timeout($this->socket, (int) ceil($this->timeout));

        // RouterOS 6.43+ accepts plain credentials on /login.
        $reply = $this->execRaw(['/login', "=name={$username}", "=password={$password}"]);
        if ($this->extractError($reply) !== null) {
            throw new MikrotikException('Autentikasi API MikroTik gagal. Periksa username/password API.');
        }

        $this->loggedIn = true;
    }

    /**
     * Execute an API sentence and return parsed reply rows.
     *
     * @param  array<int, string>  $words
     * @return array<int, array<string, string>>
     *
     * @throws MikrotikException
     */
    public function exec(array $words): array
    {
        if (! $this->loggedIn) {
            throw new MikrotikException('Klien RouterOS belum terhubung.');
        }

        return $this->execRaw($words);
    }

    /**
     * Execute a sentence, throw when the router answers with a trap.
     *
     * @param  array<int, string>  $words
     * @return array<int, array<string, string>>
     *
     * @throws MikrotikException
     */
    public function execOrThrow(array $words): array
    {
        $reply = $this->exec($words);
        $error = $this->extractError($reply);
        if ($error !== null) {
            throw new MikrotikException("MikroTik menolak perintah: {$error}");
        }

        return $reply;
    }

    /**
     * @param  array<int, string>  $words
     * @return array<int, array<string, string>>
     */
    protected function execRaw(array $words): array
    {
        $this->writeSentence($words);

        $rows = [];
        $current = [];
        $error = null;
        $gotTerminal = false;
        $inTrap = false;

        while (! $gotTerminal) {
            $word = $this->readWord();
            if ($word === null) {
                throw new MikrotikException('Koneksi API MikroTik terputus saat membaca respons.');
            }

            if ($word === '!re') {
                $current = [];
                $inTrap = false;
                continue;
            }

            if ($word === '!done') {
                $current = [];
                $gotTerminal = true;
                // read trailing empty word of the terminal sentence
                $this->readWord();
                continue;
            }

            if ($word === '!trap' || $word === '!fatal') {
                $current = [];
                $inTrap = true;
                continue;
            }

            if ($word === '') {
                // sentence boundary: store what we collected
                if ($current !== []) {
                    $rows[] = $current;
                }
                $current = [];
                if ($inTrap) {
                    // a trap sentence terminates a failed command reply
                    $gotTerminal = true;
                }
                continue;
            }

            if (str_starts_with($word, '=')) {
                $pos = strpos($word, '=', 1);
                if ($pos !== false) {
                    $key = substr($word, 1, $pos - 1);
                    $value = substr($word, $pos + 1);
                    if ($key === 'message' || $key === 'error') {
                        $error = $value;
                    }
                    $current[$key] = $value;
                }
            }
        }

        return $rows;
    }

    /**
     * @param  array<int, array<string, string>>  $reply
     */
    protected function extractError(array $reply): ?string
    {
        foreach ($reply as $sentence) {
            if (isset($sentence['message'])) {
                return $sentence['message'];
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>  $words
     */
    protected function writeSentence(array $words): void
    {
        foreach ($words as $word) {
            $this->writeWord((string) $word);
        }
        $this->writeWord('');
    }

    protected function writeWord(string $word): void
    {
        $len = strlen($word);
        if ($len < 0x80) {
            $header = pack('C', $len);
        } elseif ($len < 0x4000) {
            $header = pack('n', $len | 0x8000);
        } elseif ($len < 0x200000) {
            $header = pack('N', $len | 0xC00000);
        } elseif ($len < 0x10000000) {
            $header = pack('N', $len | 0xE0000000);
        } else {
            $header = chr(0xF0).pack('N', $len);
        }
        $this->write($header.$word);
    }

    protected function write(string $bytes): void
    {
        if (! $this->socket) {
            throw new MikrotikException('Socket API MikroTik tidak tersedia.');
        }
        $total = strlen($bytes);
        $written = 0;
        while ($written < $total) {
            $result = @fwrite($this->socket, substr($bytes, $written));
            if ($result === false || $result === 0) {
                throw new MikrotikException('Gagal mengirim data ke MikroTik.');
            }
            $written += $result;
        }
    }

    protected function readWord(): ?string
    {
        $length = $this->readLength();
        if ($length === null) {
            return null;
        }
        if ($length === 0) {
            return '';
        }

        $data = '';
        $remaining = $length;
        while ($remaining > 0) {
            $chunk = @fread($this->socket, $remaining);
            if ($chunk === false || $chunk === '') {
                return null;
            }
            $data .= $chunk;
            $remaining -= strlen($chunk);
        }

        return $data;
    }

    protected function readLength(): ?int
    {
        $byte = @fread($this->socket, 1);
        if ($byte === false || $byte === '') {
            return null;
        }
        $ord = ord($byte);
        if (($ord & 0x80) === 0) {
            return $ord;
        }
        if (($ord & 0xC0) === 0x80) {
            $second = @fread($this->socket, 1);
            if ($second === false || $second === '') {
                return null;
            }

            return (($ord & ~0xC0) << 8) | ord($second);
        }
        if (($ord & 0xE0) === 0xC0) {
            $rest = @fread($this->socket, 2);
            if ($rest === false || strlen($rest) < 2) {
                return null;
            }

            return (($ord & ~0xE0) << 16) | (ord($rest[0]) << 8) | ord($rest[1]);
        }
        if (($ord & 0xF0) === 0xE0) {
            $rest = @fread($this->socket, 3);
            if ($rest === false || strlen($rest) < 3) {
                return null;
            }

            return (($ord & ~0xF0) << 24) | (ord($rest[0]) << 16) | (ord($rest[1]) << 8) | ord($rest[2]);
        }
        $rest = @fread($this->socket, 4);
        if ($rest === false || strlen($rest) < 4) {
            return null;
        }

        return (ord($rest[0]) << 24) | (ord($rest[1]) << 16) | (ord($rest[2]) << 8) | ord($rest[3]);
    }

    public function disconnect(): void
    {
        if ($this->socket) {
            @fclose($this->socket);
            $this->socket = null;
        }
        $this->loggedIn = false;
    }
}
