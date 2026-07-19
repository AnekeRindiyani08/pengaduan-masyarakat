@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-body p-5">

        <h2 class="fw-bold text-primary">

            Selamat Datang

        </h2>

        <hr>

        <h4>

            Sistem Pengaduan Masyarakat

        </h4>

        <p class="text-muted">

            Selamat datang di aplikasi Sistem Pengaduan Masyarakat.

            Gunakan menu di sebelah kiri untuk membuat pengaduan,
            melacak status pengaduan, atau memberikan penilaian melalui survei.

        </p>

        <a href="/pengaduan/create" class="btn btn-primary">

            📝 Buat Pengaduan

        </a>

    </div>

</div>

@endsection