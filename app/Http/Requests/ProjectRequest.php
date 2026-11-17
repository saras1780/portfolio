<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    // Calcule le slug à partir du titre AVANT la validation
    protected function prepareForValidation(): void
    {
        if ($this->isMethod('POST')) {
            $this->merge([
                'slug' => Str::slug((string) $this->input('title')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            // Le slug doit être unique à la création, mais interdit à la modification
            'slug' => $this->isMethod('POST') ? [Rule::unique('projects', 'slug')] : ['prohibited'],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'tags' => ['array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    // Message personnalisé pour le doublon de titre
    public function messages(): array
    {
        return [
            'slug.unique' => 'Un projet porte déjà ce titre.',
        ];
    }

    // Noms des champs en français pour les messages d'erreur de Laravel
    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'summary' => 'résumé',
            'demo_url' => 'lien de la démo',
            'repo_url' => 'lien du code',
            'cover' => 'image de couverture',
        ];
    }
}
