@extends('layouts.app')

@section('title', $destination->name . ' — NUSCAPE')

@section('content')
@php
    $heroImg = $destination->main_image
        ? route('destinations.photo', ['file' => basename($destination->main_image)])
        : asset('images/hero-bg.png');
    $lat = trim((string) ($destination->latitude ?? '-8.4278'));
    $lng = trim((string) ($destination->longitude ?? '113.5553'));
@endphp

<style>
    .gallery-item-trigger {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .gallery-item-trigger:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(19, 60, 41, 0.12);
    }
    .gallery-item-trigger img {
        transition: transform 0.3s ease;
    }
    .gallery-item-trigger:hover img {
        transform: scale(1.03);
    }
</style>

<section class="position-relative text-white py-5"
         style="min-height: 400px; background: linear-gradient(180deg, rgba(19,60,41,0.45) 0%, rgba(19,60,41,0.92) 100%), url('{{ $heroImg }}') center/cover no-repeat; display: flex; align-items: flex-end;">
    <div class="container py-3">
        <a href="{{ route('destinations.index') }}" class="btn btn-outline-blush btn-sm rounded-pill px-3 mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
        <div class="mb-2">
            <span class="badge rounded-pill px-3 py-2" style="background: #fce7f3; color: #e05279; font-weight: 600;">
                {{ $destination->category->name ?? 'Wisata Jember' }}
            </span>
        </div>
        <h1 class="display-4 fw-bold mb-2" style="font-family: var(--font-serif);">
            {{ $destination->name }}
        </h1>
        <p class="mb-0" style="color: #fbcfe8;">
            <i class="bi bi-geo-alt-fill me-1"></i> {{ $destination->address }}
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card bg-white p-4 p-md-5 mb-4">
                <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2" style="width: fit-content;">TENTANG DESTINASI</span>
                <h2 class="h3 fw-bold text-nuscape mb-3">Deskripsi & Daya Tarik</h2>
                <p class="text-secondary lh-lg mb-4" style="white-space: pre-line;">
                    {{ $destination->description }}
                </p>

                @if($destination->facilities->isNotEmpty())
                    <hr style="border-color: rgba(224, 82, 121, 0.16);">
                    <h3 class="h4 fw-bold text-nuscape mb-3">Fasilitas Tersedia</h3>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($destination->facilities as $facility)
                            <span class="badge badge-green-soft rounded-pill px-3 py-2 fs-6 fw-normal">
                                <i class="bi bi-check-circle-fill text-pink-rose me-1"></i> {{ $facility->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($destination->galleries->isNotEmpty())
                <div class="card bg-white p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h4 fw-bold text-nuscape mb-0">Galeri Foto</h3>
                        <small class="text-muted">Klik foto untuk memperbesar</small>
                    </div>
                    <div class="row g-3">
                        @foreach($destination->galleries as $gallery)
                            @php
                                $rawGalleryImg = trim((string) ($gallery->image ?? ''));
                                $cleanGalleryImg = preg_replace('#^(public/|storage/)#i', '', ltrim(str_replace('\\', '/', $rawGalleryImg), '/'));
                                if ($rawGalleryImg === '' || str_ends_with(strtolower($rawGalleryImg), '.svg') || basename($rawGalleryImg) === 'default-wisata.jpg') {
                                    $gallerySrc = asset('images/default-wisata.jpg');
                                } elseif (str_starts_with($rawGalleryImg, 'http://') || str_starts_with($rawGalleryImg, 'https://')) {
                                    $gallerySrc = $rawGalleryImg;
                                } elseif (is_file(public_path($cleanGalleryImg))) {
                                    $gallerySrc = asset($cleanGalleryImg);
                                } elseif (is_file(public_path('images/' . basename($cleanGalleryImg)))) {
                                    $gallerySrc = asset('images/' . basename($cleanGalleryImg));
                                } else {
                                    $gallerySrc = asset('storage/' . $cleanGalleryImg);
                                }
                                $hasCaption = filled($gallery->caption);
                            @endphp
                            <div class="col-6 col-md-4">
                                <div class="border rounded-4 overflow-hidden h-100 d-flex flex-column bg-white gallery-item-trigger"
                                     role="button"
                                     data-bs-toggle="modal"
                                     data-bs-target="#galleryModal"
                                     data-index="{{ $loop->index }}"
                                     data-image="{{ $gallerySrc }}"
                                     data-caption="{{ $gallery->caption ?? '' }}"
                                     style="cursor: pointer;">
                                    <div class="overflow-hidden {{ $hasCaption ? '' : 'flex-grow-1' }}"
                                         style="{{ $hasCaption ? 'height: 175px;' : 'min-height: 175px;' }}">
                                        <img src="{{ $gallerySrc }}"
                                             onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                                             alt="{{ $gallery->caption ?: $destination->name }}"
                                             class="w-100 h-100 object-fit-cover">
                                    </div>
                                    @if($hasCaption)
                                        <div class="p-2 px-3 bg-white border-top d-flex align-items-center">
                                            <small class="text-muted lh-sm">{{ $gallery->caption }}</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card bg-white p-4">
                <h3 class="h4 fw-bold text-nuscape mb-3">Peta Lokasi</h3>
                <div id="detail-map"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-white p-4 sticky-top" style="top: 90px;">
                <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2" style="width: fit-content;">INFORMASI KUNJUNGAN</span>
                <h3 class="h4 fw-bold text-nuscape mb-4">Detail Tiket & Jam Buka</h3>

                <div class="p-3 rounded-4 mb-3" style="background: #fdf2f6; border: 1px solid rgba(224, 82, 121, 0.18);">
                    <div class="small text-muted">Harga Tiket Masuk</div>
                    <div class="fs-4 fw-bold text-pink-rose">
                        {{ $destination->ticket_price > 0 ? 'Rp ' . number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}
                    </div>
                </div>

                <div class="p-3 rounded-4 mb-4" style="background: #e8f3ed;">
                    <div class="small text-muted">Jam Operasional</div>
                    <div class="fw-bold text-nuscape">
                        <i class="bi bi-clock me-1"></i>
                        {{ $destination->opening_hours ?? '07.00 - 17.00 WIB' }}
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $lat }},{{ $lng }}"
                       target="_blank" rel="noopener noreferrer" class="btn btn-nuscape py-2 rounded-pill">
                        <i class="bi bi-cursor-fill me-1"></i> Petunjuk Arah
                    </a>

                    @auth
                        @if((auth()->user()->role ?? '') === 'admin')
                            <a href="{{ route('admin.destinations.edit', $destination) }}"
                               class="btn btn-outline-blush text-pink-rose py-2 rounded-pill"
                               style="border-color: #f9a8d4; color: #e05279 !important;">
                                <i class="bi bi-pencil-square me-1"></i> Edit Data Destinasi
                            </a>
                        @else
                            <a href="{{ route('user.reports.create', ['destination_id' => $destination->id]) }}"
                               class="btn btn-outline-blush text-pink-rose py-2 rounded-pill"
                               style="border-color: #f9a8d4; color: #e05279 !important;">
                                <i class="bi bi-flag me-1"></i> Laporkan Pembaruan Info
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="btn btn-outline-secondary py-2 rounded-pill small">
                            Masuk untuk Melaporkan Koreksi Info
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow">
            <div class="modal-header border-0 py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="modal-title fw-bold text-nuscape mb-0">{{ $destination->name }}</h6>
                    <span id="galleryModalCounter" class="badge badge-green-soft rounded-pill"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 bg-dark text-center position-relative">
                <button type="button" id="galleryPrevBtn"
                        class="btn btn-light rounded-circle position-absolute top-50 start-0 translate-middle-y ms-3 shadow d-flex align-items-center justify-content-center"
                        aria-label="Foto sebelumnya"
                        style="width: 40px; height: 40px; opacity: 0.9; z-index: 5;">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <img id="galleryModalImage" src="" alt="{{ $destination->name }}" class="img-fluid w-100" style="max-height: 75vh; object-fit: contain;">

                <button type="button" id="galleryNextBtn"
                        class="btn btn-light rounded-circle position-absolute top-50 end-0 translate-middle-y me-3 shadow d-flex align-items-center justify-content-center"
                        aria-label="Foto berikutnya"
                        style="width: 40px; height: 40px; opacity: 0.9; z-index: 5;">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
            <div id="galleryModalFooter" class="modal-footer border-0 justify-content-start bg-white py-3 px-4 d-none">
                <p id="galleryModalCaption" class="small text-dark fw-medium mb-0"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = parseFloat("{{ $lat }}") || -8.4278;
        const lng = parseFloat("{{ $lng }}") || 113.5553;
        const map = L.map('detail-map').setView([lat, lng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const pinIcon = L.divIcon({
            className: 'custom-map-pin',
            html: '<i class="bi bi-geo-alt-fill" style="font-size: 2.2rem; color: #e05279; filter: drop-shadow(0 3px 6px rgba(0,0,0,0.35));"></i>',
            iconSize: [34, 34],
            iconAnchor: [17, 34],
            popupAnchor: [0, -32]
        });

        L.marker([lat, lng], { icon: pinIcon }).addTo(map)
            .bindPopup(@json($destination->name))
            .openPopup();

        setTimeout(() => map.invalidateSize(), 250);

        const galleryModal = document.getElementById('galleryModal');
        const triggers = Array.from(document.querySelectorAll('.gallery-item-trigger'));
        const modalImage = document.getElementById('galleryModalImage');
        const modalFooter = document.getElementById('galleryModalFooter');
        const modalCaption = document.getElementById('galleryModalCaption');
        const modalCounter = document.getElementById('galleryModalCounter');
        const prevBtn = document.getElementById('galleryPrevBtn');
        const nextBtn = document.getElementById('galleryNextBtn');

        let currentGalleryIndex = 0;

        function showGallerySlide(index) {
            if (triggers.length === 0) return;

            currentGalleryIndex = (index + triggers.length) % triggers.length;
            const activeItem = triggers[currentGalleryIndex];
            const imgEl = activeItem.querySelector('img');
            const imageSrc = (imgEl && imgEl.currentSrc) ? imgEl.currentSrc : activeItem.getAttribute('data-image');
            const captionText = (activeItem.getAttribute('data-caption') || '').trim();

            modalImage.src = imageSrc;
            modalImage.alt = captionText || @json($destination->name);
            modalCounter.textContent = `${currentGalleryIndex + 1} / ${triggers.length}`;

            if (captionText !== '') {
                modalCaption.textContent = captionText;
                modalFooter.classList.remove('d-none');
            } else {
                modalCaption.textContent = '';
                modalFooter.classList.add('d-none');
            }
        }

        if (galleryModal && triggers.length > 0) {
            const hasMultiple = triggers.length > 1;
            prevBtn.classList.toggle('d-none', !hasMultiple);
            nextBtn.classList.toggle('d-none', !hasMultiple);

            galleryModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) return;

                const clickedIndex = parseInt(trigger.getAttribute('data-index'), 10);
                showGallerySlide(isNaN(clickedIndex) ? 0 : clickedIndex);
            });

            prevBtn.addEventListener('click', function () {
                showGallerySlide(currentGalleryIndex - 1);
            });

            nextBtn.addEventListener('click', function () {
                showGallerySlide(currentGalleryIndex + 1);
            });

            document.addEventListener('keydown', function (event) {
                if (!galleryModal.classList.contains('show') || !hasMultiple) return;

                if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    showGallerySlide(currentGalleryIndex + 1);
                } else if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    showGallerySlide(currentGalleryIndex - 1);
                }
            });
        }
    });
</script>
@endpush    
