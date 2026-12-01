<?php

namespace App\Livewire\Frontend;

use App\Models\SearchQuery;
use App\Support\SiteSearch;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Predictive search in the header. */
class SearchBox extends Component
{
    public string $query = '';

    #[Locked]
    public array $suggestions = [];

    public function updatedQuery(): void
    {
        $this->query = Str::limit($this->query, 100, '');
        $key = 'search-box:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 120)) {
            return;
        }
        RateLimiter::hit($key, 60);
        $this->suggestions = SiteSearch::search(trim($this->query), 8);
    }

    public function search(): void
    {
        if (($q = trim($this->query)) !== '') {
            $this->redirectRoute('search.results', ['q' => $q]);
        }
    }

    /** Opens a suggestion by its place in the list, so only our own pages can be opened. */
    public function open(int $index): void
    {
        if (! $hit = $this->suggestions[$index] ?? null) {
            return;
        }
        $this->log(trim($this->query), $hit['url']);
        $this->redirect($hit['url']);
    }

    public function render()
    {
        return view('livewire.frontend.search-box');
    }

    private function log(string $term, string $url): void
    {
        if (Str::length($term) < 2) {
            return;
        }

        SearchQuery::create([
            'term' => $term,
            'normalized_term' => Str::lower($term),
            'path' => Str::limit($url, 250, ''),
            'source' => 'search-box-suggestion',
            'session_id' => session()->getId(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'searched_at' => now(),
            'day' => now()->toDateString(),
            'month_key' => now()->format('Y-m'),
        ]);
    }
}
