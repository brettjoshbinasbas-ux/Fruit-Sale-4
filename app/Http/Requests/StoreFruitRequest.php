<?php

namespace App\Http\Requests;

use App\Models\Fruit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFruitRequest extends FormRequest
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
            'fruit_name' => ['string','required','max:255'],
            'category'  => ['required',Rule::in(array_keys(Fruit::CATEGORIES))],
            'price_per_kilogram' => ['numeric','required','min:0'],
            'stock_quantity' => ['numeric','required','min:0'],
            'description' => ['string','nullable','max:1000'],
            'availability'  => ['required',Rule::in(array_keys(Fruit::AVAILABILITIES))],
        ];
    }
}
