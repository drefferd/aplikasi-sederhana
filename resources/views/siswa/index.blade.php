<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>
</head>
<body>

<h2>Input Data Mahasiswa</h2>

<form action="/siswa" method="POST">
@csrf

NIM <br>
<input type="text" name="nim"><br><br>

Nama <br>
<input type="text" name="nama"><br><br>

Jurusan <br>
<input type="text" name="jurusan"><br><br>

<input type="submit" value="Simpan">

</form>

<hr>

<h2>Data Mahasiswa</h2>

<table border="1">
<tr>
<th>ID</th>
<th>NIM</th>
<th>Nama</th>
<th>Jurusan</th>
</tr>

@foreach($data as $row)
<tr>
<td>{{ $row->id }}</td>
<td>{{ $row->nim }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->jurusan }}</td>
</tr>
@endforeach

</table>

</body>
</html>