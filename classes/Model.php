<?php

/**
 * Class Model
 * 
 * Class induk (parent) yang menjadi dasar semua class model.
 * Menyimpan koneksi database dan menyediakan method dasar
 * yang bisa digunakan (diwarisi) oleh semua class turunan.
 * 
 * Konsep OOP: Encapsulation, Inheritance
 */
class Model
{
    // Property (encapsulation: protected agar hanya bisa diakses class ini & turunannya)
    protected $koneksi;
    protected string $tabel = '';

    // Constructor: otomatis dipanggil saat object dibuat
    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    /**
     * Ambil semua data dari tabel
     */
    public function getAll(): array
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM {$this->tabel}");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    /**
     * Ambil satu data berdasarkan ID
     */
    public function getById(string $id): array|null
    {
        $result = mysqli_query($this->koneksi, "SELECT * FROM {$this->tabel} WHERE id = '$id'");
        return mysqli_fetch_assoc($result);
    }

    /**
     * Hapus data berdasarkan ID
     */
    public function delete(string $id): bool
    {
        return mysqli_query($this->koneksi, "DELETE FROM {$this->tabel} WHERE id = '$id'");
    }
}
