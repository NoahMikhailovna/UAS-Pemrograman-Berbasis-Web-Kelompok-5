{{--
    View: admin/accommodations/index
    Fungsi: Menampilkan daftar penginapan untuk manajemen admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Akomodasi')
@section('page_title', 'Kelola Akomodasi')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-hotel"></i> Daftar Akomodasi</span>
            <a href="{{ route('admin.accommodations.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Akomodasi
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($accommodations->isEmpty())
            <div class="alert alert-info">Belum ada akomodasi. <a href="{{ route('admin.accommodations.create') }}">Buat yang baru</a></div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Destinasi</th>
                            <th>Tipe</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accommodations as $accommodation)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $accommodation->name }}</strong><br>
                                    <small class="text-muted">{{ $accommodation->slug }}</small>
                                </td>
                                <td>{{ $accommodation->destination_id ? \App\Models\Destination::find($accommodation->destination_id)->name ?? 'N/A' : 'N/A' }}</td>
                                <td><span class="badge bg-info">{{ $accommodation->type }}</span></td>
                                <td><strong>Rp {{ number_format($accommodation->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    <a href="{{ route('admin.accommodations.edit', $accommodation) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.accommodations.destroy', $accommodation) }}" method="POST" style="display:inline;" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <nav>
                {{ $accommodations->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>
@endsection
