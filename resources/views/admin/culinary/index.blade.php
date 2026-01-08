{{--
    View: admin/culinary/index
    Fungsi: Menampilkan daftar tempat kuliner untuk manajemen admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Kuliner')
@section('page_title', 'Kelola Tempat Kuliner')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-utensils"></i> Daftar Tempat Kuliner</span>
            <a href="{{ route('admin.culinary.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Kuliner
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($culinaryPlaces->isEmpty())
            <div class="alert alert-info">Belum ada tempat kuliner. <a href="{{ route('admin.culinary.create') }}">Buat yang baru</a></div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Destinasi</th>
                            <th>Rating</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($culinaryPlaces as $culinary)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $culinary->name }}</strong><br>
                                    <small class="text-muted">{{ $culinary->slug }}</small>
                                </td>
                                <td>{{ $culinary->destination_id ? \App\Models\Destination::find($culinary->destination_id)->name ?? 'N/A' : 'N/A' }}</td>
                                <td><i class="fas fa-star" style="color: #fbbc04;"></i> {{ $culinary->rating }}/5</td>
                                <td>
                                    <a href="{{ route('admin.culinary.edit', $culinary) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.culinary.destroy', $culinary) }}" method="POST" style="display:inline;" class="delete-form">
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
                {{ $culinaryPlaces->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>
@endsection
