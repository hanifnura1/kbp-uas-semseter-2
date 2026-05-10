<?php

require_once 'Model.php';

/**
 * Class RekamMedis
 * 
 * Merepresentasikan entitas Rekam Medis (inti sistem).
 * Mewarisi (extends) class Model.
 * 
 * Konsep OOP: Encapsulation, Inheritance
 */
class RekamMedis extends Model
{
    // ============================================================
    // PROPERTIES (private - encapsulation)
    // ============================================================
    private string $no_rm;
    private string $tgl_rm;
    private string $id_pasien;
    private string $keluhan;
    private string $id_dokter;
    private string $diagnosa;
    private string $obat;

    protected string $tabel = 'tbl_rekammedis';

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
    public function getNoRm(): string     { return $this->no_rm; }
    public function getTglRm(): string    { return $this->tgl_rm; }
    public function getIdPasien(): string { return $this->id_pasien; }
    public function getKeluhan(): string  { return $this->keluhan; }
    public function getIdDokter(): string { return $this->id_dokter; }
    public function getDiagnosa(): string { return $this->diagnosa; }
    public function getObat(): string     { return $this->obat; }

    // ============================================================
    // SETTERS
    // ============================================================
    public function setNoRm(string $no): void       { $this->no_rm = $no; }
    public function setTglRm(string $tgl): void     { $this->tgl_rm = $tgl; }
    public function setIdPasien(string $id): void   { $this->id_pasien = $id; }
    public function setKeluhan(string $k): void     { $this->keluhan = trim(htmlspecialchars($k)); }
    public function setIdDokter(string $id): void   { $this->id_dokter = $id; }
    public function setDiagnosa(string $d): void    { $this->diagnosa = trim(htmlspecialchars($d)); }
    public function setObat(string $o): void        { $this->obat = trim(htmlspecialchars($o)); }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Generate nomor rekam medis otomatis
     * Format: RM-001-DDMMYY
     */
    public function generateNoRM(): string
    {
        $today   = date('dmy');
        $result  = mysqli_query($this->koneksi,
            "SELECT max(no_rm) as maxno FROM tbl_rekammedis WHERE right(no_rm, 6) = '$today'"
        );
        $data    = mysqli_fetch_assoc($result);
        $noRM    = $data['maxno'];
        $noUrut  = ($noRM == null) ? 1 : (int) substr($noRM, 3, 3) + 1;
        return 'RM-' . sprintf('%03d', $noUrut) . '-' . $today;
    }

    /**
     * Simpan rekam medis baru
     */
    public function simpan(): bool
    {
        $sql = "INSERT INTO tbl_rekammedis VALUES (
            '{$this->no_rm}',
            '{$this->tgl_rm}',
            '{$this->id_pasien}',
            '{$this->keluhan}',
            '{$this->id_dokter}',
            '{$this->diagnosa}',
            '{$this->obat}'
        )";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Update data rekam medis
     */
    public function update(): bool
    {
        $sql = "UPDATE tbl_rekammedis SET
            tgl_rm    = '{$this->tgl_rm}',
            id_pasien = '{$this->id_pasien}',
            keluhan   = '{$this->keluhan}',
            id_dokter = '{$this->id_dokter}',
            diagnosa  = '{$this->diagnosa}',
            obat      = '{$this->obat}'
            WHERE no_rm = '{$this->no_rm}'";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Hapus rekam medis berdasarkan no_rm
     */
    public function delete(string $no_rm): bool
    {
        return mysqli_query($this->koneksi, "DELETE FROM tbl_rekammedis WHERE no_rm = '$no_rm'");
    }

    /**
     * Ambil semua rekam medis dengan JOIN pasien & dokter
     */
    public function getAllWithDetail(): array
    {
        $sql = "SELECT *, tbl_pasien.alamat AS alamatpasien 
                FROM tbl_rekammedis 
                INNER JOIN tbl_pasien ON tbl_rekammedis.id_pasien = tbl_pasien.id 
                INNER JOIN tbl_user   ON tbl_rekammedis.id_dokter = tbl_user.userid 
                ORDER BY tgl_rm DESC";
        $result = mysqli_query($this->koneksi, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    /**
     * Ambil satu rekam medis berdasarkan no_rm (dengan detail pasien & dokter)
     */
    public function getByNoRM(string $no_rm): array|null
    {
        $sql = "SELECT *, tbl_pasien.alamat AS alamatpasien 
                FROM tbl_rekammedis 
                INNER JOIN tbl_pasien ON tbl_rekammedis.id_pasien = tbl_pasien.id 
                INNER JOIN tbl_user   ON tbl_rekammedis.id_dokter = tbl_user.userid 
                WHERE no_rm = '$no_rm'";
        $result = mysqli_query($this->koneksi, $sql);
        return mysqli_fetch_assoc($result);
    }

    /**
     * Ambil semua rekam medis milik satu pasien (untuk laporan PDF)
     */
    public function getByPasien(string $id_pasien): array
    {
        $sql = "SELECT * FROM tbl_rekammedis 
                INNER JOIN tbl_user ON tbl_rekammedis.id_dokter = tbl_user.userid 
                WHERE id_pasien = '$id_pasien'";
        $result = mysqli_query($this->koneksi, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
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
}
