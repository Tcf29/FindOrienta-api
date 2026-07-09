<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class FiliereRequest extends FormRequest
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
             "name"=>["required"],
             "filiereEntree"=>["required","array","exists:filiere_entrees,id"]
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            "name.required"=>"Le nom de la filiére est neccéssaire.",
            "filiereEntree.required"=>"Le choix d'une filiere d'entrée est nécessaire.",
            "filiereEntree.array"=>"Le format autorisé est un tableau.",
            "filiereEntree.exists"=>"La(Les) filiére(s) d'entrée(s) choisis ne sont pas autorisées."
        ];
    }
}
