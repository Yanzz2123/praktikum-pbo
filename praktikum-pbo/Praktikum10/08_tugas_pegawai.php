<?php


class Pegawai {
    private $NIP;
    private $nama;
    protected $gajiPokok = 3000000; // Gaji pokok default

    public function __construct($NIP, $nama) {
        $this->NIP = $NIP;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->NIP;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    
    public function hitungGaji() {
        $tunjangan = 500000;
        return $this->gajiPokok + $tunjangan;
    }
}

class PegawaiKontrak extends Pegawai {
    
    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai) {
        echo "NIP : " . $pegawai->getNip() . "<br>";
        echo "Nama : " . $pegawai->getNama() . "<br>";
        echo "Gaji : Rp " . number_format(
            $pegawai->hitungGaji(), 0, ',', '.'
        );
        echo "<hr>";
    }
}

$dataPegawai = [
    new PegawaiTetap("101", "Dewi"),
    new PegawaiKontrak("102", "Fajar"),
    new PegawaiTetap("103", "Gita")
];

$laporan = new LaporanPegawai();

echo "<h1>Laporan Gaji Pegawai</h1>";
foreach ($dataPegawai as $pegawai) {

    $laporan->tampilkan($pegawai);
}

?>