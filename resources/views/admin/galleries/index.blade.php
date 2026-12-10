@extends('layouts.admin')

@section('page_title', 'Manajemen Galeri Foto')

@section('content')
@if(!$selectedDestination)
    <div class="bg-white p-4 rounded-4 border shadow-sm">
        <div class="mb-4">
            <h5 class="fw-bold text-nuscape mb-1">Pilih Destinasi Wisata</h5>
            <p class="text-muted small mb-0">
                Pilih salah satu destinasi di bawah untuk melihat, menambah, atau menghapus foto pada galerinya.
            </p>
        </div>

        <div class="row g-3">
            @forelse($destinations as $dest)
                @php
                    $rawCover = trim((string) ($dest->main_image ?? ''));
                    $cleanCover = preg_replace('#^(public/|storage/)#i', '', ltrim(str_replace('\\', '/', $rawCover), '/'));
                    if ($rawCover === '' || str_ends_with(strtolower($rawCover), '.svg') || basename($rawCover) === 'default-wisata.jpg') {
                        $coverUrl = asset('images/default-wisata.jpg');
                    } elseif (str_starts_with($rawCover, 'http://') || str_starts_with($rawCover, 'https://')) {
                        $coverUrl = $rawCover;
                    } elseif (is_file(public_path($cleanCover))) {
                        $coverUrl = asset($cleanCover);
                    } elseif (is_file(public_path('images/' . basename($cleanCover)))) {
                        $coverUrl = asset('images/' . basename($cleanCover));
                    } else {
                        $coverUrl = asset('storage/' . $cleanCover);
                    }
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-4 overflow-hidden h-100 d-flex flex-column bg-white">
                        <div class="position-relative" style="height: 175px;">
                            <img src="{{ $coverUrl }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                                 alt="{{ $dest->name }}"
                                 class="w-100 h-100 object-fit-cover">
                            <span class="badge badge-pink-soft rounded-pill px-3 py-1 position-absolute top-0 end-0 m-3">
                                <i class="bi bi-images me-1"></i> {{ $dest->galleries_count }} Foto
                            </span>
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="badge badge-green-soft rounded-pill align-self-start mb-2">
                                {{ $dest->category->name ?? 'Wisata Jember' }}
                            </span>
                            <h6 class="fw-bold text-nuscape mb-1">{{ $dest->name }}</h6>
                            <p class="small text-muted flex-grow-1 mb-3">
                                {{ \Illuminate\Support\Str::limit($dest->address, 65) }}
                            </p>
                            <a href="{{ route('admin.galleries.index', ['destination_id' => $dest->id]) }}"
                               class="btn btn-nuscape btn-sm w-100">
                                <i class="bi bi-folder2-open me-1"></i> Kelola Galeri
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    Belum ada data destinasi wisata. Silakan tambahkan destinasi terlebih dahulu.
                </div>
            @endforelse
        </div>
    </div>
