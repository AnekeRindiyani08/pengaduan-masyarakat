@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-success text-white">
        <h4>🔍 Lacak Pengaduan</h4>
    </div>

    <div class="card-body">

        <form action="{{ url('/lacak') }}" method="GET">

            <div class="row">

                <div class="col-md-10">

                    <label class="form-label">Masukkan NIK</label>

                    <input
                        type="text"
                        name="nik"
                        class="form-control"
                        placeholder="Masukkan NIK"
                        value="{{ request('nik') }}"
                    >

                </div>

                <div class="col-md-2 d-flex align-items-end">

                    <button type="submit" class="btn btn-success w-100">
                        Cari
                    </button>

                </div>

            </div>

        </form>

        <hr>

        @if(request()->filled('nik'))

            @if($pengaduans->count() > 0)

                <table class="table table-bordered table-striped">

                    <thead class="table-success">

                        <tr>

                            <th>No</th>
                            <th>Nomor Pengaduan</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($pengaduans as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nomor_pengaduan }}</td>

                            <td>{{ $item->judul }}</td>

                            <td>{{ $item->kategori }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>{{ $item->created_at->format('d-m-Y') }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="alert alert-danger">

                    Pengaduan dengan NIK tersebut tidak ditemukan.

                </div>

            @endif

        @endif

    </div>

</div>

@endsection