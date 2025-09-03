<?php 
namespace App\Services;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TranslationService
{
    public function search(array $filters, int $perPage = 50): LengthAwarePaginator
    {
        $q = Translation::query();

        if (!empty($filters['key']))     $q->where('key', 'like', "%{$filters['key']}%");
        if (!empty($filters['locale']))  $q->where('locale', $filters['locale']);
        if (!empty($filters['tag']))     $q->where('tag', $filters['tag']);
        if (!empty($filters['content'])) {
            // Prefer fulltext if enabled; fallback to LIKE
            $q->where('content', 'like', "%{$filters['content']}%");
        }

        return $q->orderBy('key')->orderBy('locale')->paginate($perPage);
    }

    public function upsert(string $key, string $locale, ?string $tag, string $content): Translation
    {
        $t = Translation::updateOrCreate(
            ['key' => $key, 'locale' => $locale],
            ['tag' => $tag, 'content' => $content]
        );
        $this->bustExportCache();
        return $t;
    }

    public function update(Translation $t, array $data): Translation
    {
        $t->fill($data)->save();
        $this->bustExportCache();
        return $t;
    }

    public function exportGrouped(): array
    {
        // Always “fresh on request”: keep cache very short or bust on writes.
        return Cache::remember('translations:export:v1', now()->addSeconds(15), function () {
            // Use chunking to keep memory low and build grouped array
            $grouped = [];
            Translation::orderBy('locale')->orderBy('key')
                ->chunk(5000, function ($chunk) use (&$grouped) {
                    foreach ($chunk as $t) {
                        $grouped[$t->locale][$t->key] = $t->content;
                    }
                });
            return $grouped;
        });
    }

    private function bustExportCache(): void
    {
        Cache::forget('translations:export:v1');
    }
}
