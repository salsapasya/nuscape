@extends('layouts.admin')

@section('page_title', 'Kelola Destinasi Wisata')

@section('content')
<style>
    .admin-dest-table {
        width: 100%;
        min-width: 760px;
        table-layout: fixed;
    }
    .admin-dest-table thead th {
        background-color: #fdf2f6 !important;
        color: #374151;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-bottom: 1px solid #f3e8ee;
        padding: 0.85rem 1rem;
        white-space: nowrap;
        vertical-align: middle;
    }
    .admin-dest-table tbody td {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        overflow: hidden;
    }
    .admin-dest-table tbody tr:last-child td {
        border-bottom: none;
    }
</style>

<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <h5 class="fw-bold mb-0" style="font-family: var(--font-sans);">Daftar Destinasi Wisata</h5>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('admin.destinations.index') }}" method="GET" class="d-flex gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control form-control-sm rounded-3"
                       placeholder="Cari destinasi..."
                       style="width: 200px;">
                <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3 px-3">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.destinations.create') }}"
               class="btn btn-nuscape btn-sm rounded-3 px-3 py-2 fw-semibold text-nowrap">
                + Tambah Destinasi
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table admin-dest-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 46%;">Destinasi</th>
                    <th style="width: 24%;">Kategori</th>
                    <th style="width: 15%;">Harga Tiket</th>
                    <th class="text-end" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $destination)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <img src="{{ $destination->main_image ? asset('destinations/' . basename($destination->main_image)) : asset('images/default-wisata.jpg') }}"
                                     onerror="if(!this.dataset.triedStorage){this.dataset.triedStorage=1;this.src='{{ $destination->main_image ? asset('storage/destinations/' . basename($destination->main_image)) : asset('images/default-wisata.jpg') }}';}else{this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';}"
                                     alt="{{ $destination->name }}"
                                     class="rounded-3 border object-fit-cover flex-shrink-0"
                                     style="width: 56px; height: 42px;">
                                <div class="flex-grow-1 min-w-0 overflow-hidden">
                                    <div class="fw-bold text-dark text-truncate" title="{{ $destination->name }}">
                                        {{ $destination->name }}
                                    </div>
                                    <div class="text-muted small text-truncate" title="{{ $destination->address }}">
                                        {{ $destination->address }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 fw-medium text-truncate d-inline-block"
                                  style="max-width: 100%; background-color: #fdf2f6; color: #e05279;"
                                  title="{{ $destination->category->name ?? '-' }}">
                                {{ $destination->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge bg-secondary rounded-pill px-2 py-1 fw-semibold">
                                {{ $destination->formatted_price }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex flex-nowrap align-items-center gap-1">
                                <a href="{{ route('admin.destinations.edit', $destination) }}"
                                   class="btn btn-outline-primary btn-sm px-2">
                                    Edit
                                </a>
                                <form action="{{ route('admin.destinations.destroy', $destination) }}"
                                      method="POST"
                                      class="d-inline m-0"
                                      onsubmit="return confirm('Yakin ingin menghapus destinasi {{ addslashes($destination->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-2">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada data destinasi wisata.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($destinations->hasPages())
        <div class="mt-4 nuscape-pagination">
            {{ $destinations->links() }}
        </div>
    @endif
</div>
@endsection
