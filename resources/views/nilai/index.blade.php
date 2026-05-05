<h1>Data Nilai</h1>

<table border="1">
<tr>
    <th>Nama Siswa</th>
    <th>Mapel</th>
    <th>Nilai</th>
</tr>

@foreach($nilai as $n)
<tr>
    <td>{{ $n->nama_siswa }}</td>
    <td>{{ $n->mapel }}</td>
    <td>{{ $n->nilai }}</td>
</tr>
@endforeach
</table>