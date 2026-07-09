<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class recommendationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           "id_filiere_entree"=>["required","exists:filiere_entrees,id"],
           "results"=>["required"]
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            "id_filiere_entree.required"=>"L'id de la filiere d'entré est necessaire",
            "id_filiere_entree.exists"=>"L'id de la filiere d'entré n'existe pas",
            "results.required"=>"Les résultats des questions repondues est necessaire"
        ];
    }
}
