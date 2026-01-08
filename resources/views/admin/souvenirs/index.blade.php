{{--
    View: admin/souvenirs/index
    Fungsi: Menampilkan daftar oleh-oleh untuk admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Oleh-oleh')
@section('page_title', 'Kelola Oleh-oleh')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-gift"></i> Daftar Oleh-oleh</span>
            <a href="{{ route('admin.souvenirs.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Oleh-oleh
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($souvenirs->isEmpty())
            <div class="alert alert-info">Belum ada oleh-oleh. <a href="{{ route('admin.souvenirs.create') }}">Buat yang baru</a></div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Destinasi</th>
                            <th>Harga</th>
                            <th>Bahan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($souvenirs as $souvenir)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $souvenir->name }}</strong><br>
                                    <small class="text-muted">{{ $souvenir->slug }}</small>
                                </td>
                                <td>{{ $souvenir->destination_id ? \App\Models\Destination::find($souvenir->destination_id)->name ?? 'N/A' : 'N/A' }}</td>
                                <td><strong>Rp {{ number_format($souvenir->price, 0, ',', '.') }}</strong></td>
                                <td>{{ is_array($souvenir->materials) ? implode(', ', $souvenir->materials) : $souvenir->materials }}</td>
                                <td>
                                    <a href="{{ route('admin.souvenirs.edit', $souvenir) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.souvenirs.destroy', $souvenir) }}" method="POST" style="display:inline;" class="delete-form">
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
                {{ $souvenirs->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>
@endsection
