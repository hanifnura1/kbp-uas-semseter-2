<?php

require_once 'Model.php';

/**
 * Class Obat
 * 
 * Merepresentasikan entitas Obat dalam sistem rekam medis.
 * Mewarisi (extends) class Model.
 * 
 * Konsep OOP: Encapsulation, Inheritance
 */
class Obat extends Model
{
    // ============================================================
    // PROPERTIES (private - encapsulation)
    // ============================================================
    private int    $id;
    private string $nama;
    private string $kegunaan;

    protected string $tabel = 'tbl_obat';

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
    public function getId(): int        { return $this->id; }
    public function getNama(): string   { return $this->nama; }
    public function getKegunaan(): string { return $this->kegunaan; }

    // ============================================================
    // SETTERS
    // ============================================================
    public function setId(int $id): void             { $this->id = $id; }
    public function setNama(string $nama): void       { $this->nama = trim(htmlspecialchars($nama)); }
    public function setKegunaan(string $kegunaan): void { $this->kegunaan = trim(htmlspecialchars($kegunaan)); }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Simpan obat baru ke database
     */
    public function simpan(): bool
    {
        $sql = "INSERT INTO tbl_obat VALUES (null, '{$this->nama}', '{$this->kegunaan}')";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Update data obat
     */
    public function update(): bool
    {
        $sql = "UPDATE tbl_obat SET
            nama     = '{$this->nama}',
            kegunaan = '{$this->kegunaan}'
            WHERE id = {$this->id}";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Hapus obat berdasarkan ID
     */
    public function delete(string $id): bool
    {
        return mysqli_query($this->koneksi, "DELETE FROM tbl_obat WHERE id = $id");
    }

    /**
     * Ambil data obat berdasarkan ID
     */
    public function getById(string $id): array|null
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM tbl_obat WHERE id = '$id'");
        return mysqli_fetch_assoc($result);
    }

    /**
     * Ambil semua nama obat (untuk autocomplete tokenfield)
     */
    public function getAllNama(): array
    {
        $result = mysqli_query($this->koneksi, "SELECT nama FROM tbl_obat");
        $daftar = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $daftar[] = $row['nama'];
        }
        return $daftar;
    }
}
