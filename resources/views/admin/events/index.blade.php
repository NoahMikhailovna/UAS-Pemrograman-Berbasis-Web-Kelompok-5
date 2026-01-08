{{--
    View: admin/events/index
    Fungsi: Menampilkan daftar event budaya untuk manajemen admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Acara Budaya')
@section('page_title', 'Kelola Acara Budaya')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-calendar"></i> Daftar Acara Budaya</span>
            <a href="{{ route('admin.events.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Acara
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($events->isEmpty())
            <div class="alert alert-info">Belum ada acara budaya. <a href="{{ route('admin.events.create') }}">Buat yang baru</a></div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Acara</th>
                            <th>Destinasi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $event->name }}</strong><br>
                                    <small class="text-muted">{{ $event->slug }}</small>
                                </td>
                                <td>{{ $event->destination_id ? \App\Models\Destination::find($event->destination_id)->name ?? 'N/A' : 'N/A' }}</td>
                                <td>{{ $event->date_format }}</td>
                                <td>
                                    @if($event->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" style="display:inline;" class="delete-form">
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
                {{ $events->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>
@endsection
