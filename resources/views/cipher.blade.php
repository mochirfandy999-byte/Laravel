<!DOCTYPE html>
<html lang="id">
<head>
    <title>Caesar Cipher Laravel</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary shadow">
<div class="container">
<span class="navbar-brand mb-0 h1">🔐 Aplikasi Caesar Cipher</span>
</div>
</nav>

<div class="container mt-5">

<div class="row justify-content-center">
<div class="col-md-8">

<div class="card shadow-lg">

<div class="card-header text-center bg-dark text-white">
<h4>Enkripsi & Deskripsi Teks</h4>
</div>

<div class="card-body">

<!-- TAB -->
<ul class="nav nav-tabs mb-3" id="cipherTab">
<li class="nav-item">
<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#encrypt">Enkripsi</button>
</li>

<li class="nav-item">
<button class="nav-link" data-bs-toggle="tab" data-bs-target="#decrypt">Deskripsi</button>
</li>
</ul>

<div class="tab-content">

<!-- ENKRIPSI -->
<div class="tab-pane fade show active" id="encrypt">

<form method="POST" action="/encrypt">
@csrf

<div class="mb-3">
<label class="form-label">Masukkan Teks</label>
<input type="text" name="text" class="form-control" placeholder="Contoh: IRFANDI" required>
</div>

<div class="mb-3">
<label class="form-label">Kunci / Shift</label>
<input type="number" name="shift" class="form-control" placeholder="Contoh: 3" required>
</div>

<button class="btn btn-success w-100">
🔒 Enkripsi
</button>

</form>

</div>

<!-- DESKRIPSI -->
<div class="tab-pane fade" id="decrypt">

<form method="POST" action="/decrypt">
@csrf

<div class="mb-3">
<label class="form-label">Teks Cipher</label>
<input type="text" name="text" class="form-control" placeholder="Masukkan teks hasil enkripsi" required>
</div>

<div class="mb-3">
<label class="form-label">Kunci / Shift</label>
<input type="number" name="shift" class="form-control" required>
</div>

<button class="btn btn-primary w-100">
🔓 Deskripsi
</button>

</form>

</div>

</div>

@if(session('result'))

<div class="alert alert-info text-center mt-4">
<h5>Hasil Cipher</h5>

<div class="input-group">
<input type="text" class="form-control text-center" value="{{ session('result') }}" id="hasil">

<button class="btn btn-secondary" onclick="copyText()">
Copy
</button>
</div>

</div>

@endif

</div>

</div>

</div>

</div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function copyText(){
let copyText=document.getElementById("hasil");
copyText.select();
document.execCommand("copy");
alert("Hasil berhasil disalin!");
}
</script>

</body>
</html>