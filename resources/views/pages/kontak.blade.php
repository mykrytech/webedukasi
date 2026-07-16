@extends('layouts.app')

@section('title', 'Kontak Kami')
@section('description', 'Hubungi tim KKN untuk informasi lebih lanjut mengenai program edukasi pengelolaan sampah.')

@section('content')
<section class="page-hero py-5">
    <div class="container text-center" data-aos="fade-down">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Kontak</li>
            </ol>
        </nav>
        <span class="badge-eco mb-2"><i class="fa-solid fa-envelope"></i> Kontak</span>
        <h1 class="fw-800">Hubungi Kami</h1>
        <p class="text-muted">Punya pertanyaan atau saran? Kirim pesan untuk kami!</p>
    </div>
</section>

<section class="py-4 pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="card-eco p-4">
                    <h4 class="fw-700 mb-4"><i class="fa-solid fa-paper-plane text-primary"></i> Kirim Pesan</h4>

                    <form action="{{ route('kontak.store') }}" method="POST" id="contactForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-600">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan nama anda">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan email anda">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">No. Telepon (Opsional)</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Subjek</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control @error('subject') is-invalid @enderror" placeholder="Topik pesan">
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-600">Pesan</label>
                                <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Tulis pesan kamu di sini...">{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-eco-primary btn-lg w-100">
                                    <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="card-eco p-4 mb-4">
                    <h5 class="fw-700 mb-3"><i class="fa-solid fa-location-dot text-danger"></i> Informasi Kontak</h5>
                    <ul class="list-unstyled contact-info-list">
                        <li><i class="fa-solid fa-envelope"></i> {{ $settings['email'] ?? '[email protected]' }}</li>
                        <li><i class="fa-solid fa-phone"></i> {{ $settings['phone'] ?? '0812-3456-7890' }}</li>
                        <li><i class="fa-solid fa-location-dot"></i> {{ $settings['address'] ?? 'Kantor Desa, Indonesia' }}</li>
                    </ul>
                </div>

                <div class="card-eco p-2 mb-4">
                    <iframe
                        src="https://www.google.com/maps?q={{ urlencode($settings['address'] ?? 'Indonesia') }}&output=embed"
                        width="100%" height="250" style="border:0; border-radius:16px;" allowfullscreen loading="lazy">
                    </iframe>
                </div>

                <div class="card-eco p-4 text-center">
                    <h6 class="fw-700 mb-3"><i class="fa-solid fa-qrcode text-success"></i> Scan untuk Kunjungi Website</h6>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode(route('home')) }}"
                         alt="QR Code Website" class="img-fluid" width="180" height="180">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Terkirim!',
            text: @json(session('success')),
            confirmButtonColor: '#22C55E'
        });
    @endif
</script>
@endpush
