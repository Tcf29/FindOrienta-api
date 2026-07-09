<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class updateUserRequest extends FormRequest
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
            "email"=>["required","email",Rule::unique("users","email")->ignore($this->user)],
            "password"=>["nullable","confirmed","min:8"],
            "statut"=>["nullable","in:ACTIF,INACTIF"],
            "role"=>["nullable","in:ADMIN,USER"],
            "photo"=>["nullable","image","mimes:jpg,jpeg,png,webp","max:2048"]
        ];
    }
    public function messages()
    {
        return [
            "name.required"=>"Le nom est requis.",
            "email.required"=>"L'email est requis.",
            "email.email"=> "Le format de l'email est incorrect.",
            "email.unique"=>"L'adresse email est déja associé à un compte.",
            "password.required"=>"Le mot de passe est requis.",
            "password.confirmed"=>"Les mots de passe ne correspondent pas.",
            "password.min"=>"Le mot de passe est de minimum 8 caractéres.",
            "statut.required"=>"Le statut du compte est requis.",
            "statut.in"=>"La valeur du statut envoyé est n'ont autorisé",
            "role.required"=>"Le role du compte est requis.",
            "role.in"=>"La valeur du role envoyé n'est pas autorisé",
            "photo.image"=>"Le type de fichier n'est pas autorisé uniquement les fichiers images.",
            "photo.mimes"=>"Le format d'image n'est pas autorisé.",
            "photo.max"=>"La taille maximale d'image est 2 mo."
        ];
    }
}
