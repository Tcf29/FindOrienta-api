<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class FiliereEntreeRequest extends FormRequest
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
            "id_sous_cycle"=>["required","exists:sous_cycles,id"],
            "name"=>["required"],
            // "type"=>["required"],
            // "criteres"=>["array","required","exists:criteres,id"]
        ];
    }

    #[Override]
    public function messages()
    {
        return [
           "id_sous_cycle.required"=>"Le choix du sous cycle est neccéssaire.",
           "id_sous_cycle.exists"=>"Le sous cycle choisis n'existe pas.",
           "name.required"=>"Le nom de la filiere d'entrée est neccéssaire.",
        //    "type.required"=>"Le nom du type est neccéssaire.",
        //    "criteres.required"=>"Le choix d'un critére est neccéssaire",
        //    "criteres.array"=>"Le format envoyé pour les critéres c'est un array",  
        //    "criteres.exists"=>"Les critéres choisis n'existent pas."
        ];
    }
}
