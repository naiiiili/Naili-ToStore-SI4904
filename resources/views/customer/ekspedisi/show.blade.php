
@extends('customer.layouts.app')

@section('title', 'Detail Ekspedisi')

@section('content')

    <div class="page-header">
        <div>
            <h1>Detail Ekspedisi</h1>
            <p>Informasi lengkap jasa pengiriman ToStore.</p>
        </div>

        <a href="{{ route('customer.ekspedisi.list') }}" class="btn-detail">
            Kembali
        </a>
    </div>

    <div class="table-container">
        <table>
            <tbody>
                <tr>
                    <th>Nama Ekspedisi</th>
                    <td>{{ $ekspedisi->nama_ekspedisi }}</td>
                </tr>
                <tr>
                    <th>Layanan</th>
                    <td>{{ $ekspedisi->layanan }}</td>
                </tr>
                <tr>
                    <th>Zona</th>
                    <td>{{ $ekspedisi->zona }}</td>
                </tr>
                <tr>
                    <th>Tarif</th>
                    <td>Rp{{ number_format($ekspedisi->tarif, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Estimasi</th>
                    <td>{{ $ekspedisi->estimasi }}</td>
                </tr>
            </tbody>
        </table>
    </div>

@endsection
