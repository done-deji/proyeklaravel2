<h1>Data Jadwal</h1>

<table border="1">
<tr>
    <th>Hari</th>
    <th>Jam</th>
    <th>Mapel</th>
</tr>

@foreach($jadwal as $j)
<tr>
    <td>{{ $j->hari }}</td>
    <td>{{ $j->jam }}</td>
    <td>{{ $j->mapel }}</td>
</tr>
@endforeach
</table>