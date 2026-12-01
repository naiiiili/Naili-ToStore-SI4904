
@extends('customer.layouts.app')

@section('title', 'Daftar Ekspedisi')

@section('content')

    <div class="page-header">
        <div>
            <h1>Daftar Ekspedisi</h1>
            <p>Pilih jasa pengiriman untuk melihat detailnya.</p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Ekspedisi</th>
                    <th>Layanan</th>
                    <th>Zona</th>
                    <th>Tarif</th>
                    <th>Estimasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama_ekspedisi }}</td>
                        <td>{{ $item->layanan }}</td>
                        <td>{{ $item->zona }}</td>
                        <td>Rp{{ number_format($item->tarif, 0, ',', '.') }}</td>
                        <td>{{ $item->estimasi }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('customer.ekspedisi.show', $item->id) }}" class="btn-detail">Detail</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-data">
                            Belum ada data ekspedisi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $data->links() }}
    </div>

@endsection
