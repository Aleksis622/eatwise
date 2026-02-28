<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMealRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'category' => 'required|in:brokastis,pusdienas,uzkodas,vakariņas',
            'water_ml' => 'required|integer|min:0|max:5000',
            'protein' => 'required|integer|min:0|max:500',
            'fat' => 'required|integer|min:0|max:500',
            'carbs' => 'required|integer|min:0|max:1000',
            'calories' => 'required|integer|min:0|max:5000'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Lūdzu ievadi ēdiena nosaukumu.',
            'category.required' => 'Lūdzu izvēlies ēdiena kategoriju.',
            'water_ml.min' => 'Ūdens daudzums nevar būt negatīvs.',
            'calories.required' => 'Lūdzu ievadi kaloriju daudzumu.'
        ];
    }
}

