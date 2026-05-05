<h1>Data Kelas</h1>

<table border="1">
<tr>
    <th>Nama Kelas</th>
    <th>Jurusan</th>
</tr>

@foreach($kelas as $k)
<tr>
    <td>{{ $k->nama_kelas }}</td>
    <td>{{ $k->jurusan }}</td>
</tr>
@endforeach
</table>