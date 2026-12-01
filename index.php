<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php'; // koneksi ke PostgreSQL

// ===============================
// Bagian 1: Fungsi bantu
// ===============================
$pesan = '';   // semua pesan sukses/gagal dikumpulkan di sini

function h($t)      { return htmlspecialchars((string)$t, ENT_QUOTES); }
function rp($x)     { return 'Rp' . number_format((float)$x, 0, ',', '.'); }
function ok($t)     { return "<div class='alert alert-ok'>✅ " . $t . "</div>"; }
function gagal($t)  { return "<div class='alert alert-err'>⚠️ " . $t . "</div>"; }

// Ambil banyak baris (array kosong jika tidak ada hasil)
function ambil_semua($conn, $sql, $params = array()) {
    $r = @pg_query_params($conn, $sql, $params);
    if (!$r) { return array(); }
    $data = pg_fetch_all($r);
    return $data ? $data : array();
}

// Ambil satu baris (false/null jika tidak ada)
function ambil_satu($conn, $sql, $params = array()) {
    $r = @pg_query_params($conn, $sql, $params);
    return $r ? pg_fetch_assoc($r) : null;
}

// Aturan Fase 1: total pembayaran tidak boleh melebihi total tagihan pesanan
function cek_pembayaran($conn, $pesanan_id, $jumlah, $kecuali_id = 0) {
    $t = ambil_satu($conn,
        "SELECT COALESCE(SUM(jumlah * harga_satuan), 0) AS total
         FROM detail_pesanan WHERE pesanan_id = $1", array($pesanan_id));
    $b = ambil_satu($conn,
        "SELECT COALESCE(SUM(jumlah_bayar), 0) AS total
         FROM pembayaran WHERE pesanan_id = $1 AND pembayaran_id <> $2",
        array($pesanan_id, $kecuali_id));
    return round((float)$b['total'] + (float)$jumlah, 2) <= round((float)$t['total'], 2);
}

$daftar_kategori = array('Makanan', 'Minuman', 'Merchandise');
$daftar_status   = array('diajukan', 'dikonfirmasi', 'dikirim', 'selesai');

// Cek apakah tabel proyek ada di database yang sedang dipakai
$cek_tabel = ambil_satu($conn, "SELECT to_regclass('umkm_mitra') AS t");
$tabel_ada = ($cek_tabel && $cek_tabel['t'] !== null);
$nama_db   = pg_dbname($conn);

// ===============================
// Bagian 2: Logika CRUD
// ===============================

// ---------- 1. UMKM MITRA ----------
// Create
if (isset($_POST['tambah_umkm'])) {
    $nama     = trim($_POST['nama_usaha'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $telp     = trim($_POST['no_telp'] ?? '');
    $kategori = $_POST['kategori_usaha'] ?? '';

    if ($nama && $alamat && $telp && in_array($kategori, $daftar_kategori)) {
        $query  = "INSERT INTO umkm_mitra (nama_usaha, alamat, no_telp, kategori_usaha)
                   VALUES ($1, $2, $3, $4)";
        $result = @pg_query_params($conn, $query, array($nama, $alamat, $telp, $kategori));
        $pesan .= $result ? ok("UMKM berhasil ditambahkan!")
                          : gagal("Gagal menambahkan UMKM: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input UMKM tidak valid. Pastikan semua kolom terisi.");
    }
}
// Update
if (isset($_POST['update_umkm'])) {
    $id       = $_POST['umkm_id'] ?? '';
    $nama     = trim($_POST['nama_usaha'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $telp     = trim($_POST['no_telp'] ?? '');
    $kategori = $_POST['kategori_usaha'] ?? '';

    if (ctype_digit($id) && $nama && $alamat && $telp && in_array($kategori, $daftar_kategori)) {
        $query  = "UPDATE umkm_mitra
                   SET nama_usaha = $1, alamat = $2, no_telp = $3, kategori_usaha = $4
                   WHERE umkm_id = $5";
        $result = @pg_query_params($conn, $query, array($nama, $alamat, $telp, $kategori, $id));
        $pesan .= $result ? ok("Data UMKM berhasil diperbarui!")
                          : gagal("Gagal memperbarui UMKM: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input UMKM tidak valid. Pastikan semua kolom terisi.");
    }
}
// Delete
if (isset($_GET['hapus_umkm']) && ctype_digit($_GET['hapus_umkm'])) {
    $result = @pg_query_params($conn, "DELETE FROM umkm_mitra WHERE umkm_id = $1",
                               array($_GET['hapus_umkm']));
    $pesan .= $result ? ok("UMKM berhasil dihapus.")
                      : gagal("Gagal menghapus UMKM: " . h(pg_last_error($conn)));
}
// Ambil data untuk form edit
$edit_umkm = null;
if (isset($_GET['edit_umkm']) && ctype_digit($_GET['edit_umkm'])) {
    $edit_umkm = ambil_satu($conn, "SELECT * FROM umkm_mitra WHERE umkm_id = $1",
                            array($_GET['edit_umkm']));
}

// ---------- 2. PRODUK ----------
// Create
if (isset($_POST['tambah_produk'])) {
    $umkm_id = $_POST['umkm_id'] ?? '';
    $kode    = trim($_POST['kode_produk'] ?? '');
    $nama    = trim($_POST['nama_produk'] ?? '');
    $satuan  = trim($_POST['satuan'] ?? '');
    $stok    = $_POST['stok'] ?? '';
    $stokmin = $_POST['stok_minimum'] ?? '';

    if (ctype_digit($umkm_id) && $kode && $nama && $satuan && ctype_digit($stok) && ctype_digit($stokmin)) {
        $query  = "INSERT INTO produk (umkm_id, kode_produk, nama_produk, satuan, stok, stok_minimum)
                   VALUES ($1, $2, $3, $4, $5, $6)";
        $result = @pg_query_params($conn, $query, array($umkm_id, $kode, $nama, $satuan, $stok, $stokmin));
        $pesan .= $result ? ok("Produk berhasil ditambahkan!")
                          : gagal("Gagal menambahkan produk: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input produk tidak valid. Pastikan semua kolom terisi dan stok ≥ 0.");
    }
}
// Update
if (isset($_POST['update_produk'])) {
    $id      = $_POST['produk_id'] ?? '';
    $nama    = trim($_POST['nama_produk'] ?? '');
    $satuan  = trim($_POST['satuan'] ?? '');
    $stok    = $_POST['stok'] ?? '';
    $stokmin = $_POST['stok_minimum'] ?? '';

    if (ctype_digit($id) && $nama && $satuan && ctype_digit($stok) && ctype_digit($stokmin)) {
        $query  = "UPDATE produk
                   SET nama_produk = $1, satuan = $2, stok = $3, stok_minimum = $4
                   WHERE produk_id = $5";
        $result = @pg_query_params($conn, $query, array($nama, $satuan, $stok, $stokmin, $id));
        $pesan .= $result ? ok("Data produk berhasil diperbarui!")
                          : gagal("Gagal memperbarui produk: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input produk tidak valid. Pastikan semua kolom terisi dan stok ≥ 0.");
    }
}
// Delete
if (isset($_GET['hapus_produk']) && ctype_digit($_GET['hapus_produk'])) {
    $result = @pg_query_params($conn, "DELETE FROM produk WHERE produk_id = $1",
                               array($_GET['hapus_produk']));
    $pesan .= $result ? ok("Produk berhasil dihapus.")
                      : gagal("Gagal menghapus produk: " . h(pg_last_error($conn)));
}
$edit_produk = null;
if (isset($_GET['edit_produk']) && ctype_digit($_GET['edit_produk'])) {
    $edit_produk = ambil_satu($conn, "SELECT * FROM produk WHERE produk_id = $1",
                              array($_GET['edit_produk']));
}

// ---------- 3. PESANAN ----------
// Create (pesanan baru selalu berstatus 'diajukan')
if (isset($_POST['tambah_pesanan'])) {
    $kegiatan_id = $_POST['kegiatan_id'] ?? '';
    $no_pesanan  = trim($_POST['no_pesanan'] ?? '');
    $tanggal     = $_POST['tanggal_pesanan'] ?? '';

    if (ctype_digit($kegiatan_id) && $no_pesanan && $tanggal) {
        $query  = "INSERT INTO pesanan (kegiatan_id, no_pesanan, tanggal_pesanan, status_pesanan)
                   VALUES ($1, $2, $3, 'diajukan')";
        $result = @pg_query_params($conn, $query, array($kegiatan_id, $no_pesanan, $tanggal));
        $pesan .= $result ? ok("Pesanan berhasil ditambahkan!")
                          : gagal("Gagal menambahkan pesanan: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input pesanan tidak valid. Pastikan semua kolom terisi.");
    }
}
// Update status (alur: diajukan -> dikonfirmasi -> dikirim -> selesai)
if (isset($_POST['update_pesanan'])) {
    $id   = $_POST['pesanan_id'] ?? '';
    $baru = $_POST['status_pesanan'] ?? '';

    if (ctype_digit($id) && in_array($baru, $daftar_status)) {
        $lama = ambil_satu($conn, "SELECT status_pesanan FROM pesanan WHERE pesanan_id = $1", array($id));
        if ($lama) {
            $selisih = array_search($baru, $daftar_status) - array_search($lama['status_pesanan'], $daftar_status);
            if ($selisih == 0 || $selisih == 1) {
                $result = @pg_query_params($conn,
                    "UPDATE pesanan SET status_pesanan = $1 WHERE pesanan_id = $2", array($baru, $id));
                $pesan .= $result ? ok("Status pesanan berhasil diperbarui!")
                                  : gagal("Gagal memperbarui status: " . h(pg_last_error($conn)));
            } else {
                $pesan .= gagal("Status harus berurutan: diajukan → dikonfirmasi → dikirim → selesai.");
            }
        }
    } else {
        $pesan .= gagal("Status pesanan tidak valid.");
    }
}
// Delete (rincian pesanan ikut terhapus karena ON DELETE CASCADE)
if (isset($_GET['hapus_pesanan']) && ctype_digit($_GET['hapus_pesanan'])) {
    $result = @pg_query_params($conn, "DELETE FROM pesanan WHERE pesanan_id = $1",
                               array($_GET['hapus_pesanan']));
    $pesan .= $result ? ok("Pesanan (beserta rinciannya) berhasil dihapus.")
                      : gagal("Gagal menghapus pesanan: " . h(pg_last_error($conn)));
}
$edit_pesanan = null;
if (isset($_GET['edit_pesanan']) && ctype_digit($_GET['edit_pesanan'])) {
    $edit_pesanan = ambil_satu($conn, "SELECT * FROM pesanan WHERE pesanan_id = $1",
                               array($_GET['edit_pesanan']));
}

// ---------- 4. DETAIL PESANAN ----------
// Create
if (isset($_POST['tambah_detail'])) {
    $pesanan_id = $_POST['pesanan_id'] ?? '';
    $paket_id   = $_POST['paket_id'] ?? '';
    $jumlah     = $_POST['jumlah'] ?? '';
    $harga      = $_POST['harga_satuan'] ?? '';
    $dasar      = $_POST['harga_dasar_satuan'] ?? '';

    if (ctype_digit($pesanan_id) && ctype_digit($paket_id) && ctype_digit($jumlah) && $jumlah > 0
        && is_numeric($harga) && is_numeric($dasar) && $dasar > 0 && $harga >= $dasar) {
        $query  = "INSERT INTO detail_pesanan (pesanan_id, paket_id, jumlah, harga_satuan, harga_dasar_satuan)
                   VALUES ($1, $2, $3, $4, $5)";
        $result = @pg_query_params($conn, $query, array($pesanan_id, $paket_id, $jumlah, $harga, $dasar));
        $pesan .= $result ? ok("Item pesanan berhasil ditambahkan!")
                          : gagal("Gagal menambahkan item: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input item tidak valid. Jumlah > 0, harga dasar > 0, dan harga satuan ≥ harga dasar.");
    }
}
// Update (qty dan harga)
if (isset($_POST['update_detail'])) {
    $pesanan_id = $_POST['pesanan_id'] ?? '';
    $paket_id   = $_POST['paket_id'] ?? '';
    $jumlah     = $_POST['jumlah'] ?? '';
    $harga      = $_POST['harga_satuan'] ?? '';
    $dasar      = $_POST['harga_dasar_satuan'] ?? '';

    if (ctype_digit($pesanan_id) && ctype_digit($paket_id) && ctype_digit($jumlah) && $jumlah > 0
        && is_numeric($harga) && is_numeric($dasar) && $dasar > 0 && $harga >= $dasar) {
        $query  = "UPDATE detail_pesanan
                   SET jumlah = $1, harga_satuan = $2, harga_dasar_satuan = $3
                   WHERE pesanan_id = $4 AND paket_id = $5";
        $result = @pg_query_params($conn, $query, array($jumlah, $harga, $dasar, $pesanan_id, $paket_id));
        $pesan .= $result ? ok("Item pesanan berhasil diperbarui!")
                          : gagal("Gagal memperbarui item: " . h(pg_last_error($conn)));
    } else {
        $pesan .= gagal("Input item tidak valid. Jumlah > 0, harga dasar > 0, dan harga satuan ≥ harga dasar.");
    }
}
// Delete (kunci gabungan: pesanan_id + paket_id)
if (isset($_GET['hapus_detail_pesanan']) && isset($_GET['hapus_detail_paket'])
    && ctype_digit($_GET['hapus_detail_pesanan']) && ctype_digit($_GET['hapus_detail_paket'])) {
    $result = @pg_query_params($conn,
        "DELETE FROM detail_pesanan WHERE pesanan_id = $1 AND paket_id = $2",
        array($_GET['hapus_detail_pesanan'], $_GET['hapus_detail_paket']));
    $pesan .= $result ? ok("Item pesanan berhasil dihapus.")
                      : gagal("Gagal menghapus item: " . h(pg_last_error($conn)));
}
$edit_detail = null;
if (isset($_GET['edit_detail_pesanan']) && isset($_GET['edit_detail_paket'])
    && ctype_digit($_GET['edit_detail_pesanan']) && ctype_digit($_GET['edit_detail_paket'])) {
    $edit_detail = ambil_satu($conn,
        "SELECT * FROM detail_pesanan WHERE pesanan_id = $1 AND paket_id = $2",
        array($_GET['edit_detail_pesanan'], $_GET['edit_detail_paket']));
}

// ---------- 5. PEMBAYARAN ----------
// Create
if (isset($_POST['tambah_pembayaran'])) {
    $pesanan_id = $_POST['pesanan_id'] ?? '';
    $no_bayar   = trim($_POST['no_pembayaran'] ?? '');
    $tanggal    = $_POST['tanggal_bayar'] ?? '';
    $jumlah     = $_POST['jumlah_bayar'] ?? '';

    if (ctype_digit($pesanan_id) && $no_bayar && $tanggal && is_numeric($jumlah) && $jumlah > 0) {
        if (cek_pembayaran($conn, $pesanan_id, $jumlah)) {
            $query  = "INSERT INTO pembayaran (pesanan_id, no_pembayaran, tanggal_bayar, jumlah_bayar)
                       VALUES ($1, $2, $3, $4)";
            $result = @pg_query_params($conn, $query, array($pesanan_id, $no_bayar, $tanggal, $jumlah));
            $pesan .= $result ? ok("Pembayaran berhasil dicatat!")
                              : gagal("Gagal mencatat pembayaran: " . h(pg_last_error($conn)));
        } else {
            $pesan .= gagal("Pembayaran ditolak: total pembayaran melebihi total tagihan pesanan.");
        }
    } else {
        $pesan .= gagal("Input pembayaran tidak valid. Pastikan semua kolom terisi dan jumlah > 0.");
    }
}
// Update
if (isset($_POST['update_pembayaran'])) {
    $id         = $_POST['pembayaran_id'] ?? '';
    $pesanan_id = $_POST['pesanan_id'] ?? '';
    $tanggal    = $_POST['tanggal_bayar'] ?? '';
    $jumlah     = $_POST['jumlah_bayar'] ?? '';

    if (ctype_digit($id) && ctype_digit($pesanan_id) && $tanggal && is_numeric($jumlah) && $jumlah > 0) {
        if (cek_pembayaran($conn, $pesanan_id, $jumlah, $id)) {
            $query  = "UPDATE pembayaran SET tanggal_bayar = $1, jumlah_bayar = $2 WHERE pembayaran_id = $3";
            $result = @pg_query_params($conn, $query, array($tanggal, $jumlah, $id));
            $pesan .= $result ? ok("Pembayaran berhasil diperbarui!")
                              : gagal("Gagal memperbarui pembayaran: " . h(pg_last_error($conn)));
        } else {
            $pesan .= gagal("Perubahan ditolak: total pembayaran melebihi total tagihan pesanan.");
        }
    } else {
        $pesan .= gagal("Input pembayaran tidak valid. Pastikan semua kolom terisi dan jumlah > 0.");
    }
}
// Delete
if (isset($_GET['hapus_pembayaran']) && ctype_digit($_GET['hapus_pembayaran'])) {
    $result = @pg_query_params($conn, "DELETE FROM pembayaran WHERE pembayaran_id = $1",
                               array($_GET['hapus_pembayaran']));
    $pesan .= $result ? ok("Pembayaran berhasil dihapus.")
                      : gagal("Gagal menghapus pembayaran: " . h(pg_last_error($conn)));
}
$edit_pembayaran = null;
if (isset($_GET['edit_pembayaran']) && ctype_digit($_GET['edit_pembayaran'])) {
    $edit_pembayaran = ambil_satu($conn, "SELECT * FROM pembayaran WHERE pembayaran_id = $1",
                                  array($_GET['edit_pembayaran']));
}

// ---------- Ambil data untuk ditampilkan (setelah semua proses selesai) ----------
$daftar_umkm = ambil_semua($conn, "SELECT * FROM umkm_mitra ORDER BY umkm_id");

$daftar_produk = ambil_semua($conn,
    "SELECT p.produk_id, p.kode_produk, p.nama_produk, u.nama_usaha, p.satuan, p.stok, p.stok_minimum
     FROM produk p JOIN umkm_mitra u ON p.umkm_id = u.umkm_id
     ORDER BY p.produk_id");

$daftar_kegiatan = ambil_semua($conn,
    "SELECT k.kegiatan_id, k.nama_kegiatan, o.nama_organisasi
     FROM kegiatan k JOIN organisasi_mahasiswa o ON k.organisasi_id = o.organisasi_id
     ORDER BY k.nama_kegiatan");

$daftar_pesanan = ambil_semua($conn,
    "SELECT ps.pesanan_id, ps.no_pesanan, k.nama_kegiatan, ps.tanggal_pesanan, ps.status_pesanan
     FROM pesanan ps JOIN kegiatan k ON ps.kegiatan_id = k.kegiatan_id
     ORDER BY ps.pesanan_id");

$daftar_paket = ambil_semua($conn,
    "SELECT paket_id, kode_paket, nama_paket, harga_jual FROM paket_dana_usaha ORDER BY kode_paket");

$daftar_detail = ambil_semua($conn,
    "SELECT d.pesanan_id, d.paket_id, ps.no_pesanan, pk.kode_paket, pk.nama_paket,
            d.jumlah, d.harga_satuan, d.harga_dasar_satuan
     FROM detail_pesanan d
     JOIN pesanan ps ON d.pesanan_id = ps.pesanan_id
     JOIN paket_dana_usaha pk ON d.paket_id = pk.paket_id
     ORDER BY ps.no_pesanan, pk.kode_paket");

$daftar_pembayaran = ambil_semua($conn,
    "SELECT pb.pembayaran_id, pb.pesanan_id, ps.no_pesanan, pb.no_pembayaran,
            pb.tanggal_bayar, pb.jumlah_bayar
     FROM pembayaran pb JOIN pesanan ps ON pb.pesanan_id = ps.pesanan_id
     ORDER BY pb.pembayaran_id");

$rekap = ambil_semua($conn,
    "SELECT ps.no_pesanan, ps.status_pesanan,
            (SELECT COALESCE(SUM(d.jumlah * d.harga_satuan), 0)
             FROM detail_pesanan d WHERE d.pesanan_id = ps.pesanan_id) AS total_tagihan,
            (SELECT COALESCE(SUM(pb.jumlah_bayar), 0)
             FROM pembayaran pb WHERE pb.pesanan_id = ps.pesanan_id) AS total_bayar
     FROM pesanan ps
     ORDER BY ps.no_pesanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Danus UMKM - Sidebar</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --pola: url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20width%3D%27270%27%20height%3D%27270%27%3E%3Cg%20font-size%3D%2734%27%20opacity%3D%270.5%27%3E%3Ctext%20x%3D%2720%27%20y%3D%2762%27%3E%26%23x1F354%3B%3C/text%3E%3Ctext%20x%3D%27150%27%20y%3D%2744%27%3E%26%23x1F35C%3B%3C/text%3E%3Ctext%20x%3D%2788%27%20y%3D%27138%27%3E%26%23x1F964%3B%3C/text%3E%3Ctext%20x%3D%27196%27%20y%3D%27176%27%3E%26%23x1F370%3B%3C/text%3E%3Ctext%20x%3D%2728%27%20y%3D%27214%27%3E%26%23x1F369%3B%3C/text%3E%3Ctext%20x%3D%27128%27%20y%3D%27238%27%3E%26%23x1F359%3B%3C/text%3E%3Ctext%20x%3D%27222%27%20y%3D%2796%27%3E%26%23x1F355%3B%3C/text%3E%3Ctext%20x%3D%2780%27%20y%3D%27250%27%3E%26%23x1F9C1%3B%3C/text%3E%3C/g%3E%3C/svg%3E");
  --s50:#f0f9ff; --s100:#e0f2fe; --s200:#bae6fd; --s300:#7dd3fc; --s400:#38bdf8;
  --s500:#0ea5e9; --s600:#0284c7; --s700:#0369a1; --s900:#0c4a6e;
  --teks:#3b4a63; --abu:#8093ad;
}
* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  margin: 0; min-height: 100vh; color: var(--teks);
  font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
  background-color: #e6f5ff;
  /* lapisan atas: pola makanan, tengah: kabut biru muda, bawah: foto (opsional) */
  background-image: var(--pola), linear-gradient(rgba(228,245,255,.90), rgba(236,248,255,.94)), url('latar-makanan.jpg');
  background-size: 270px 270px, cover, cover;
  background-repeat: repeat, no-repeat, no-repeat;
  background-attachment: fixed, fixed, fixed;
  background-position: 0 0, center, center;
}
.card h2, .blok h2 { margin: 0 0 18px; font-size: 1.2rem; font-weight: 600; color: var(--s700); display: flex; align-items: center; gap: 10px; }
.card h2::after, .blok h2::after { content: ''; flex: 1; height: 3px; border-radius: 3px; background: linear-gradient(90deg, var(--s200), transparent); }
.card h3, .blok h3 { margin: 16px 0 10px; font-size: .76rem; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; color: var(--s500); }
.form-row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; align-items: center; }
input, select {
  padding: 10px 14px; min-width: 150px; font: inherit; font-size: .9rem; color: var(--teks);
  background: var(--s50); border: 1.5px solid var(--s200); border-radius: 14px; transition: .2s;
}
input:focus, select:focus { outline: none; background: #fff; border-color: var(--s400); box-shadow: 0 0 0 4px rgba(56,189,248,.22); }
button {
  padding: 10px 26px; border: 0; border-radius: 999px; cursor: pointer; font: inherit; font-weight: 600; font-size: .9rem; color: #fff;
  background: linear-gradient(135deg, var(--s400), var(--s500)); box-shadow: 0 8px 18px -4px rgba(14,165,233,.55); transition: .2s;
}
button:hover { filter: brightness(1.06); }
.edit-box { background: linear-gradient(135deg, #f0f9ff, #e6f6ff); border: 1.5px dashed var(--s300); border-radius: 20px; padding: 14px 18px; margin: 14px 0 18px; }
.edit-box h3 { margin-top: 0; }
.tabel-wrap { overflow-x: auto; background: #fff; border: 1px solid #d9eefc; border-radius: 20px; }
table { border-collapse: collapse; width: 100%; font-size: .9rem; }
th { background: var(--s100); color: var(--s700); text-align: left; font-weight: 600; padding: 13px 16px; white-space: nowrap; border-bottom: 2px solid var(--s200); }
td { padding: 12px 16px; border-bottom: 1px solid #e8f3fb; }
tbody tr:nth-child(even) { background: #f6fbff; }
tbody tr:hover { background: #eaf7ff; }
tbody tr:last-child td { border-bottom: 0; }
td.kosong { text-align: center; color: var(--abu); padding: 26px; }
.aksi { white-space: nowrap; }
.aksi a { display: inline-block; text-decoration: none; font-size: .8rem; font-weight: 600; padding: 6px 14px; border-radius: 999px; margin-right: 4px; transition: .2s; }
.aksi a.edit  { background: var(--s100); color: var(--s700); }
.aksi a.edit:hover  { background: var(--s400); color: #fff; }
.aksi a.hapus { background: #ffe4ea; color: #e11d48; }
.aksi a.hapus:hover { background: #fb7185; color: #fff; }
.badge { display: inline-block; padding: 4px 14px; border-radius: 999px; font-size: .78rem; font-weight: 600; }
.s-diajukan     { background: #e8edf5; color: #5b6b84; }
.s-dikonfirmasi { background: #fff1c9; color: #b7791f; }
.s-dikirim      { background: #c9ecff; color: #0369a1; }
.s-selesai      { background: #d3f5e4; color: #1f8a5b; }
.b-lunas        { background: #d3f5e4; color: #1f8a5b; }
.b-belum        { background: #ffe0e6; color: #d1334f; }
.stok-rendah    { color: #e11d48; font-weight: 600; }
.alert { padding: 13px 18px; border-radius: 18px; margin-bottom: 18px; font-weight: 500; font-size: .92rem; }
.alert-ok   { background: #dcf7ea; color: #1b7a52; border: 1px solid #b4ecd0; }
.alert-err  { background: #ffe5ea; color: #b4233d; border: 1px solid #ffc2cd; }
.alert-info { background: #fff6d6; color: #8a6414; border: 1px solid #fde7a0; }
code { background: var(--s100); padding: 1px 6px; border-radius: 6px; }

.app { display: flex; min-height: 100vh; }
.side {
  width: 250px; flex: none; position: sticky; top: 0; height: 100vh; padding: 26px 18px; display: flex; flex-direction: column;
  background: linear-gradient(180deg, #c9ecff 0%, #9bd8fb 55%, #74c6f6 100%); color: #0b4a73;
  border-radius: 0 34px 34px 0; box-shadow: 8px 0 34px rgba(14,165,233,.28);
}
.logo { display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 1.2rem; margin-bottom: 30px; }
.logo .lg { width: 46px; height: 46px; border-radius: 15px; background: #fff; display: grid; place-items: center; font-size: 1.5rem; box-shadow: 0 8px 18px rgba(255,255,255,.45); }
.side nav a { display: flex; align-items: center; gap: 12px; padding: 11px 14px; margin-bottom: 6px; border-radius: 16px;
              text-decoration: none; color: #0b4a73; font-weight: 500; transition: .2s; }
.side nav a:hover { background: rgba(255,255,255,.55); }
.side nav a.aktif { background: #fff; color: var(--s600); font-weight: 600; box-shadow: 0 8px 18px rgba(14,165,233,.3); }
.side-foot { margin-top: auto; font-size: .78rem; opacity: .85; line-height: 1.5; }
.main { flex: 1; min-width: 0; padding: 28px 36px 60px; }
.top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; gap: 12px; flex-wrap: wrap; }
.top h1 { margin: 0; font-size: 1.6rem; font-weight: 700; color: var(--s700); }
.tgl { background: #fff; padding: 8px 18px; border-radius: 999px; font-size: .84rem; color: var(--s700); box-shadow: 0 6px 16px rgba(14,165,233,.2); }
.card { background: rgba(255,255,255,.95); border: 1px solid #fff; border-radius: 26px; padding: 24px 26px; margin-bottom: 26px;
        box-shadow: 0 14px 34px -12px rgba(14,165,233,.35); }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; margin-bottom: 26px; }
.stat { background: #fff; border-radius: 24px; padding: 18px 20px; box-shadow: 0 14px 30px -14px rgba(14,165,233,.4); border: 1px solid #fff; }
.stat .ikon { width: 44px; height: 44px; border-radius: 14px; display: grid; place-items: center; font-size: 1.35rem; margin-bottom: 10px;
              background: linear-gradient(135deg, var(--s100), var(--s200)); }
.stat .angka { font-size: 1.4rem; font-weight: 700; color: var(--s700); }
.stat .label { color: var(--abu); font-size: .82rem; }
.sambutan { background: linear-gradient(135deg, #bfe8ff, #e6f6ff); border-radius: 26px; padding: 24px 28px; margin-bottom: 26px; color: var(--s900); }
.sambutan h2 { margin: 0 0 6px; }
@media (max-width: 820px) {
  .app { flex-direction: column; }
  .side { width: auto; height: auto; position: static; border-radius: 0 0 28px 28px; padding: 16px; }
  .side nav { display: flex; flex-wrap: wrap; gap: 6px; }
  .side nav a { margin: 0; }
  .side-foot { display: none; }
  .main { padding: 20px 14px 50px; }
}
</style>
</head>
<body>
<?php
// Ringkasan untuk kartu statistik
$jml_belum_lunas = 0;
$total_tagihan_semua = 0;
foreach ($rekap as $r) {
    $total_tagihan_semua += (float)$r['total_tagihan'];
    if ((float)$r['total_tagihan'] - (float)$r['total_bayar'] > 0) { $jml_belum_lunas++; }
}

$menu_valid = array('ringkasan', 'umkm', 'produk', 'pesanan', 'detail', 'pembayaran', 'rekap');
$menu = $_GET['menu'] ?? 'ringkasan';
if (!in_array($menu, $menu_valid)) { $menu = 'ringkasan'; }
$judul_menu = array('ringkasan' => 'Ringkasan', 'umkm' => 'UMKM Mitra', 'produk' => 'Produk', 'pesanan' => 'Pesanan',
                    'detail' => 'Item Pesanan', 'pembayaran' => 'Pembayaran', 'rekap' => 'Rekap Tagihan');
$ikon_menu = array('ringkasan' => '🏠', 'umkm' => '🏪', 'produk' => '📦', 'pesanan' => '🧾',
                   'detail' => '🧺', 'pembayaran' => '💳', 'rekap' => '📊');
?>
<div class="app">
  <aside class="side">
    <div class="logo"><div class="lg">🍱</div><div>Danus<br>UMKM</div></div>
    <nav>
      <?php foreach ($judul_menu as $kode => $nama): ?>
        <a class="<?= $menu === $kode ? 'aktif' : '' ?>" href="?menu=<?= $kode ?>"><span><?= $ikon_menu[$kode] ?></span> <?= h($nama) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">Proyek Basis Data<br>Kelompok 7 &middot; IPB University</div>
  </aside>

  <main class="main">
    <div class="top">
      <h1><?= $ikon_menu[$menu] ?> <?= h($judul_menu[$menu]) ?></h1>
      <span class="tgl">📅 <?= date('d-m-Y') ?></span>
    </div>

<?php if (!$tabel_ada): ?>
  <div class="alert alert-info">
    <strong>Tabel belum ditemukan.</strong> Halaman ini terhubung ke database
    <strong><?= h($nama_db) ?></strong>, tetapi tabel <code>umkm_mitra</code> tidak ada di skema <code>public</code>.
    Pastikan nilai <code>$dbname</code> di <code>db.php</code> sama dengan database tempat skrip SQL dijalankan.
  </div>
<?php endif; ?>
<?= $pesan ?>

<?php if ($menu === 'ringkasan'): ?>
    <div class="sambutan">
      <h2>Selamat datang 👋</h2>
      <p style="margin:0;">Kelola UMKM mitra, produk, pesanan, dan pembayaran danus kegiatan mahasiswa lewat menu di sebelah kiri.</p>
    </div>
    <div class="stats">
      <div class="stat"><div class="ikon">🏪</div><div class="angka"><?= count($daftar_umkm) ?></div><div class="label">UMKM mitra</div></div>
      <div class="stat"><div class="ikon">📦</div><div class="angka"><?= count($daftar_produk) ?></div><div class="label">Produk</div></div>
      <div class="stat"><div class="ikon">🧾</div><div class="angka"><?= count($daftar_pesanan) ?></div><div class="label">Pesanan</div></div>
      <div class="stat"><div class="ikon">💰</div><div class="angka"><?= rp($total_tagihan_semua) ?></div><div class="label">Total tagihan</div></div>
      <div class="stat"><div class="ikon">⏳</div><div class="angka"><?= $jml_belum_lunas ?></div><div class="label">Belum lunas</div></div>
    </div>
<?php endif; ?>

<?php if ($menu === 'umkm'): ?>
<section class="card" id="umkm">
  <h2>🏪 Data UMKM Mitra</h2>

  <h3>Tambah UMKM</h3>
  <form method="POST" action="" class="form-row">
    <input type="text" name="nama_usaha" placeholder="Nama Usaha" required>
    <input type="text" name="alamat" placeholder="Alamat" required>
    <input type="text" name="no_telp" placeholder="No. Telp" required>
    <select name="kategori_usaha">
      <?php foreach ($daftar_kategori as $k): ?>
        <option value="<?= h($k) ?>"><?= h($k) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" name="tambah_umkm">Simpan</button>
  </form>

  <?php if ($edit_umkm): ?>
  <div class="edit-box">
    <h3>✏️ Edit UMKM</h3>
    <form method="POST" action="" class="form-row">
      <input type="hidden" name="umkm_id" value="<?= h($edit_umkm['umkm_id']) ?>">
      <input type="text" name="nama_usaha" value="<?= h($edit_umkm['nama_usaha']) ?>" required>
      <input type="text" name="alamat" value="<?= h($edit_umkm['alamat']) ?>" required>
      <input type="text" name="no_telp" value="<?= h($edit_umkm['no_telp']) ?>" required>
      <select name="kategori_usaha">
        <?php foreach ($daftar_kategori as $k): ?>
          <option value="<?= h($k) ?>" <?= $k == $edit_umkm['kategori_usaha'] ? 'selected' : '' ?>><?= h($k) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" name="update_umkm">Update</button>
    </form>
  </div>
  <?php endif; ?>

  <div class="tabel-wrap">
  <table>
    <thead><tr><th>ID</th><th>Nama Usaha</th><th>Alamat</th><th>No. Telp</th><th>Kategori</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar_umkm): ?><tr><td class="kosong" colspan="6">Belum ada data UMKM.</td></tr><?php endif; ?>
    <?php foreach ($daftar_umkm as $row): ?>
    <tr>
      <td><?= h($row['umkm_id']) ?></td>
      <td><strong><?= h($row['nama_usaha']) ?></strong></td>
      <td><?= h($row['alamat']) ?></td>
      <td><?= h($row['no_telp']) ?></td>
      <td><?= h($row['kategori_usaha']) ?></td>
      <td class="aksi">
        <a class="edit" href="?menu=umkm&edit_umkm=<?= urlencode($row['umkm_id']) ?>">Edit</a>
        <a class="hapus" href="?menu=umkm&hapus_umkm=<?= urlencode($row['umkm_id']) ?>"
           onclick="return confirm('Yakin ingin menghapus UMKM ini?');">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php endif; ?>
<?php if ($menu === 'produk'): ?>
<section class="card" id="produk">
  <h2>📦 Data Produk</h2>

  <h3>Tambah Produk</h3>
  <form method="POST" action="" class="form-row">
    <select name="umkm_id" required>
      <?php foreach ($daftar_umkm as $u): ?>
        <option value="<?= h($u['umkm_id']) ?>"><?= h($u['nama_usaha']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="kode_produk" placeholder="Kode Produk" required>
    <input type="text" name="nama_produk" placeholder="Nama Produk" required>
    <input type="text" name="satuan" placeholder="Satuan (pcs, box, ...)" required>
    <input type="number" name="stok" placeholder="Stok" min="0" required>
    <input type="number" name="stok_minimum" placeholder="Stok Minimum" min="0" required>
    <button type="submit" name="tambah_produk">Simpan</button>
  </form>

  <?php if ($edit_produk): ?>
  <div class="edit-box">
    <h3>✏️ Edit Produk</h3>
    <form method="POST" action="" class="form-row">
      <input type="hidden" name="produk_id" value="<?= h($edit_produk['produk_id']) ?>">
      <input type="text" name="nama_produk" value="<?= h($edit_produk['nama_produk']) ?>" required>
      <input type="text" name="satuan" value="<?= h($edit_produk['satuan']) ?>" required>
      <input type="number" name="stok" value="<?= h($edit_produk['stok']) ?>" min="0" required>
      <input type="number" name="stok_minimum" value="<?= h($edit_produk['stok_minimum']) ?>" min="0" required>
      <button type="submit" name="update_produk">Update</button>
    </form>
  </div>
  <?php endif; ?>

  <div class="tabel-wrap">
  <table>
    <thead><tr><th>ID</th><th>Kode</th><th>Nama Produk</th><th>UMKM</th><th>Satuan</th><th>Stok</th><th>Stok Min.</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar_produk): ?><tr><td class="kosong" colspan="8">Belum ada data produk.</td></tr><?php endif; ?>
    <?php foreach ($daftar_produk as $row): ?>
    <tr>
      <td><?= h($row['produk_id']) ?></td>
      <td><?= h($row['kode_produk']) ?></td>
      <td><strong><?= h($row['nama_produk']) ?></strong></td>
      <td><?= h($row['nama_usaha']) ?></td>
      <td><?= h($row['satuan']) ?></td>
      <td class="<?= (int)$row['stok'] <= (int)$row['stok_minimum'] ? 'stok-rendah' : '' ?>">
        <?= h($row['stok']) ?><?= (int)$row['stok'] <= (int)$row['stok_minimum'] ? ' ⚠️' : '' ?>
      </td>
      <td><?= h($row['stok_minimum']) ?></td>
      <td class="aksi">
        <a class="edit" href="?menu=produk&edit_produk=<?= urlencode($row['produk_id']) ?>">Edit</a>
        <a class="hapus" href="?menu=produk&hapus_produk=<?= urlencode($row['produk_id']) ?>"
           onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php endif; ?>
<?php if ($menu === 'pesanan'): ?>
<section class="card" id="pesanan">
  <h2>🧾 Data Pesanan</h2>

  <h3>Tambah Pesanan</h3>
  <form method="POST" action="" class="form-row">
    <select name="kegiatan_id" required>
      <?php foreach ($daftar_kegiatan as $g): ?>
        <option value="<?= h($g['kegiatan_id']) ?>"><?= h($g['nama_kegiatan']) ?> (<?= h($g['nama_organisasi']) ?>)</option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="no_pesanan" placeholder="No. Pesanan (PSN-2026-xxx)" required>
    <input type="date" name="tanggal_pesanan" value="<?= date('Y-m-d') ?>" required>
    <button type="submit" name="tambah_pesanan">Simpan</button>
  </form>

  <?php if ($edit_pesanan): ?>
  <div class="edit-box">
    <h3>✏️ Ubah Status Pesanan</h3>
    <form method="POST" action="" class="form-row">
      <input type="hidden" name="pesanan_id" value="<?= h($edit_pesanan['pesanan_id']) ?>">
      <strong><?= h($edit_pesanan['no_pesanan']) ?></strong>
      <select name="status_pesanan">
        <?php foreach ($daftar_status as $st): ?>
          <option value="<?= h($st) ?>" <?= $st == $edit_pesanan['status_pesanan'] ? 'selected' : '' ?>><?= h($st) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" name="update_pesanan">Update</button>
    </form>
  </div>
  <?php endif; ?>

  <div class="tabel-wrap">
  <table>
    <thead><tr><th>ID</th><th>No. Pesanan</th><th>Kegiatan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar_pesanan): ?><tr><td class="kosong" colspan="6">Belum ada data pesanan.</td></tr><?php endif; ?>
    <?php foreach ($daftar_pesanan as $row): ?>
    <tr>
      <td><?= h($row['pesanan_id']) ?></td>
      <td><strong><?= h($row['no_pesanan']) ?></strong></td>
      <td><?= h($row['nama_kegiatan']) ?></td>
      <td><?= h($row['tanggal_pesanan']) ?></td>
      <td><span class="badge s-<?= h($row['status_pesanan']) ?>"><?= h($row['status_pesanan']) ?></span></td>
      <td class="aksi">
        <a class="edit" href="?menu=pesanan&edit_pesanan=<?= urlencode($row['pesanan_id']) ?>">Ubah Status</a>
        <a class="hapus" href="?menu=pesanan&hapus_pesanan=<?= urlencode($row['pesanan_id']) ?>"
           onclick="return confirm('Yakin ingin menghapus pesanan ini beserta rinciannya?');">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php endif; ?>
<?php if ($menu === 'detail'): ?>
<section class="card" id="detail">
  <h2>🧺 Item Pesanan</h2>

  <h3>Tambah Item Pesanan</h3>
  <form method="POST" action="" class="form-row">
    <select name="pesanan_id" required>
      <?php foreach ($daftar_pesanan as $ps): ?>
        <option value="<?= h($ps['pesanan_id']) ?>"><?= h($ps['no_pesanan']) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="paket_id" required>
      <?php foreach ($daftar_paket as $pk): ?>
        <option value="<?= h($pk['paket_id']) ?>"><?= h($pk['kode_paket']) ?> - <?= h($pk['nama_paket']) ?> (<?= rp($pk['harga_jual']) ?>)</option>
      <?php endforeach; ?>
    </select>
    <input type="number" name="jumlah" placeholder="Jumlah paket" min="1" required>
    <input type="number" name="harga_satuan" placeholder="Harga satuan (harga jual)" min="0" step="0.01" required>
    <input type="number" name="harga_dasar_satuan" placeholder="Harga dasar satuan" min="0" step="0.01" required>
    <button type="submit" name="tambah_detail">Simpan</button>
  </form>

  <?php if ($edit_detail): ?>
  <div class="edit-box">
    <h3>✏️ Edit Item Pesanan</h3>
    <form method="POST" action="" class="form-row">
      <input type="hidden" name="pesanan_id" value="<?= h($edit_detail['pesanan_id']) ?>">
      <input type="hidden" name="paket_id" value="<?= h($edit_detail['paket_id']) ?>">
      <input type="number" name="jumlah" value="<?= h($edit_detail['jumlah']) ?>" min="1" required>
      <input type="number" name="harga_satuan" value="<?= h($edit_detail['harga_satuan']) ?>" min="0" step="0.01" required>
      <input type="number" name="harga_dasar_satuan" value="<?= h($edit_detail['harga_dasar_satuan']) ?>" min="0" step="0.01" required>
      <button type="submit" name="update_detail">Update</button>
    </form>
  </div>
  <?php endif; ?>

  <div class="tabel-wrap">
  <table>
    <thead><tr><th>No. Pesanan</th><th>Paket</th><th>Jumlah</th><th>Harga Satuan</th><th>Harga Dasar</th><th>Subtotal</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar_detail): ?><tr><td class="kosong" colspan="7">Belum ada item pesanan.</td></tr><?php endif; ?>
    <?php foreach ($daftar_detail as $row): ?>
    <tr>
      <td><strong><?= h($row['no_pesanan']) ?></strong></td>
      <td><?= h($row['kode_paket']) ?> - <?= h($row['nama_paket']) ?></td>
      <td><?= h($row['jumlah']) ?></td>
      <td><?= rp($row['harga_satuan']) ?></td>
      <td><?= rp($row['harga_dasar_satuan']) ?></td>
      <td><strong><?= rp($row['jumlah'] * $row['harga_satuan']) ?></strong></td>
      <td class="aksi">
        <a class="edit" href="?menu=detail&edit_detail_pesanan=<?= urlencode($row['pesanan_id']) ?>&edit_detail_paket=<?= urlencode($row['paket_id']) ?>">Edit</a>
        <a class="hapus" href="?menu=detail&hapus_detail_pesanan=<?= urlencode($row['pesanan_id']) ?>&hapus_detail_paket=<?= urlencode($row['paket_id']) ?>"
           onclick="return confirm('Yakin ingin menghapus item ini?');">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php endif; ?>
<?php if ($menu === 'pembayaran'): ?>
<section class="card" id="pembayaran">
  <h2>💳 Data Pembayaran</h2>

  <h3>Catat Pembayaran</h3>
  <form method="POST" action="" class="form-row">
    <select name="pesanan_id" required>
      <?php foreach ($daftar_pesanan as $ps): ?>
        <option value="<?= h($ps['pesanan_id']) ?>"><?= h($ps['no_pesanan']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="no_pembayaran" placeholder="No. Pembayaran (BYR-2026-xxx)" required>
    <input type="date" name="tanggal_bayar" value="<?= date('Y-m-d') ?>" required>
    <input type="number" name="jumlah_bayar" placeholder="Jumlah bayar" min="1" step="0.01" required>
    <button type="submit" name="tambah_pembayaran">Simpan</button>
  </form>

  <?php if ($edit_pembayaran): ?>
  <div class="edit-box">
    <h3>✏️ Edit Pembayaran</h3>
    <form method="POST" action="" class="form-row">
      <input type="hidden" name="pembayaran_id" value="<?= h($edit_pembayaran['pembayaran_id']) ?>">
      <input type="hidden" name="pesanan_id" value="<?= h($edit_pembayaran['pesanan_id']) ?>">
      <strong><?= h($edit_pembayaran['no_pembayaran']) ?></strong>
      <input type="date" name="tanggal_bayar" value="<?= h($edit_pembayaran['tanggal_bayar']) ?>" required>
      <input type="number" name="jumlah_bayar" value="<?= h($edit_pembayaran['jumlah_bayar']) ?>" min="1" step="0.01" required>
      <button type="submit" name="update_pembayaran">Update</button>
    </form>
  </div>
  <?php endif; ?>

  <div class="tabel-wrap">
  <table>
    <thead><tr><th>ID</th><th>No. Pesanan</th><th>No. Pembayaran</th><th>Tanggal</th><th>Jumlah</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar_pembayaran): ?><tr><td class="kosong" colspan="6">Belum ada pembayaran.</td></tr><?php endif; ?>
    <?php foreach ($daftar_pembayaran as $row): ?>
    <tr>
      <td><?= h($row['pembayaran_id']) ?></td>
      <td><strong><?= h($row['no_pesanan']) ?></strong></td>
      <td><?= h($row['no_pembayaran']) ?></td>
      <td><?= h($row['tanggal_bayar']) ?></td>
      <td><?= rp($row['jumlah_bayar']) ?></td>
      <td class="aksi">
        <a class="edit" href="?menu=pembayaran&edit_pembayaran=<?= urlencode($row['pembayaran_id']) ?>">Edit</a>
        <a class="hapus" href="?menu=pembayaran&hapus_pembayaran=<?= urlencode($row['pembayaran_id']) ?>"
           onclick="return confirm('Yakin ingin menghapus pembayaran ini?');">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php endif; ?>
<?php if ($menu === 'rekap' || $menu === 'ringkasan'): ?>
<section class="card" id="rekap">
  <h2>📊 Rekap Tagihan dan Pembayaran</h2>
  <div class="tabel-wrap">
  <table>
    <thead><tr><th>No. Pesanan</th><th>Status Pesanan</th><th>Total Tagihan</th><th>Total Bayar</th><th>Sisa</th><th>Status Bayar</th></tr></thead>
    <tbody>
    <?php if (!$rekap): ?><tr><td class="kosong" colspan="6">Belum ada data.</td></tr><?php endif; ?>
    <?php foreach ($rekap as $row): ?>
    <?php $sisa = (float)$row['total_tagihan'] - (float)$row['total_bayar']; ?>
    <tr>
      <td><strong><?= h($row['no_pesanan']) ?></strong></td>
      <td><span class="badge s-<?= h($row['status_pesanan']) ?>"><?= h($row['status_pesanan']) ?></span></td>
      <td><?= rp($row['total_tagihan']) ?></td>
      <td><?= rp($row['total_bayar']) ?></td>
      <td><?= rp($sisa) ?></td>
      <td><span class="badge <?= $sisa > 0 ? 'b-belum' : 'b-lunas' ?>"><?= $sisa > 0 ? 'Belum lunas' : 'Lunas' ?></span></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php endif; ?>

  </main>
</div>
</body>
</html>
