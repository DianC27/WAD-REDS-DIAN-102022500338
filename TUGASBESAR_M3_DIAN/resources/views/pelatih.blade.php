<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomor Lisensi</title>
    <link rel="stylesheet" href="{{ asset('css/nomorlisensi.css') }}">
</head>
<body>
    <nav>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/">Nomor Lisensi</a></li>
            <li><a href="#">Keahlian Olahraga</a></li>
            <li><a href="#">Pelatih Mitra Venue</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1>Lisensi Pelatih</h1>

<form action="/store" method="POST" style="margin-bottom: 20px;">
    @csrf 
    
    <h3>Tambah Pelatih Baru</h3>
    
    <div>
        <label>Nama Pelatih:</label>
        <input type="text" name="nama_pelatih" required>
    </div>
    
    <div>
        <label>Nomor Lisensi:</label>
        <input type="text" name="nomor_lisensi" required>
    </div>
    
    <div>
    <label>Status Lisensi:</label>
    <select name="status_lisensi" required>
        <option value="">-- Pilih Status --</option>
        <option value="Aktif">Aktif</option>
        <option value="Tidak Aktif">Expired</option>
    </select>
</div>
    
    <button type="submit">Tambah Data</button>
</form>

        @if($pelatih_edit)
        <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <h2>Edit Data Pelatih</h2>
            <form action="/update" method="POST">
                @csrf 
                
                <input type="hidden" name="id" value="{{ $pelatih_edit->id }}">

                <label>Nama Pelatih:</label>
                <input type="text" name="nama_pelatih" value="{{ $pelatih_edit->nama_pelatih }}" required>

                <label>Status Lisensi:</label>
                <select name="status_lisensi">
                    <option value="Aktif" {{ $pelatih_edit->status_lisensi == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Expired" {{ $pelatih_edit->status_lisensi == 'Expired' ? 'selected' : '' }}>Expired</option>
                </select>

                <button type="submit">Simpan Perubahan</button>
                <a href="/"><button type="button">Batal</button></a>
            </form>
        </div>
        @endif

        <div class="tabel-lisensi">
            <h2>Daftar Pelatih</h2>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelatih</th>
                        <th>Nomor Lisensi</th>
                        <th>Status Lisensi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftar_pelatih as $index => $pelatih)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelatih->nama_pelatih }}</td>
                            <td>{{ $pelatih->nomor_lisensi }}</td>
                            <td>{{ $pelatih->status_lisensi }}</td>
                            <td>
                                <a href="/?id={{ $pelatih->id }}">
                                    <button type="button">Edit</button>
                                </a>
                                <a href="/delete/{{ $pelatih->id }}" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <button type="button" style="background-color: red; color: white;">Hapus</button>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>