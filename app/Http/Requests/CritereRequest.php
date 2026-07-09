<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class CritereRequest extends FormRequest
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
            "type"=>["required","in:RIASEC,NOTE,FINANCE,APTITUDE"],
            "code"=>["required","in:N,R,I,A,S,E,C,F,AP"]
        ];
    }
    
    #[Override]
    public function messages()
    {
        return [
            "name.required"=>"Le nom du critére d'évaluation est nécessaire.",
            "type.required"=>"Le type du critére d'évaluation est nécessaire.",
            "type.in"=>"Le type du critére d'évaluation choisis n'existe pas.",
            "code.required"=>"Le code du critére d'évaluation est nécessaire.",
            "code.in"=>"Le code du critére d'évaluation choisis n'existe pas."
        ];
    }
}
