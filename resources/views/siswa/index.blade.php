<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
  <!-- Content here -->
    <h3>Data Siswa</h3>
    <a href="{{route('siswa.create')}}" class="btn btn-primary">Tambah Siswa</a>
    <table class="table">
  <thead>
    <tr>
         <th scope="col">#</th>
         <th scope="col">NIS</th>
        <th scope="col">Nama</th>
         <th scope="col">Kelas</th>
         <th scope="col">Jenis Kelamin</th>
         <th scope="col">Alamat</th>
         <th scope="col">No Telp</th>
    </tr>
    
  </thead>
  <tbody>
    @foreach($data as $dt)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $dt->nis}}</td>
      <td>{{ $dt->nama}}</td>
      <td>{{ $dt->kelas->nama_kelas ?? '-' }}</td>
      <td>{{ $dt->jenis_kelamin}}</td>
      <td>{{ $dt->alamat}}</td>
      <td>{{ $dt->no_telp}}</td>
     <td><a href="{{ route('siswa.edit', $dt->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <a href="{{ route('siswa.destroy', $dt->id) }}" class="btn btn-danger btn-sm">Hapus</a>
</td>
    </tr>
    @endforeach
  </tbody>
</table>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>