{{--
    View: admin/packages/index
    Fungsi: Menampilkan daftar paket wisata untuk manajemen admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Paket Wisata')
@section('page_title', 'Kelola Paket Wisata')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-box"></i> Daftar Paket Wisata</span>
            <a href="{{ route('admin.packages.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Paket
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($packages->isEmpty())
            <div class="alert alert-info">Belum ada paket wisata. <a href="{{ route('admin.packages.create') }}">Buat yang baru</a></div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Paket</th>
                            <th>Destinasi</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($packages as $package)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $package->name }}</strong><br>
                                    <small class="text-muted">{{ $package->slug }}</small>
                                </td>
                                <td>{{ $package->destination_id ? \App\Models\Destination::find($package->destination_id)->name ?? 'N/A' : 'N/A' }}</td>
                                <td><span class="badge bg-info">{{ $package->duration }} hari</span></td>
                                <td><strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" style="display:inline;" class="delete-form">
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
                {{ $packages->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>
@endsection
