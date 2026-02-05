</html><!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
    <h3>Tambah Siswa</h3>
    <form action="{{ route('siswa.store') }}" method="post">
      @csrf
    <div class="mb-3">
    <label for="nis" class="form-label">NIS</label>
    <input type="text" class="form-control" id="nis" name="nis">
</div>
    <div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" class="form-control" id="nama" name="nama">
</div>
    <div class="mb-3">
    <label for="id_kelas" class="form-label">Kelas</label>
    <select class="form-select" name="id_kelas" aria-label="Default select example">
        <option selected>Pilih Kelas</option>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">{{$k->nama_kelas}}</option>
        @endforeach
    </select>
</div>
     <div class="mb-3">
    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
</div>
<div class="form-check">
    <input type="radio" name="jenis_kelamin" class="form-check-input" value="L">Laki-laki
</div>
<div class="form-check">
    <input type="radio" name="jenis_kelamin" class="form-check-input" value="P">Perempuan
</div>
     <div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <input type="text" class="form-control" id="alamat" name="alamat">
</div>
     <div class="mb-3">
    <label for="no_telp" class="form-label">No Telp</label>
    <input type="text" class="form-control" id="no_telp" name="no_telp">
</div>

  <button type="submit" class="btn btn-primary">Kirim</button>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>