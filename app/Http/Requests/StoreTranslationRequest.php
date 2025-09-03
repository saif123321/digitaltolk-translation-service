<?php 
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreTranslationRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'key'     => 'required|string|max:255',
            'locale'  => 'required|string|max:8',
            'tag'     => 'nullable|string|max:64',
            'content' => 'required|string',
        ];
    }
}
