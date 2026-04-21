<h1>Data Buku</h1>

<a href="/books/create">Tambah Buku</a>

<table border="1">
<tr>
    <th>Judul</th>
    <th>Author</th>
</tr>

@foreach($books as $b)
<tr>
    <td>{{ $b->title }}</td>
    <td>{{ $b->author }}</td>
</tr>
@endforeach

</table>