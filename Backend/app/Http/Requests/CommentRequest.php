<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required_without:parent_id|string|max:255',
            'content' => 'required|string',
            'link' => 'required_without:parent_id|url',
            'parent_id' => 'nullable|exists:comments,id',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => 'Erreur lors de la validation',
            'errorsList' => $validator->errors()
        ]));
    }

    public function messages()
    {
        return [
            'title.required' => 'Le titre est obligatoire',
            'content.required' => 'Vous devez entrer un contenu',
            'link.url' => 'Le lien doit être une URL valide',
            'link.required' => 'L\'url est obligatoire',
        ];
    }
}
