<?php

namespace App\Http\Requests\API;

use App\Models\VilleImage;
use Illuminate\Foundation\Http\FormRequest as APIRequest;

class UpdateVilleImageAPIRequest extends APIRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = VilleImage::$rules;
        
        return $rules;
    }
}
