<h1>Data Kurikulum</h1>

<table border="1">
<tr>
    <th>Nama Kurikulum</th>
    <th>Tahun</th>
</tr>

@foreach($kurikulum as $k)
<tr>
    <td>{{ $k->nama_kurikulum }}</td>
    <td>{{ $k->tahun }}</td>
</tr>
@endforeach
</table>