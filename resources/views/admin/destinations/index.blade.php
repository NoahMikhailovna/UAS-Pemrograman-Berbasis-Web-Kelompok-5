{{--
    View: admin/destinations/index
    Fungsi: Menampilkan daftar destinasi untuk dikelola admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Destinasi')
@section('page_title', 'Kelola Destinasi')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-map-marker-alt"></i> Daftar Destinasi</span>
            <a href="{{ route('admin.destinations.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Destinasi
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($destinations->isEmpty())
            <div class="alert alert-info">Belum ada destinasi. <a href="{{ route('admin.destinations.create') }}">Buat yang baru</a></div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Rating</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinations as $destination)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $destination->name }}</strong><br>
                                    <small class="text-muted">{{ $destination->slug }}</small>
                                </td>
                                <td><span class="badge bg-primary">{{ ucfirst($destination->category) }}</span></td>
                                <td><i class="fas fa-star" style="color: #fbbc04;"></i> {{ $destination->rating }}/5</td>
                                <td>{{ Str::limit($destination->description, 50) }}</td>
                                <td>
                                    <a href="{{ route('admin.destinations.edit', $destination) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.destinations.destroy', $destination) }}" method="POST" style="display:inline;" class="delete-form">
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
                {{ $destinations->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>
@endsection
