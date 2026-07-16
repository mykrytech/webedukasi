<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ArticleList extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $category = '';

    #[Url(history: true)]
    public string $search = '';

    /**
     * Reset ke halaman 1 setiap kali filter kategori berubah, tanpa reload.
     */
    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $category): void
    {
        $this->category = $category;
        $this->resetPage();
    }

    public function render()
    {
        $articles = Article::published()
            ->when($this->category, fn ($q) => $q->category($this->category))
            ->when($this->search, fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))
            ->orderBy('order')
            ->latest()
            ->paginate(9);

        $categories = collect(Article::categoryLabels())
            ->except(['3r', 'cara_memilah']);

        return view('livewire.article-list', [
            'articles' => $articles,
            'categories' => $categories,
        ]);
    }
}