@else
    <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-4 border-bottom">
            <div>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Wisata
                </a>
                <h5 class="fw-bold text-nuscape mb-1">
                    Galeri Foto: {{ $selectedDestination->name }}
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-green-soft rounded-pill">{{ $selectedDestination->category->name ?? 'Wisata Jember' }}</span>
                    <span class="small text-muted">{{ $galleries->count() }} foto tersimpan</span>
                </div>
            </div>

            <form action="{{ route('admin.galleries.index') }}" method="GET" class="d-flex gap-2">
                <select name="destination_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ $dest->id === $selectedDestination->id ? 'selected' : '' }}>
                            {{ $dest->name }} ({{ $dest->galleries_count }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="destination_id" value="{{ $selectedDestination->id }}">

            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label for="gallery-images-input" class="form-label small fw-semibold text-nuscape">
                        Pilih Foto Galeri (Bisa Lebih dari 1)
                    </label>
                    <input type="file" id="gallery-images-input" name="images[]"
                           class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror @error('captions.*') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp" multiple required>
                    @error('images')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('captions.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-nuscape w-100">
                        <i class="bi bi-cloud-upload me-1"></i> Unggah ke Galeri
                    </button>
                </div>
            </div>

            <small class="text-muted d-block mt-2">
                Format yang didukung: JPG, JPEG, PNG, WEBP (maksimal 5 MB per foto). Setelah memilih foto, isi keterangan masing-masing foto pada kotak pratinjau di bawah.
            </small>

            <div id="gallery-preview-wrapper" class="mt-3 pt-3 border-top d-none">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small fw-semibold text-nuscape">
                        <i class="bi bi-eye me-1"></i> Pratinjau & Keterangan Per Foto (<span id="gallery-preview-count">0</span> file)
                    </span>
                    <button type="button" id="gallery-preview-clear" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="bi bi-x-circle me-1"></i> Batal Semua
                    </button>
                </div>
                <div id="gallery-preview-grid" class="row g-3"></div>
            </div>
        </form>
    </div>

    <div class="bg-white p-4 rounded-4 border shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3 pb-2 border-bottom">
            <h6 class="fw-bold text-nuscape mb-0">Daftar Foto di Galeri {{ $selectedDestination->name }}</h6>

            @if($galleries->isNotEmpty())
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="select-all-galleries" style="cursor: pointer;">
                        <label class="form-check-label small fw-semibold text-muted" for="select-all-galleries" style="cursor: pointer;">
                            Pilih Semua
                        </label>
                    </div>

                    <form id="bulk-delete-form" action="{{ route('admin.galleries.bulk-destroy') }}" method="POST"
                          onsubmit="return confirm('Hapus semua foto yang dicentang dari galeri ini?')">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="destination_id" value="{{ $selectedDestination->id }}">
                        <button type="submit" id="bulk-delete-btn" class="btn btn-sm btn-outline-danger rounded-pill px-3" disabled>
                            <i class="bi bi-trash me-1"></i> Hapus Terpilih (<span id="selected-gallery-count">0</span>)
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="row g-3">
            @forelse($galleries as $item)
                @php
                    $rawImg = trim((string) ($item->image ?? ''));
                    $cleanImg = preg_replace('#^(public/|storage/)#i', '', ltrim(str_replace('\\', '/', $rawImg), '/'));
                    if ($rawImg === '' || str_ends_with(strtolower($rawImg), '.svg') || basename($rawImg) === 'default-wisata.jpg') {
                        $thumbUrl = asset('images/default-wisata.jpg');
                    } elseif (str_starts_with($rawImg, 'http://') || str_starts_with($rawImg, 'https://')) {
                        $thumbUrl = $rawImg;
                    } elseif (is_file(public_path($cleanImg))) {
                        $thumbUrl = asset($cleanImg);
                    } elseif (is_file(public_path('images/' . basename($cleanImg)))) {
                        $thumbUrl = asset('images/' . basename($cleanImg));
                    } else {
                        $thumbUrl = asset('storage/' . $cleanImg);
                    }
                @endphp
                <div class="col-md-6 col-lg-3">
                    <div class="border rounded-4 overflow-hidden h-100 d-flex flex-column gallery-manage-card transition">
                        <div class="position-relative">
                            <div class="position-absolute top-0 start-0 m-2 z-2 bg-white rounded-3 px-2 py-1 shadow-sm border">
                                <input type="checkbox"
                                       class="form-check-input gallery-select-checkbox m-0"
                                       name="gallery_ids[]"
                                       value="{{ $item->id }}"
                                       form="bulk-delete-form"
                                       title="Pilih foto ini"
                                       style="width: 1.15rem; height: 1.15rem; cursor: pointer;">
                            </div>

                            <img src="{{ $thumbUrl }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                                 alt="{{ $item->caption ?? $selectedDestination->name }}"
                                 class="w-100 object-fit-cover"
                                 style="height: 170px;">
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <p class="small text-muted flex-grow-1 mb-3">{{ $item->caption ?: 'Tanpa keterangan' }}</p>

                            <div class="d-flex gap-2">
                                <button type="button"
                                        class="btn btn-sm btn-outline-nuscape flex-grow-1 btn-edit-caption"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCaptionModal"
                                        data-update-url="{{ route('admin.galleries.update', $item) }}"
                                        data-caption="{{ $item->caption ?? '' }}"
                                        data-image="{{ $thumbUrl }}">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>

                                <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Foto">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    Belum ada foto di galeri {{ $selectedDestination->name }}. Silakan unggah foto melalui formulir di atas.
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="editCaptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow">
                <form id="editCaptionForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header border-0 pb-2">
                        <h6 class="modal-title fw-bold text-nuscape">Edit Keterangan Foto</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body pt-0">
                        <div class="rounded-3 overflow-hidden border mb-3 bg-light" style="height: 180px;">
                            <img id="editCaptionPreviewImg" src="" alt="Preview" class="w-100 h-100 object-fit-cover">
                        </div>
                        <label for="editCaptionInput" class="form-label small fw-semibold text-nuscape">Keterangan Foto</label>
                        <input type="text" id="editCaptionInput" name="caption" class="form-control"
                               maxlength="200" placeholder="Masukkan keterangan foto (kosongkan jika tanpa keterangan)">
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-nuscape rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Pratinjau unggah multi-foto bertahap + keterangan masing-masing foto
            const input = document.getElementById('gallery-images-input');
            const wrapper = document.getElementById('gallery-preview-wrapper');
            const grid = document.getElementById('gallery-preview-grid');
            const countLabel = document.getElementById('gallery-preview-count');
            const clearBtn = document.getElementById('gallery-preview-clear');

            let selectedItems = [];
            let objectUrls = [];

            function syncInputFiles() {
                const dataTransfer = new DataTransfer();
                selectedItems.forEach(item => dataTransfer.items.add(item.file));
                input.files = dataTransfer.files;
            }

            function renderPreview() {
                objectUrls.forEach(url => URL.revokeObjectURL(url));
                objectUrls = [];
                grid.innerHTML = '';

                if (selectedItems.length === 0) {
                    countLabel.textContent = '0';
                    wrapper.classList.add('d-none');
                    return;
                }

                countLabel.textContent = selectedItems.length;
                wrapper.classList.remove('d-none');

                selectedItems.forEach((item, index) => {
                    const url = URL.createObjectURL(item.file);
                    objectUrls.push(url);

                    const sizeKb = Math.round(item.file.size / 1024);
                    const sizeText = sizeKb >= 1024
                        ? (sizeKb / 1024).toFixed(2) + ' MB'
                        : sizeKb + ' KB';

                    const col = document.createElement('div');
                    col.className = 'col-12 col-sm-6 col-md-4 col-lg-3';

                    const card = document.createElement('div');
                    card.className = 'border rounded-3 overflow-hidden bg-light h-100 position-relative d-flex flex-column';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm btn-danger rounded-circle position-absolute top-0 end-0 m-2 d-flex align-items-center justify-content-center shadow-sm btn-remove-preview';
                    removeBtn.setAttribute('data-index', index);
                    removeBtn.title = 'Batalkan foto ini';
                    removeBtn.style.width = '28px';
                    removeBtn.style.height = '28px';
                    removeBtn.style.padding = '0';
                    removeBtn.innerHTML = '<i class="bi bi-x-lg" style="font-size: 0.75rem;"></i>';

                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = item.file.name;
                    img.className = 'w-100 object-fit-cover';
                    img.style.height = '140px';

                    const body = document.createElement('div');
                    body.className = 'p-2 bg-white border-top flex-grow-1 d-flex flex-column';

                    const fileNameEl = document.createElement('div');
                    fileNameEl.className = 'small fw-semibold text-truncate';
                    fileNameEl.title = item.file.name;
                    fileNameEl.textContent = item.file.name;

                    const sizeEl = document.createElement('div');
                    sizeEl.className = 'small text-muted mb-2';
                    sizeEl.textContent = sizeText;

                    const captionInput = document.createElement('input');
                    captionInput.type = 'text';
                    captionInput.name = 'captions[]';
                    captionInput.className = 'form-control form-control-sm mt-auto';
                    captionInput.placeholder = 'Keterangan foto #' + (index + 1) + ' (opsional)';
                    captionInput.maxLength = 200;
                    captionInput.value = item.caption;
                    captionInput.addEventListener('input', function () {
                        selectedItems[index].caption = this.value;
                    });

                    body.appendChild(fileNameEl);
                    body.appendChild(sizeEl);
                    body.appendChild(captionInput);

                    card.appendChild(removeBtn);
                    card.appendChild(img);
                    card.appendChild(body);
                    col.appendChild(card);
                    grid.appendChild(col);
                });
            }

            if (input) {
                input.addEventListener('change', function () {
                    const newFiles = Array.from(this.files || []);
                    newFiles.forEach(file => {
                        const isDuplicate = selectedItems.some(
                            existing =>
                                existing.file.name === file.name &&
                                existing.file.size === file.size &&
                                existing.file.lastModified === file.lastModified
                        );
                        if (!isDuplicate) {
                            selectedItems.push({ file: file, caption: '' });
                        }
                    });

                    syncInputFiles();
                    renderPreview();
                });
            }

            if (grid) {
                grid.addEventListener('click', function (e) {
                    const removeBtn = e.target.closest('.btn-remove-preview');
                    if (!removeBtn) return;

                    const index = parseInt(removeBtn.getAttribute('data-index'), 10);
                    if (!isNaN(index)) {
                        selectedItems.splice(index, 1);
                        syncInputFiles();
                        renderPreview();
                    }
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    selectedItems = [];
                    input.value = '';
                    renderPreview();
                });
            }

            // 2. Seleksi banyak foto untuk hapus sekaligus (Multiple Delete)
            const selectAllCheckbox = document.getElementById('select-all-galleries');
            const itemCheckboxes = Array.from(document.querySelectorAll('.gallery-select-checkbox'));
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const selectedCountSpan = document.getElementById('selected-gallery-count');

            function updateSelectionState() {
                const checkedCount = itemCheckboxes.filter(cb => cb.checked).length;

                if (selectedCountSpan) {
                    selectedCountSpan.textContent = checkedCount;
                }

                if (bulkDeleteBtn) {
                    bulkDeleteBtn.disabled = checkedCount === 0;
                    bulkDeleteBtn.classList.toggle('btn-danger', checkedCount > 0);
                    bulkDeleteBtn.classList.toggle('btn-outline-danger', checkedCount === 0);
                }

                if (selectAllCheckbox && itemCheckboxes.length > 0) {
                    selectAllCheckbox.checked = checkedCount === itemCheckboxes.length;
                    selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < itemCheckboxes.length;
                }

                itemCheckboxes.forEach(cb => {
                    const card = cb.closest('.gallery-manage-card');
                    if (card) {
                        card.classList.toggle('border-danger', cb.checked);
                        card.classList.toggle('border-2', cb.checked);
                    }
                });
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function () {
                    itemCheckboxes.forEach(cb => {
                        cb.checked = selectAllCheckbox.checked;
                    });
                    updateSelectionState();
                });
            }

            itemCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateSelectionState);
            });

            // 3. Modal Edit Keterangan Foto
            const editCaptionModal = document.getElementById('editCaptionModal');
            if (editCaptionModal) {
                editCaptionModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    const updateUrl = button.getAttribute('data-update-url');
                    const currentCaption = button.getAttribute('data-caption') || '';
                    const imageUrl = button.getAttribute('data-image') || '';

                    document.getElementById('editCaptionForm').setAttribute('action', updateUrl);
                    document.getElementById('editCaptionInput').value = currentCaption;
                    document.getElementById('editCaptionPreviewImg').src = imageUrl;
                });
            }
        });
    </script>
@endif
@endsection
