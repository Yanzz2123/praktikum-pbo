<?php
declare(strict_types=1);
require_once __DIR__ . '/DataMahasiswa.php';
session_start();

$repo = new DataMahasiswa($_SESSION['mahasiswa'] ?? []);
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
$error = '';
$edit = null;

function aman(string $teks): string {
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');
    $nimLama = trim((string) ($_POST['nim_lama'] ?? ''));
    $nim = trim((string) ($_POST['nim'] ?? ''));
    try {
        if ($aksi === 'hapus') {
            $berhasil = $repo->hapus($nim);
            $pesan    = $berhasil ? 'Data berhasil dihapus.' : 'NIM tidak ditemukan.';

        } elseif ($aksi === 'tambah' || $aksi === 'ubah') {

            $nama        = trim((string) ($_POST['nama'] ?? ''));
            $fakultas    = trim((string) ($_POST['fakultas'] ?? ''));
            $prodi       = trim((string) ($_POST['prodi'] ?? ''));
            $asalSekolah = trim((string) ($_POST['asal_sekolah'] ?? ''));
            $hobi        = trim((string) ($_POST['hobi'] ?? ''));
            $agama       = trim((string) ($_POST['agama'] ?? ''));
            $alamat      = trim((string) ($_POST['alamat'] ?? ''));
            $jenis       = trim((string) ($_POST['jenis'] ?? ''));
            
            $semester    = filter_var($_POST['semester'] ?? null, FILTER_VALIDATE_INT);
            $ukt         = filter_var($_POST['ukt'] ?? null, FILTER_VALIDATE_FLOAT);
            $potongan    = filter_var($_POST['potongan'] ?? null, FILTER_VALIDATE_INT);

            if ($nim === '' || $nama === '' || $fakultas === '' || $prodi === '' || $asalSekolah === '' || $agama === '' || $jenis === '' || $semester === false || $ukt === false || $potongan === null) {
                throw new InvalidArgumentException('Lengkapi semua data wajib.');
            }
            
            $mhs = new Mahasiswa($nim, $nama, $fakultas, $prodi, $asalSekolah, $semester, $hobi, $agama, $alamat, $jenis, $ukt, (int)$potongan);
            
            if ($aksi === 'tambah') {
                $berhasil = $repo->tambah($mhs);
            } else { 
                $berhasil = $repo->ubah($nimLama, $mhs);
            }
            if (!$berhasil) throw new InvalidArgumentException('Operasi gagal: NIM sudah digunakan atau data lama tidak ditemukan.');
            $pesan = $aksi === 'tambah' ? 'Data berhasil ditambahkan.' : 'Data berhasil diubah.';
        } else {
            throw new InvalidArgumentException('Aksi tidak dikenal.');
        }
        $_SESSION['mahasiswa'] = $repo->semua();
        $_SESSION['pesan'] = $pesan;
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

if (isset($_GET['edit'])) $edit = $repo->cari((string) $_GET['edit']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Praktikum PBO - CRUD Mahasiswa</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#f2f6fb;color:#17324d}.wrap{max-width:1100px;margin:30px auto;padding:0 18px}h1{margin-bottom:6px}.sub{color:#61778c}.panel{background:white;border-radius:12px;padding:24px;margin:22px 0;box-shadow:0 4px 18px #1233}.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}label{font-weight:600;font-size:14px}input,select{display:block;width:100%;padding:11px;margin-top:7px;border:1px solid #cbd7e2;border-radius:7px}button,.btn{display:inline-block;border:0;border-radius:7px;padding:10px 15px;background:#195d96;color:white;text-decoration:none;cursor:pointer;font-size:14px}.secondary{background:#6b7886}.danger{background:#b73f45}.alert{padding:12px;border-radius:7px;background:#e5f5e9;margin:15px 0}.error{background:#ffe6e7}.tablewrap{overflow:auto}table{width:100%;border-collapse:collapse;font-size:13px}th,td{text-align:left;border-bottom:1px solid #e3eaf0;padding:11px}th{background:#eaf3fb}td form{display:inline}td .btn,td button{margin:2px}small{color:#61778c}@media(max-width:680px){.grid{grid-template-columns:1fr}}
</style>
</head>
<body><main class="wrap">
    <h1>Data Mahasiswa</h1><p class="sub">Praktikum PBO: class, object, property, method, dan CRUD menggunakan Array di Session.</p>
    <?php if ($pesan): ?><div class="alert"><?= aman($pesan) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= aman($error) ?></div><?php endif; ?>
<section class="panel"><h2><?= $edit ? 'Ubah Data Mahasiswa' : 'Tambah Data Mahasiswa' ?></h2>

<form method="post">
<input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
<input type="hidden" name="nim_lama" value="<?= aman($edit?->getNim() ?? '') ?>">
<div class="grid">

<?php
 $fields = [
    ['nim', 'NIM', $edit?->getNim() ?? ''],
    ['nama', 'Nama', $edit?->getNama() ?? ''],
    ['fakultas', 'Fakultas', $edit?->getFakultas() ?? ''],
    ['prodi', 'Program Studi', $edit?->getProdi() ?? ''],
    ['asal_sekolah', 'Asal Sekolah', $edit?->getAsalSekolah() ?? ''],
    ['semester', 'Semester', (string)($edit?->getSemester() ?? '')],
    ['hobi', 'Hobi', $edit?->getHobi() ?? ''],
    ['agama', 'Agama', $edit?->getAgama() ?? ''],
    ['alamat', 'Alamat', $edit?->getAlamat() ?? ''],
    ['jenis', 'Jenis Mahasiswa', $edit?->getJenis() ?? ''],
    ['ukt', 'UKT', (string)($edit?->getUkt() ?? '')],
    ['potongan', 'Potongan Beasiswa (%)', (string)($edit?->getPotongan() ?? '0')],
];
foreach ($fields as [$name, $label, $value]): ?>

<label id="label-<?= $name ?>">
    <?= aman($label) ?>

    <?php if ($name === 'agama'): ?>
        <select name="agama" required>
            <option value="">-- Pilih Agama --</option>
            <?php
            $daftarAgama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
            foreach ($daftarAgama as $pilihan): ?>
                <option value="<?= aman($pilihan) ?>" <?= $value === $pilihan ? 'selected' : '' ?>><?= aman($pilihan) ?></option>
            <?php endforeach; ?>
        </select>
    <?php elseif ($name === 'jenis'): ?>
        <select name="jenis" id="jenis" required>
            <option value="">-- Pilih Jenis --</option>
            <?php
            $daftarJenis = ['Reguler', 'Beasiswa'];
            foreach ($daftarJenis as $pilihan): ?>
                <option value="<?= aman($pilihan) ?>" <?= $value === $pilihan ? 'selected' : '' ?>><?= aman($pilihan) ?></option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <input
            name="<?= aman($name) ?>"
            value="<?= aman($value) ?>"
            <?php
            switch ($name) {
                case 'semester':
                    echo 'type="number" min="1" max="14"';
                    break;
                case 'ukt':
                    echo 'type="number" min="0" step="50000"';
                    break;
                case 'potongan':
                    echo 'type="number" min="0" max="100"';
                    break;
                default:
                    echo 'type="text"';
            }
            ?>
            <?= !in_array($name, ['hobi', 'potongan']) ? 'required' : '' ?>
            <?= ($edit && $name === 'nim') ? 'readonly' : '' ?>
        >
    <?php endif; ?>
</label>
<?php endforeach; ?>

</div><p><button type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Mahasiswa' ?></button> <?php if ($edit): ?><a class="btn secondary" href="index.php">Batal</a><?php endif; ?></p>
</form>
<script>
const jenisSelect = document.getElementById('jenis');
const potonganLabel = document.getElementById('label-potongan');
const potonganInput = potonganLabel.querySelector('input');

function togglePotongan() {
    if (jenisSelect.value === 'Beasiswa') {
        potonganLabel.style.display = '';
        potonganInput.required = true;
    } else {
        potonganLabel.style.display = 'none';
        potonganInput.required = false;
        potonganInput.value = 0;
    }
}
jenisSelect.addEventListener('change', togglePotongan);
document.addEventListener('DOMContentLoaded', togglePotongan);
</script>
</section>
<section class="panel"><h2>Daftar Mahasiswa (<?= count($repo->semua()) ?>)</h2>
<div class="tablewrap">
    <table>
       <thead>
       <tr>
       <th>NIM</th>
       <th>Nama</th>
       <th>Prodi</th>
       <th>Semester</th>
       <th>Jenis</th>
       <th>UKT</th>
       <th>Potongan</th>
       <th>Biaya Akhir</th>
       <th>Aksi</th>
       </tr>
    </thead>
  <tbody>
<?php foreach ($repo->semua() as $m): ?>
<tr>
    <td><?= aman($m->getNim()) ?></td>
    <td><?= aman($m->getNama()) ?></td>
    <td><?= aman($m->getProdi()) ?></td>
    <td><?= $m->getSemester() ?></td>
    <td><?= aman($m->getJenis()) ?></td>
    <td>Rp <?= number_format($m->getUkt(), 0, ',', '.') ?></td>
    <td><?= $m->getJenis() === 'Beasiswa' ? $m->getPotongan() . '%' : '-' ?></td>
    <td>Rp <?= number_format($m->getBiayaAkhir(), 0, ',', '.') ?></td>
    
    <td><a class="btn" href="?edit=<?= urlencode($m->getNim()) ?>">Edit</a>
     <form method="post" onsubmit="return confirm('Hapus data mahasiswa ini?')">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="nim" value="<?= aman($m->getNim()) ?>">
        <button class="danger" type="submit">Hapus</button>
    </form>
</td>
</tr>
<?php endforeach; ?>
    