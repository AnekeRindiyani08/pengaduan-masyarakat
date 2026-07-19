@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        <h4>📝 Form Pengaduan Masyarakat</h4>
    </div>

    <div class="card-body">

        {{-- Pesan berhasil --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Menampilkan error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/pengaduan') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>
                    <input
                        type="text"
                        name="nik"
                        class="form-control"
                        placeholder="Masukkan NIK"
                        value="{{ old('nik') }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan Nama"
                        value="{{ old('nama') }}"
                    >
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan Email"
                        value="{{ old('email') }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">No HP</label>
                    <input
                        type="text"
                        name="no_hp"
                        class="form-control"
                        placeholder="08xxxxxxxxxx"
                        value="{{ old('no_hp') }}"
                    >
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>

                <select name="kategori" class="form-select">

                    <option value="">-- Pilih Kategori --</option>

                    <option value="Infrastruktur" {{ old('kategori') == 'Infrastruktur' ? 'selected' : '' }}>
                        Infrastruktur
                    </option>

                    <option value="Lingkungan" {{ old('kategori') == 'Lingkungan' ? 'selected' : '' }}>
                        Lingkungan
                    </option>

                    <option value="Keamanan" {{ old('kategori') == 'Keamanan' ? 'selected' : '' }}>
                        Keamanan
                    </option>

                    <option value="Pelayanan" {{ old('kategori') == 'Pelayanan' ? 'selected' : '' }}>
                        Pelayanan
                    </option>

                </select>

            </div>

            <div class="mb-3">
                <label class="form-label">Judul Pengaduan</label>

                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    placeholder="Masukkan Judul Pengaduan"
                    value="{{ old('judul') }}"
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Pengaduan</label>

                <textarea
                    name="isi_pengaduan"
                    rows="5"
                    class="form-control"
                    placeholder="Tuliskan isi pengaduan..."
                >{{ old('isi_pengaduan') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Upload Foto</label>

                <input
                    type="file"
                    name="foto"
                    class="form-control"
                >
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    📤 Kirim Pengaduan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection