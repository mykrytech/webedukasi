@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Pengaturan</li>
@endsection

@section('content')
<div class="admin-card"
     data-lock-type="setting"
     data-lock-id="1"
     data-lock-heartbeat="{{ route('admin.locks.heartbeat') }}"
     data-lock-release="{{ route('admin.locks.release') }}">
    <h5 class="fw-700 mb-4">Pengaturan Website</h5>
    @include('admin.partials.edit-lock-banner')

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        {{-- Dipakai SettingController::currentSettingsVersion() untuk deteksi konflik --}}
        <input type="hidden" name="_lock_version" value="{{ $lockVersion }}">

        {{--
            PENTING: setiap tombol tab WAJIB type="button".
            Tanpa itu, <button> di dalam <form> otomatis berperilaku sebagai
            tombol submit (default HTML). Akibatnya, begitu pengguna klik tab
            "Kontak" (atau tab lain), seluruh form langsung ter-submit dan
            halaman reload — memunculkan alert "Berhasil diperbarui" padahal
            pengguna belum sempat mengisi apa pun, dan perubahan yang sedang
            diketik jadi hilang / seolah tidak bisa disimpan.
        --}}
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabUmum">Umum</button></li>
            <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabDesa">Tentang Desa</button></li>
            <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabKontak">Kontak</button></li>
            <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSeo">SEO</button></li>
        </ul>

        @php
            $get = fn ($key, $default = '') => optional(collect($settings->flatten())->firstWhere('key', $key))->value ?? $default;
        @endphp

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tabUmum">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-600">Nama Website</label>
                        <input type="text" name="site_name" value="{{ old('site_name', $get('site_name', 'Petualangan Si Eco')) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">Tagline</label>
                        <input type="text" name="site_tagline" value="{{ old('site_tagline', $get('site_tagline', 'Belajar Pengelolaan Sampah Sambil Bermain')) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">Logo Website</label>
                        <input type="file" name="site_logo" class="form-control input-preview-image" accept="image/*" data-preview-target="previewSiteLogo">
                        <small class="text-muted">Rekomendasi ukuran: 512 x 512 px (1:1, PNG transparan lebih baik).</small>
                        @php $currentLogo = $get('site_logo'); @endphp
                        <img id="previewSiteLogo" src="{{ $currentLogo ? asset('storage/' . $currentLogo) : '' }}" class="img-thumbnail mt-2 {{ $currentLogo ? '' : 'd-none' }}" style="max-height:100px">
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tabDesa">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-600">Nama Desa</label>
                        <input type="text" name="village_name" value="{{ old('village_name', $get('village_name')) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-600">Profil Singkat Desa</label>
                        <textarea name="village_profile" rows="5" class="form-control">{{ old('village_profile', $get('village_profile')) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">Foto Desa</label>
                        <input type="file" name="village_photo" class="form-control input-preview-image" accept="image/*" data-preview-target="previewVillagePhoto">
                        <small class="text-muted">Rekomendasi ukuran: 800 x 600 px (4:3).</small>
                        @php $currentVillagePhoto = $get('village_photo'); @endphp
                        <img id="previewVillagePhoto" src="{{ $currentVillagePhoto ? asset('storage/' . $currentVillagePhoto) : '' }}" class="img-thumbnail mt-2 {{ $currentVillagePhoto ? '' : 'd-none' }}" style="max-height:140px">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-600">Jumlah Penduduk</label>
                        <input type="text" name="village_population" value="{{ old('village_population', $get('village_population')) }}" class="form-control" placeholder="mis. 3.200 Jiwa">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-600">Luas Wilayah</label>
                        <input type="text" name="village_area" value="{{ old('village_area', $get('village_area')) }}" class="form-control" placeholder="mis. 12,5 km²">
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tabKontak">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-600">Email</label>
                        <input type="email" name="email" value="{{ old('email', $get('email')) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $get('phone')) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-600">Alamat</label>
                        <textarea name="address" rows="3" class="form-control">{{ old('address', $get('address')) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tabSeo">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-600">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $get('meta_description')) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-600">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $get('meta_keywords')) }}" class="form-control" placeholder="sampah, edukasi, daur ulang">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
