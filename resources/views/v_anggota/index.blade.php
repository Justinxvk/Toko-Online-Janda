<h3> {{ $judul }} </h3>
<a href="{{ route('anggota.create') }}">
    <button type="button">Tambah</button>
</a>
<table border="1" width="70%">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    @foreach ($index as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->alamat }}</td>
            <td>
                <a href="{{ route('anggota.edit', $item->id) }}">
                    <button type="button">Edit</button>
                </a>
                <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>