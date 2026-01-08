{{--
    View: admin/gallery/index
    Fungsi: Menampilkan daftar foto galeri untuk manajemen admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Kelola Galeri Foto')
@section('page_title', 'Kelola Galeri Foto')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span><i class="fas fa-images"></i> Daftar Foto</span>
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Foto
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($photos->isEmpty())
            <div class="alert alert-info">Belum ada foto. <a href="{{ route('admin.gallery.create') }}">Buat yang baru</a></div>
        @else
            <div class="row">
                @foreach($photos as $photo)
                    <div class="col-md-3">
                        <div class="card">
                            <img src="{{ $photo->image_url }}" class="card-img-top" alt="{{ $photo->title }}">
                            <div class="card-body">
                                <h6 class="card-title">{{ $photo->title }}</h6>
                                <p class="card-text"><small class="text-muted">{{ $photo->description ? Str::limit($photo->description, 40) : '' }}</small></p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.gallery.edit', $photo->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="deletePhoto({{ $photo->id }})"><i class="fas fa-trash"></i> Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <nav>
                {{ $photos->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </div>
</div>

<script>
function deletePhoto(photoId) {
    if (confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/gallery/' + photoId;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
        
        form.innerHTML = `
            <input type="hidden" name="_token" value="${csrfToken}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
