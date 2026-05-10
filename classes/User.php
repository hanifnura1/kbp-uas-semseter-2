<?php

require_once 'Model.php';

/**
 * Class User
 * 
 * Merepresentasikan entitas User (Admin, Petugas, Dokter) dalam sistem.
 * Mewarisi (extends) class Model.
 * 
 * Konsep OOP: Encapsulation, Inheritance
 */
class User extends Model
{
    // ============================================================
    // PROPERTIES (private - encapsulation)
    // ============================================================
    private int    $userid;
    private string $username;
    private string $fullname;
    private string $password;
    private int    $jabatan;
    private string $alamat;
    private string $gambar;

    // Konstanta jabatan
    const JABATAN_ADMIN   = 1;
    const JABATAN_PETUGAS = 2;
    const JABATAN_DOKTER  = 3;

    protected string $tabel = 'tbl_user';

    // ============================================================
    // CONSTRUCTOR
    // ============================================================
    public function __construct($koneksi)
    {
        parent::__construct($koneksi);
    }

    // ============================================================
    // GETTERS
    // ============================================================
    public function getUserid(): int      { return $this->userid; }
    public function getUsername(): string { return $this->username; }
    public function getFullname(): string { return $this->fullname; }
    public function getJabatan(): int     { return $this->jabatan; }
    public function getAlamat(): string   { return $this->alamat; }
    public function getGambar(): string   { return $this->gambar; }

    // ============================================================
    // SETTERS
    // ============================================================
    public function setUserid(int $id): void         { $this->userid = $id; }
    public function setUsername(string $u): void      { $this->username = trim(htmlspecialchars($u)); }
    public function setFullname(string $n): void      { $this->fullname = trim(htmlspecialchars($n)); }
    public function setPassword(string $p): void      { $this->password = $p; } // raw, di-hash di method simpan
    public function setJabatan(int $j): void          { $this->jabatan = $j; }
    public function setAlamat(string $a): void        { $this->alamat = trim(htmlspecialchars($a)); }
    public function setGambar(string $g): void        { $this->gambar = $g; }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Cek apakah username sudah terpakai
     */
    public function isUsernameTaken(string $username): bool
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
        return mysqli_num_rows($result) > 0;
    }

    /**
     * Simpan user baru (password di-hash otomatis)
     */
    public function simpan(): bool
    {
        $passHash = password_hash($this->password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO tbl_user VALUES (
            null,
            '{$this->username}',
            '{$this->fullname}',
            '$passHash',
            '{$this->jabatan}',
            '{$this->alamat}',
            '{$this->gambar}'
        )";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Update data user (tanpa password)
     */
    public function update(): bool
    {
        $sql = "UPDATE tbl_user SET
            username = '{$this->username}',
            fullname = '{$this->fullname}',
            jabatan  = '{$this->jabatan}',
            alamat   = '{$this->alamat}',
            gambar   = '{$this->gambar}'
            WHERE userid = {$this->userid}";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Ganti password user
     */
    public function gantiPassword(string $passwordBaru): bool
    {
        $passHash = password_hash($passwordBaru, PASSWORD_DEFAULT);
        $sql = "UPDATE tbl_user SET password = '$passHash' WHERE username = '{$this->username}'";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Verifikasi password untuk login
     */
    public function verifyPassword(string $inputPassword, string $hashedPassword): bool
    {
        return password_verify($inputPassword, $hashedPassword);
    }

    /**
     * Ambil data user berdasarkan username
     */
    public function getByUsername(string $username): array|null
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
        return mysqli_fetch_assoc($result);
    }

    /**
     * Ambil data user berdasarkan ID
     */
    public function getById(string $id): array|null
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM tbl_user WHERE userid = $id");
        return mysqli_fetch_assoc($result);
    }

    /**
     * Hapus user berdasarkan ID
     */
    public function delete(string $id): bool
    {
        return mysqli_query($this->koneksi, "DELETE FROM tbl_user WHERE userid = $id");
    }

    /**
     * Ambil semua dokter (jabatan = 3)
     */
    public function getAllDokter(): array
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM tbl_user WHERE jabatan = " . self::JABATAN_DOKTER);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    /**
     * Tampilkan nama jabatan dalam teks
     */
    public function getJabatanLabel(int $jabatan): string
    {
        return match($jabatan) {
            self::JABATAN_ADMIN   => 'Administrator',
            self::JABATAN_PETUGAS => 'Petugas',
            self::JABATAN_DOKTER  => 'Dokter',
            default               => 'Unknown'
        };
    }
}
