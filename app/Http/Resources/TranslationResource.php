<?php 
// app/Http/Resources/TranslationResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TranslationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'key'     => $this->key,
            'locale'  => $this->locale,
            'tag'     => $this->tag,
            'content' => $this->content,
            'updated_at' => $this->updated_at?->toAtomString(),
        ];
    }
}
