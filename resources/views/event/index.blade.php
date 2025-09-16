@extends('layouts.app')

@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Event & Informasi</h4>
            <small class="text-muted">Database / Event & Informasi</small>
        </div>
        <form method="GET" action="{{ route('submit-event.index') }}" class="d-flex mt-2 mt-md-0">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Cari event">
            <button class="btn btn-warning" type="submit">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>
    </div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahEventModal">
            Tambah Event
        </button>
    </div>

    {{-- Tabel Data --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($informations as $index => $info)
                    <tr>
                        <td>{{ ($informations->currentPage() - 1) * $informations->perPage() + $loop->iteration }}</td>
                        <td>{{ $info->title }}</td>
                        <td>{{ $info->created_at->format('d M Y') }}</td>
                        <td>
                            @if($info->image)
                                <img src="{{ asset('storage/' . $info->image) }}" alt="Event" width="80" class="rounded">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('submit-event.show', $info->id) }}" class="btn btn-sm btn-primary">Detail</a>
                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editEventModal{{ $info->id }}">Edit</button>
                            <form action="{{ route('submit-event.destroy', $info->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="editEventModal{{ $info->id }}" tabindex="-1" aria-labelledby="editEventModalLabel{{ $info->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                            <form action="{{ route('submit-event.update', $info->id) }}" method="POST" enctype="multipart/form-data">
                              @csrf
                              @method('PUT')
                              <div class="modal-header">
                                <h5 class="modal-title" id="editEventModalLabel{{ $info->id }}">Edit Event</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="mb-3">
                                  <label>Judul</label>
                                  <input type="text" name="title" value="{{ $info->title }}" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                  <label>Konten</label>
                                  <textarea name="content" rows="4" class="form-control" required>{{ $info->content }}</textarea>
                                </div>
                                <div class="mb-3">
                                  <label>Gambar</label><br>
                                  @if($info->image)
                                    <img src="{{ asset('storage/' . $info->image) }}" alt="Event" width="100" class="mb-2">
                                  @endif
                                  <input type="file" name="image" class="form-control">
                                  <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data event.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Menampilkan {{ $informations->firstItem() }} sampai {{ $informations->lastItem() }} dari total {{ $informations->total() }} data
                </small>
                {{ $informations->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Event --}}
<div class="modal fade" id="tambahEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('submit-event.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Konten</label>
                    <textarea name="content" rows="4" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Gambar</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
        </form>
    </div>
</div>

@endsection
