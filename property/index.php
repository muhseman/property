<?php

// fungsi baca objek data
function readData()
{
    $file = "property.json";

    // validasi file
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $data = file_get_contents($file);

    return json_decode($data, true);
}

// fungsi simpan objek
function saveData($data)
{
    file_put_contents("property.json", json_encode($data, JSON_PRETTY_PRINT));
}

// ambil objek
$data = readData();

// wadah validasi
$errors = [];

// tambah objek
if (isset($_POST['tambah'])) {

    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $status = $_POST["status"];

    // validasi
    if ($nama == "") {
        $errors[] = "nama wajib diisi.";
    }

    if ($foto == "") {
        $errors[] = "link gambar wajib diisi.";
    }

    if (empty($errors)) {

        $data[] = [
            "id" => time(),
            "nama" => $nama,
            "foto" => $foto,
            "kategori" => $kategori,
            "status" => $status
        ];

        saveData($data);

        header("Location: index.php");
        exit();
    }
}

// hapus objek
if (isset($_GET["hapus"])) {

    $id = $_GET["hapus"];

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });

    saveData($data);

    header("Location: index.php");
    exit();
}

?>

<!doctype html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mini Inventory Property</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}
.card-img-top {
    height: 200px;
    object-fit: cover;
}
</style>
</head>

<body>

<div class="container py-5">

<h2 class="text-center mb-4">Mini Inventory Properti</h2>

<!-- form -->
<div class="card shadow mb-4">
<div class="card-body">

<?php if (!empty($errors)) : ?>
<div class="alert alert-danger">
<?php foreach ($errors as $error) : ?>
<p class="mb-0"><?= $error ?></p>
<?php endforeach; ?>
</div>
<?php endif; ?>

<form method="post">

<div class="mb-3">
<input type="text" name="nama" class="form-control" placeholder="Nama Properti">
</div>

<div class="mb-3">
<input type="text" name="foto" class="form-control" placeholder="URL Foto">
</div>

<div class="row">
<div class="col-md-6 mb-3">
<select name="kategori" class="form-select">
<option value="rumah">Rumah</option>
<option value="tanah">Tanah</option>
<option value="ruko">Ruko</option>
</select>
</div>

<div class="col-md-6 mb-3">
<select name="status" class="form-select">
<option value="tersedia">Tersedia</option>
<option value="terjual">Terjual</option>
</select>
</div>
</div>

<button type="submit" name="tambah" class="btn btn-success w-100">
Tambahkan Properti
</button>

</form>
</div>
</div>

<!-- filter -->
<div class="text-center mb-4">

<!-- kategori -->
<button class="btn btn-primary btn-sm btn-filter" data-kategori="semua" onclick="pilihKategori('semua')">Semua</button>
<button class="btn btn-primary btn-sm btn-filter" data-kategori="rumah" onclick="pilihKategori('rumah')">Rumah</button>
<button class="btn btn-primary btn-sm btn-filter" data-kategori="ruko" onclick="pilihKategori('ruko')">Ruko</button>
<button class="btn btn-primary btn-sm btn-filter" data-kategori="tanah" onclick="pilihKategori('tanah')">Tanah</button>

<br><br>

<!-- status -->
<button class="btn btn-primary btn-sm btn-filter" data-status="semua" onclick="pilihStatus('semua')">Semua Status</button>
<button class="btn btn-primary btn-sm btn-filter" data-status="tersedia" onclick="pilihStatus('tersedia')">Tersedia</button>
<button class="btn btn-primary btn-sm btn-filter" data-status="terjual" onclick="pilihStatus('terjual')">Terjual</button>

</div>

<!-- card -->
<div class="row">
<?php foreach ($data as $item): ?>

<div class="col-md-4 mb-4 item <?= $item['kategori'] ?> <?= $item['status'] ?>">

<div class="card shadow-sm">
<img src="<?= $item['foto'] ?>" class="card-img-top">

<div class="card-body text-center">
<h5><?= $item['nama'] ?></h5>
<p class="mb-1">Jenis: <?= ucfirst($item['kategori']) ?></p>
<p>Status: <?= ucfirst($item['status']) ?></p>

<a href="?hapus=<?= $item['id'] ?>" class="btn btn-danger btn-sm">
Hapus
</a>

</div>
</div>

</div>

<?php endforeach; ?>
</div>

</div>

<!-- java scrip -->
<script>

// state untuk menyimpan pilihan filter kategori
let selectedKategori = "semua"; // default semua objek ditampilkan

// state untuk menyimpan pilihan filter status
let selectedStatus = "semua"; // default semua status ditampilkan


// fungsi utama untuk melakukan filter objek
function applyFilter() {

    // ambil semua elemen objek (card)
    let items = document.getElementsByClassName("item");

    // loop semua objek satu per satu
    for (let i = 0; i < items.length; i++) {

        // validasi kecocokan kategori
        // kalau "semua" → semua objek dianggap cocok
        // kalau tidak → cek apakah class objek sesuai kategori
        let matchKategori = (selectedKategori === "semua" || items[i].classList.contains(selectedKategori));

        // validasi kecocokan status
        // sama seperti kategori, tapi untuk status
        let matchStatus = (selectedStatus === "semua" || items[i].classList.contains(selectedStatus));

        // logika utama (AND)
        // objek hanya tampil jika lolos dua validasi sekaligus
        if (matchKategori && matchStatus) {
            items[i].style.display = "block"; // tampilkan objek
        } else {
            items[i].style.display = "none"; // sembunyikan objek
        }
    }
}


// fungsi ketika user memilih kategori
function pilihKategori(kategori) {

    // update state kategori
    selectedKategori = kategori;

    // update tampilan tombol (warna aktif)
    updateButton();

    // jalankan filter ulang berdasarkan state baru
    applyFilter();
}


// fungsi ketika user memilih status
function pilihStatus(status) {

    // update state status
    selectedStatus = status;

    // update tampilan tombol
    updateButton();

    // jalankan filter ulang
    applyFilter();
}


// fungsi untuk mengatur warna tombol aktif
function updateButton() {

    // ambil semua tombol filter
    let buttons = document.querySelectorAll(".btn-filter");

    // reset semua tombol ke warna default
    buttons.forEach(btn => {
        btn.classList.remove("btn-success"); // hapus warna aktif
        btn.classList.add("btn-primary"); // set warna normal
    });

    // validasi tombol kategori yang aktif
    document.querySelectorAll("[data-kategori]").forEach(btn => {

        // cek apakah tombol sesuai dengan state kategori
        if (btn.dataset.kategori === selectedKategori) {

            // ubah warna jadi aktif
            btn.classList.remove("btn-primary");
            btn.classList.add("btn-success");
        }
    });

    // validasi tombol status yang aktif
    document.querySelectorAll("[data-status]").forEach(btn => {

        // cek apakah tombol sesuai dengan state status
        if (btn.dataset.status === selectedStatus) {

            // ubah warna jadi aktif
            btn.classList.remove("btn-primary");
            btn.classList.add("btn-success");
        }
    });
}

</script>

</body>
</html>