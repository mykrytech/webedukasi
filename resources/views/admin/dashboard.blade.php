@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<div class="mb-4">
    <h5 class="fw-700 mb-3">Statistik Modul (8 Modul)</h5>
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-green" data-aos="fade-up">
                <i class="fa-solid fa-users"></i>
                <div>
                    <h3>{{ $stats['users'] }}</h3>
                    <p>Total User</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-blue" data-aos="fade-up" data-aos-delay="50">
                <i class="fa-solid fa-newspaper"></i>
                <div>
                    <h3>{{ $stats['articles'] }}</h3>
                    <p>Total Artikel</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-yellow" data-aos="fade-up" data-aos-delay="100">
                <i class="fa-brands fa-youtube"></i>
                <div>
                    <h3>{{ $stats['videos'] }}</h3>
                    <p>Total Video</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-green" data-aos="fade-up" data-aos-delay="150">
                <i class="fa-solid fa-circle-question"></i>
                <div>
                    <h3>{{ $stats['quiz_categories'] }}</h3>
                    <p>Total Quiz</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-blue" data-aos="fade-up">
                <i class="fa-solid fa-gamepad"></i>
                <div>
                    <h3>{{ $stats['games'] }}</h3>
                    <p>Total Game</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-yellow" data-aos="fade-up" data-aos-delay="50">
                <i class="fa-solid fa-images"></i>
                <div>
                    <h3>{{ $stats['galleries'] }}</h3>
                    <p>Total Gallery</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-green" data-aos="fade-up" data-aos-delay="100">
                <i class="fa-solid fa-panorama"></i>
                <div>
                    <h3>{{ $stats['banners'] }}</h3>
                    <p>Total Banner</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-red" data-aos="fade-up" data-aos-delay="150">
                <i class="fa-solid fa-envelope"></i>
                <div>
                    <h3>{{ $stats['unread_contacts'] }}</h3>
                    <p>Pesan Baru</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <h5 class="fw-700 mb-3">Aktivitas Pengguna</h5>
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-blue" data-aos="fade-up">
                <i class="fa-solid fa-medal"></i>
                <div>
                    <h3>{{ $stats['quiz_results'] }}</h3>
                    <p>Quiz Dikerjakan</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card bg-green" data-aos="fade-up" data-aos-delay="50">
                <i class="fa-solid fa-user-graduate"></i>
                <div>
                    <h3>{{ $stats['total_participants'] }}</h3>
                    <p>Total Peserta</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <h5 class="fw-700 mb-3">Aktivitas Quiz (14 Hari Terakhir)</h5>
            @if ($quizChart->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-chart-line"></i>
                    <h5>Belum ada aktivitas quiz</h5>
                    <p class="mb-0">Grafik akan tampil setelah ada peserta yang mengerjakan quiz dalam 14 hari terakhir.</p>
                </div>
            @else
                <canvas id="quizChart" height="100"></canvas>
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <h5 class="fw-700 mb-3">Distribusi Badge</h5>
            @if (array_sum($scoreDistribution) === 0)
                <div class="empty-state">
                    <i class="fa-solid fa-award"></i>
                    <h5>Belum ada badge</h5>
                    <p class="mb-0">Distribusi badge akan tampil setelah ada hasil quiz.</p>
                </div>
            @else
                <canvas id="badgeChart" height="220"></canvas>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="fw-700 mb-3">Artikel Dibaca (Top 5)</h5>
            @if ($topArticles->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-newspaper"></i>
                    <h5>Belum ada data</h5>
                    <p class="mb-0">Grafik akan tampil setelah artikel mulai dibaca pengunjung.</p>
                </div>
            @else
                <canvas id="articleViewsChart" height="200"></canvas>
            @endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="fw-700 mb-3">Video Ditonton (Top 5)</h5>
            @if ($topVideos->isEmpty())
                <div class="empty-state">
                    <i class="fa-brands fa-youtube"></i>
                    <h5>Belum ada data</h5>
                    <p class="mb-0">Grafik akan tampil setelah video mulai ditonton pengunjung.</p>
                </div>
            @else
                <canvas id="videoViewsChart" height="200"></canvas>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="fw-700 mb-3">Artikel Terpopuler</h5>
            <div class="table-responsive-eco">
            <table class="table table-admin">
                <thead><tr><th>Judul</th><th class="text-end">Dilihat</th></tr></thead>
                <tbody>
                    @forelse ($topArticles as $article)
                        <tr>
                            <td data-label="Judul">{{ $article->title }}</td>
                            <td data-label="Dilihat" class="text-end">{{ $article->views }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="fw-700 mb-3">Pesan Kontak Terbaru</h5>
            <div class="table-responsive-eco">
            <table class="table table-admin">
                <thead><tr><th>Nama</th><th>Subjek</th><th></th></tr></thead>
                <tbody>
                    @forelse ($latestContacts as $contact)
                        <tr>
                            <td data-label="Nama">{{ $contact->name }}</td>
                            <td data-label="Subjek">{{ Str::limit($contact->subject, 25) }}</td>
                            <td data-label="Kelola" class="text-end">
                                <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada pesan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const quizChartCtx = document.getElementById('quizChart');
    if (quizChartCtx) {
        new Chart(quizChartCtx, {
            type: 'line',
            data: {
                labels: @json($quizChart->pluck('date')),
                datasets: [{
                    label: 'Quiz Dikerjakan',
                    data: @json($quizChart->pluck('total')),
                    borderColor: '#22C55E',
                    backgroundColor: 'rgba(22, 163, 74, 0.1)',
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    }

    const badgeChartCtx = document.getElementById('badgeChart');
    if (badgeChartCtx) {
        new Chart(badgeChartCtx, {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($scoreDistribution)),
                datasets: [{
                    data: @json(array_values($scoreDistribution)),
                    backgroundColor: ['#22C55E', '#38BDF8', '#FACC15', '#EF4444'],
                }]
            },
            options: { responsive: true }
        });
    }

    const articleViewsCtx = document.getElementById('articleViewsChart');
    if (articleViewsCtx) {
        new Chart(articleViewsCtx, {
            type: 'bar',
            data: {
                labels: @json($topArticles->pluck('title')->map(fn ($t) => \Illuminate\Support\Str::limit($t, 20))),
                datasets: [{
                    label: 'Dilihat',
                    data: @json($topArticles->pluck('views')),
                    backgroundColor: '#38BDF8',
                    borderRadius: 8,
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, indexAxis: 'y' }
        });
    }

    const videoViewsCtx = document.getElementById('videoViewsChart');
    if (videoViewsCtx) {
        new Chart(videoViewsCtx, {
            type: 'bar',
            data: {
                labels: @json($topVideos->pluck('title')->map(fn ($t) => \Illuminate\Support\Str::limit($t, 20))),
                datasets: [{
                    label: 'Ditonton',
                    data: @json($topVideos->pluck('views')),
                    backgroundColor: '#FACC15',
                    borderRadius: 8,
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, indexAxis: 'y' }
        });
    }
</script>
@endpush
