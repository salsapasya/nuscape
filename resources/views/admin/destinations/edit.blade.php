@extends('layouts.admin')

@section('page_title', 'Edit Destinasi Wisata')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    @if($errors->any())
        <div class="alert alert-danger rounded-3 mb-4">
            <div class="fw-bold mb-1">Perubahan gagal disimpan, periksa bagian berikut:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="editDestinationForm" action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Destinasi <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $destination->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Wisata <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $destination->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga Tiket Masuk (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="ticket_price" min="0" class="form-control @error('ticket_price') is-invalid @enderror" value="{{ old('ticket_price', $destination->ticket_price) }}" required>
                @error('ticket_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                <input type="text" name="opening_hours" class="form-control @error('opening_hours') is-invalid @enderror" value="{{ old('opening_hours', $destination->opening_hours) }}" required>
                @error('opening_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $destination->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Destinasi <span class="text-danger">*</span></label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $destination->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
                <input type="text" id="latInput" name="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $destination->latitude) }}" required>
                @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
                <input type="text" id="lngInput" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $destination->longitude) }}" required>
                @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <div id="admin-picker-map" class="rounded-3 border" style="height: 260px;"></div>
                <div class="form-text">Klik pada peta, geser pin lokasi, atau tempel koordinat dari Google Maps.</div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Fasilitas Tersedia</label>
                <div class="row g-2">
                    @foreach($facilities as $facility)
                        <div class="col-md-4 col-lg-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="facilities[]" value="{{ $facility->id }}" id="fac_{{ $facility->id }}"
                                    {{ in_array($facility->id, old('facilities', $selectedFacilities)) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="fac_{{ $facility->id }}">{{ $facility->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">
                    Ganti Foto Utama (Opsional)
                    <span id="previewBadge" class="badge bg-success-subtle text-success border border-success-subtle ms-2 d-none">
                        Pratinjau Foto Baru
                    </span>
                </label>
                <div class="mb-2">
                    <img id="mainImagePreview"
                         src="{{ $destination->main_image ? asset('destinations/' . basename($destination->main_image)) : asset('images/default-wisata.jpg') }}"
                         onerror="if(!this.dataset.triedStorage){this.dataset.triedStorage=1;this.src='{{ $destination->main_image ? asset('storage/destinations/' . basename($destination->main_image)) : asset('images/default-wisata.jpg') }}';}else{this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';}"
                         alt="{{ $destination->name }}"
                         class="rounded-3 border object-fit-cover"
                         style="height: 130px; min-width: 180px; max-width: 100%;">
                </div>
                <input type="file"
                       id="mainImageInput"
                       name="main_image"
                       class="form-control @error('main_image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">
                @error('main_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-nuscape">Perbarui Destinasi</button>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('editDestinationForm');
        const latInput = document.getElementById('latInput');
        const lngInput = document.getElementById('lngInput');

        function normalizeSingleCoord(val) {
            return String(val).trim().replace(',', '.');
        }

        const initLat = parseFloat(normalizeSingleCoord(latInput.value)) || -8.1724;
        const initLng = parseFloat(normalizeSingleCoord(lngInput.value)) || 113.7007;

        const map = L.map('admin-picker-map').setView([initLat, initLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const pinIcon = L.divIcon({
            className: 'custom-map-pin',
            html: '<i class="bi bi-geo-alt-fill" style="font-size: 2rem; color: #e05279; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.35));"></i>',
            iconSize: [32, 32],
            iconAnchor: [16, 32]
        });

        let marker = L.marker([initLat, initLng], {
            draggable: true,
            icon: pinIcon
        }).addTo(map);

        function updateInputs(lat, lng) {
            latInput.value = Number(lat).toFixed(7);
            lngInput.value = Number(lng).toFixed(7);
        }

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        function syncMapFromInputs() {
            const rawLat = String(latInput.value).trim();
            // Jika menempel pasangan koordinat Google Maps sekaligus: "-8.0784353, 113.6917260"
            if (rawLat.includes(',')) {
                const parts = rawLat.split(',').map(s => s.trim());
                if (parts.length === 2 && !isNaN(parseFloat(parts[0])) && !isNaN(parseFloat(parts[1]))) {
                    latInput.value = parts[0];
                    lngInput.value = parts[1];
                }
            }

            const lat = parseFloat(normalizeSingleCoord(latInput.value));
            const lng = parseFloat(normalizeSingleCoord(lngInput.value));

            if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng], map.getZoom());
            }
        }

        latInput.addEventListener('input', syncMapFromInputs);
        lngInput.addEventListener('input', syncMapFromInputs);

        if (form) {
            form.addEventListener('submit', function () {
                syncMapFromInputs();
                latInput.value = normalizeSingleCoord(latInput.value);
                lngInput.value = normalizeSingleCoord(lngInput.value);
            });
        }

        setTimeout(() => map.invalidateSize(), 200);

        const mainImageInput = document.getElementById('mainImageInput');
        const mainImagePreview = document.getElementById('mainImagePreview');
        const previewBadge = document.getElementById('previewBadge');

        if (mainImageInput && mainImagePreview) {
            mainImageInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        mainImagePreview.src = ev.target.result;
                        if (previewBadge) {
                            previewBadge.classList.remove('d-none');
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
