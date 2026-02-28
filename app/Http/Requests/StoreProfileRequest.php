<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

   class StoreProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'weight' => 'required|integer|min:30|max:300',
            'gender' => 'required|in:vīrietis,sieviete',
            'age' => 'required|integer|min:10|max:120'
        ];
    }

    public function messages(): array
    {
        return [
            'weight.required' => 'Lūdzu ievadi savu svaru.',
            'weight.min' => 'Svars nevar būt mazāks par 30kg.',
            'age.required' => 'Lūdzu ievadi savu vecumu.',
            'gender.required' => 'Lūdzu izvēlies dzimumu.'
        ];
    }
}
