<?php

/**
 * Parent class untuk semua jenis pegawai.
 * Dideklarasikan sebagai abstract class karena tidak boleh ada objek dari class ini secara langsung,
 * dan method hitungGaji() harus diimplementasikan oleh class turunannya.
 */
abstract class Pegawai
{
    private $NIP;
    private $nama;

    /**
     * Constructor untuk class Pegawai.
     */
    public function __construct($NIP, $nama)
    {
        $this->NIP = $NIP;
        $this->nama = $nama;
    }

    /**
     * Setter untuk NIP.
     */
    public function setNIP($NIP)
    {
        $this->NIP = $NIP;
    }

    /**
     * Getter untuk NIP.
     * Method ini final, sehingga tidak bisa di-override oleh class turunan.
     */
    final public function getNIP()
    {
        return $this->NIP;
    }

    /**
     * Setter untuk nama.
     */
    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    /**
     * Getter untuk nama.
     */
    public function getNama()
    {
        return $this->nama;
    }

    /**
     * Method abstract untuk menghitung gaji.
     * Setiap class turunan WAJIB mengimplementasikan method ini.
     */
    abstract public function hitungGaji();
}

/**
 * Class turunan untuk pegawai dengan status tetap.
 * Melakukan overriding pada method hitungGaji().
 */
class PegawaiTetap extends Pegawai
{
    private $gajiPokok;
    private $tunjangan;

    public function __construct($NIP, $nama, $gajiPokok, $tunjangan)
    {
        // Memanggil constructor parent
        parent::__construct($NIP, $nama);
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    /**
     * Implementasi perhitungan gaji untuk pegawai tetap.
     * Gaji = Gaji Pokok + Tunjangan
     */
    public function hitungGaji()
    {
        return $this->gajiPokok + $this->tunjangan;
    }
}

/**
 * Class turunan untuk pegawai dengan status kontrak.
 * Melakukan overriding pada method hitungGaji().
 */
class PegawaiKontrak extends Pegawai
{
    private $upahPerJam;
    private $jumlahJam;

    public function __construct($NIP, $nama, $upahPerJam, $jumlahJam)
    {
        // Memanggil constructor parent
        parent::__construct($NIP, $nama);
        $this->upahPerJam = $upahPerJam;
        $this->jumlahJam = $jumlahJam;
    }

    /**
     * Implementasi perhitungan gaji untuk pegawai kontrak.
     * Gaji = Upah per Jam * Jumlah Jam Kerja
     */
    public function hitungGaji()
    {
        return $this->upahPerJam * $this->jumlahJam;
    }
}

/**
 * Class final untuk membuat laporan.
 * Class ini tidak bisa memiliki turunan.
 */
final class LaporanPegawai
{
    /**
     * Method untuk menampilkan laporan gaji dalam bentuk tabel HTML.
     * Menerima array yang berisi objek-objek Pegawai.
     */
    public function tampilkanLaporan(array $daftarPegawai)
    {
        echo "<h1>Laporan Gaji Pegawai</h1>";
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "<thead>";
        echo "<tr><th>NIP</th><th>Nama</th><th>Status</th><th>Gaji</th></tr>";
        echo "</thead>";
        echo "<tbody>";

        // Looping untuk setiap objek pegawai dalam array (Polymorphism)
        foreach ($daftarPegawai as $pegawai) {
            // Menentukan status pegawai berdasarkan nama class-nya
            $status = get_class($pegawai) === 'PegawaiTetap' ? 'Pegawai Tetap' : 'Pegawai Kontrak';
            
            echo "<tr>";
            echo "<td>" . $pegawai->getNIP() . "</td>";
            echo "<td>" . $pegawai->getNama() . "</td>";
            echo "<td>" . $status . "</td>";
            // Memanggil method hitungGaji() dari masing-masing objek.
            // PHP secara otomatis akan memanggil method yang sesuai (milik PegawaiTetap atau PegawaiKontrak).
            echo "<td>Rp " . number_format($pegawai->hitungGaji(), 0, ',', '.') . "</td>";
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
    }
}

// --- Bagian Eksekusi ---

// 1. Membuat objek dari masing-masing class turunan
$pegawai1 = new PegawaiTetap("P001", "Budi Santoso", 5000000, 1500000);
$pegawai2 = new PegawaiKontrak("K001", "Siti Aminah", 50000, 120); // 50rb/jam, 120 jam
$pegawai3 = new PegawaiTetap("P002", "Joko Susilo", 6000000, 2000000);
$pegawai4 = new PegawaiKontrak("K002", "Dewi Lestari", 65000, 100); // 65rb/jam, 100 jam

// 2. Menyimpan semua objek pegawai ke dalam satu array
$daftarPegawai = [$pegawai1, $pegawai2, $pegawai3, $pegawai4];

// 3. Membuat objek LaporanPegawai dan menampilkan laporan
$laporan = new LaporanPegawai();
$laporan->tampilkanLaporan($daftarPegawai);

?>