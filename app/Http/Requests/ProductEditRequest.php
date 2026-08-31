<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductEditRequest extends FormRequest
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
            'categories' => 'required|min:5',
            'price' => 'required|numeric',
            'description' => 'required|min:5'
        ];
    }
    
    public function messages(){
        return [
            'title.required'=>'Il titolo è obbligatorio',
            'title.min'=>'Il titolo richiede più di 3 caratteri',
            'categories.required'=>'Il campo categorie è obbligatorio',
            'categories.min'=>'La categoria deve avere almeno 5 caratteri',
            'price.required' => 'Il prezzo è obbligatorio',
            'price.numeric' => 'Il prezzo deve avere almeno un numero',
            'description.required' => 'La descrizione del prodotto deve essere inserita',
            'description.min' => 'La descrizione richiede più di 10 caratteri'
        ];
    }
}
