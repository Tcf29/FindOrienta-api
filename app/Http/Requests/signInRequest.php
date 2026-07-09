<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class signInRequest extends FormRequest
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
            "email"=>["required","email","exists:users,email"],
            "password"=>["required"]
        ];
    }
    public function messages()
    {
        return [
            "email.required"=>"L'email est requis.",
            "email.email"=>"Le format de l'email est incorrect.",
            "email.exists"=>"L'adresse email n'est associé à aucun compte.",
            "password.required"=>"Le mot de passe est requis."
        ];
    }
    
}
