<?php

require_once 'Model.php';

/**
 * Class Pasien
 * 
 * Merepresentasikan entitas Pasien dalam sistem rekam medis.
 * Mewarisi (extends) class Model sehingga otomatis mendapat
 * method getAll(), getById(), dan delete() dari parent class.
 * 
 * Konsep OOP: Encapsulation, Inheritance
 */
class Pasien extends Model
{
    // ============================================================
    // PROPERTIES (Encapsulation: private, hanya bisa diakses via getter/setter)
    // ============================================================
    private string $id;
    private string $nama;
    private string $tgl_lahir;
    private string $gender;
    private string $telpon;
    private string $alamat;

    // Override property tabel dari parent
    protected string $tabel = 'tbl_pasien';

    // ============================================================
    // CONSTRUCTOR
    // Dipanggil otomatis saat: $pasien = new Pasien($koneksi);
    // Memanggil constructor parent dengan parent::__construct()
    // ============================================================
    public function __construct($koneksi)
    {
        parent::__construct($koneksi);
    }

    // ============================================================
    // GETTERS - method untuk membaca nilai property (private)
    // ============================================================
    public function getId(): string        { return $this->id; }
    public function getNama(): string      { return $this->nama; }
    public function getTglLahir(): string  { return $this->tgl_lahir; }
    public function getGender(): string    { return $this->gender; }
    public function getTelpon(): string    { return $this->telpon; }
    public function getAlamat(): string    { return $this->alamat; }

    // ============================================================
    // SETTERS - method untuk mengisi/mengubah nilai property (private)
    // ============================================================
    public function setId(string $id): void           { $this->id = $id; }
    public function setNama(string $nama): void        { $this->nama = trim(htmlspecialchars($nama)); }
    public function setTglLahir(string $tgl): void     { $this->tgl_lahir = $tgl; }
    public function setGender(string $gender): void    { $this->gender = $gender; }
    public function setTelpon(string $telpon): void    { $this->telpon = trim(htmlspecialchars($telpon)); }
    public function setAlamat(string $alamat): void    { $this->alamat = trim(htmlspecialchars($alamat)); }

    // ============================================================
    // METHODS - logika bisnis class Pasien
    // ============================================================

    /**
     * Simpan pasien baru ke database
     */
    public function simpan(): bool
    {
        $this->id = date('ymdhis'); // auto-generate ID
        $sql = "INSERT INTO tbl_pasien VALUES (
            '{$this->id}',
            '{$this->nama}',
            '{$this->tgl_lahir}',
            '{$this->gender}',
            '{$this->telpon}',
            '{$this->alamat}'
        )";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Update data pasien yang sudah ada
     */
    public function update(): bool
    {
        $sql = "UPDATE tbl_pasien SET
            nama      = '{$this->nama}',
            tgl_lahir = '{$this->tgl_lahir}',
            gender    = '{$this->gender}',
            telpon    = '{$this->telpon}',
            alamat    = '{$this->alamat}'
            WHERE id  = '{$this->id}'";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Override method delete dari parent untuk pakai kolom 'id' pasien
     */
    public function delete(string $id): bool
    {
        return mysqli_query($this->koneksi, "DELETE FROM tbl_pasien WHERE id = '$id'");
    }

    /**
     * Hitung umur berdasarkan tanggal lahir
     */
    public function hitungUmur(string $tgl_lahir): string
    {
        $tglLahir = new DateTime($tgl_lahir);
        $hariIni  = new DateTime('today');
        $umur     = $hariIni->diff($tglLahir)->y;
        return $umur . ' tahun';
    }

    /**
     * Format tanggal dari Y-m-d ke d-m-Y
     */
    public function formatTanggal(string $tgl): string
    {
        $dd = substr($tgl, 8, 2);
        $mm = substr($tgl, 5, 2);
        $yy = substr($tgl, 0, 4);
        return $dd . '-' . $mm . '-' . $yy;
    }

    /**
     * Tampilkan jenis kelamin dalam teks lengkap
     */
    public function getGenderLabel(): string
    {
        return $this->gender === 'P' ? 'Pria' : 'Wanita';
    }
}
