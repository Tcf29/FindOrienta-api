<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ExplicationRequest extends FormRequest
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
            "id_filiere"=>["required","exists:filieres,id"],
            "message_explication"=>["required"],
            "rang_explication"=>["required","integer","between:1,3"]
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            "id_filiere.required"=>"Le choix de la filiére est nécessaire",
            "id_filiere.exists"=>"La filiére choisis n'existe pas",
            "message_explication.required"=>"Le message d'explication est nécessaire",
            "rang_explication.required"=>"Le rang auquel appartient l'explication est nécessaire",
            "rang_explication.integer"=>"La valeur du rang doit être un entier",
            "rang_explication.between"=>"La valeur du rang est compris entre 1 et 3"
        ];
    }
}
