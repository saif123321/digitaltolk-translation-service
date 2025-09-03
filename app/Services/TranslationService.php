<?php

namespace App\Services;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class TranslationService
{
    public function search(array $filters, int $perPage = 50)
    {
        $q = Translation::query();

        if (!empty($filters['key'])) {
            $q->where('key', 'like', "%{$filters['key']}%");
        }
        if (!empty($filters['locale'])) {
            $q->where('locale', $filters['locale']);
        }
        if (!empty($filters['tag'])) {
            $q->where('tag', $filters['tag']);
        }
        if (!empty($filters['content'])) {
            $q->where('content', 'like', "%{$filters['content']}%");
        }

        return $q->orderBy('key')->orderBy('locale')->paginate($perPage);
    }

    public function upsert(string $key, string $locale, ?string $tag, string $content)
    {
        $t = Translation::updateOrCreate(
            ['key' => $key, 'locale' => $locale],
            ['tag' => $tag, 'content' => $content]
        );
        Cache::forget('translations:export');
        return $t;
    }

    public function update(Translation $translation, array $data)
    {
        $translation->fill($data)->save();
        Cache::forget('translations:export');
        return $translation;
    }

    public function exportGrouped(): array
    {
        return Cache::remember('translations:export', now()->addMinutes(5), function () {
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
}
