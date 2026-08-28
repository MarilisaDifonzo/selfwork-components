<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'title' => 'required|min:3',
            'categories' => 'required',
            'img' => 'required|image'
        ];
    }

    public function messages(){
        return [
            'title.required'=>'Il titolo è obbligatorio',
            'title.min'=>'Il titolo richiede più di 3 caratteri',
            'categories.required'=>'Il campo categorie è obbligatorio',
            'categories.min'=>'La categoria deve avere almeno 5 caratteri',
            'img.required'=>'L\'immagine è obbligatoria',
            'img.image'=>'Il file deve essere di tipo immagine'
        ];
    }
}
