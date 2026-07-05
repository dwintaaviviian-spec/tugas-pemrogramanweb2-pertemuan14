@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container">
    <h1 class="mb-4">
        <i class="bi bi-receipt"></i> Detail Transaksi
    </h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary text-white">
            Informasi Transaksi
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Kode Transaksi</th>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                </tr>

                <tr>
                    <th>Nama Anggota</th>
                    <td>{{ $transaksi->anggota->nama }}</td>
                </tr>

                <tr>
                    <th>Judul Buku</th>
                    <td>{{ $transaksi->buku->judul }}</td>
                </tr>

                <tr>
                    <th>Tanggal Pinjam</th>
                    <td>{{ $transaksi->tanggal_pinjam->format('d/m/Y') }}</td>
                </tr>

                <tr>
                    <th>Tanggal Kembali</th>
                    <td>{{ $transaksi->tanggal_kembali->format('d/m/Y') }}</td>
                </tr>

                <tr>
                    <th>Tanggal Dikembalikan</th>
                    <td>
                        @if ($transaksi->tanggal_dikembalikan)
                            {{ $transaksi->tanggal_dikembalikan->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>{!! $transaksi->status_badge !!}</td>
                </tr>

                <tr>
                    <th>Keterlambatan</th>
                    <td>
                        @if ($transaksi->terlambat > 0)
                            {{ $transaksi->terlambat }} hari
                        @else
                            Tidak terlambat
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Total Denda</th>
                    <td>
                        <strong>Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</strong>
                    </td>
                </tr>

                <tr>
                    <th>Keterangan</th>
                    <td>{{ $transaksi->keterangan ?? '-' }}</td>
                </tr>
            </table>

            <div class="d-flex justify-content-between">
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                @if ($transaksi->status == 'Dipinjam')
                    <form action="{{ route('transaksi.kembalikan', $transaksi->id) }}" method="POST"
                          onsubmit="return confirm('Yakin buku ini sudah dikembalikan?')">
                        @csrf
                        @method('PUT')

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Kembalikan Buku
                        </button>
                    </form>
                @else
                    <button class="btn btn-success" disabled>
                        <i class="bi bi-check-circle"></i> Buku Sudah Dikembalikan
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection