<?php
// app/Http/Controllers/Api/TranslationController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Http\Resources\TranslationResource;
use App\Models\Translation;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TranslationController extends Controller
{
    public function __construct(private TranslationService $svc) {}

    public function index(Request $request)
    {
        $data = $this->svc->search($request->only('key','locale','tag','content'), 
                                   perPage: (int)($request->get('per_page', 50)));
        return TranslationResource::collection($data);
    }

    public function store(StoreTranslationRequest $request)
    {
        $t = $this->svc->upsert(
            $request->key,
            $request->locale,
            $request->tag,
            $request->content
        );
        return new TranslationResource($t);
    }

    public function show(Translation $translation)
    {
        return new TranslationResource($translation);
    }

    public function update(UpdateTranslationRequest $request, Translation $translation)
    {
        $t = $this->svc->update($translation, $request->validated());
        return new TranslationResource($t);
    }

    // Fast JSON export for FE apps (Vue/etc.)
    public function export(Request $request)
    {
        $payload = $this->svc->exportGrouped();

        // Weak ETag for client caching (changes whenever cache is rebuilt)
        $etag = 'W/"'.sha1(json_encode($payload)).'"';
        if ($request->header('If-None-Match') === $etag) {
            return response()->noContent(Response::HTTP_NOT_MODIFIED)
                ->header('ETag', $etag);
        }
        return response()->json($payload, 200, ['ETag' => $etag]);
    }
}


