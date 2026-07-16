<div wire:loading.class="quiz-is-loading" wire:loading.delay>

    <div class="mb-4" data-aos="fade-up">
        <input
            type="text"
            wire:model.live.debounce.400ms="search"
            class="form-control form-control-lg"
            placeholder="Cari judul artikel..."
        >
    </div>

    <div class="filter-tabs" data-aos="fade-up">
        <button type="button" wire:click="setCategory('')" class="filter-tab {{ $category === '' ? 'active' : '' }}">
            <i class="fa-solid fa-border-all"></i> Semua
        </button>
        @foreach ($categories as $key => $label)
            <button type="button" wire:click="setCategory('{{ $key }}')" class="filter-tab {{ $category === $key ? 'active' : '' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    @if ($articles->isEmpty())
        <x-empty-state message="Artikel tidak ditemukan." icon="fa-book" />
    @else
        <div class="row g-4" wire:key="article-grid-{{ $category }}-{{ $search }}">
            @foreach ($articles as $article)
                <div class="col-md-6 col-lg-4" wire:key="article-{{ $article->id }}">
                    <x-article-card :article="$article" />
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    @endif
</div>
