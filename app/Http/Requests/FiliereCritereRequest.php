<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FiliereCritereRequest extends FormRequest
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
            "id_critere"=>["required","exists:criteres,id",Rule::unique("filiere_critere")->where(function($query){
                return $query->where("id_filiere",$this->id_filiere);
            })->ignore($this->filiereCritere)],
            "poids"=>["required","between:0,20","decimal:0,2"]
        ];
    }

    public function messages()
    {
        return [
            "id_filiere.required"=>"Le choix de la filiére est nécessaire",
            "id_filiere.exists"=>"La filiére choisis n'existe pas",
            "id_critere.required"=>"Le choix du critere est nécessaire",
            "id_critere.exists"=>"Le critere choisis n'existe pas",
            "poids.required"=>"Le poids associé au critére est requis",
            "poids.between"=>"La valeur du rang est compris entre 0 et 20",
            "poids.decimal"=>"Le poids est un nombre decimal avec 0 ou 2 chiffre aprés la virgule",
            "id_critere.unique"=>"Un poids a déja été associé à ce critére pour cette filiére."
        ];
    }
}
