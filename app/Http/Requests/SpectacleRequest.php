<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SpectacleRequest extends FormRequest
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

    public function rules()
    {
        return [
            "title"=>["required","max:255"],
            "description"=>["required","min:80"],
            'image_file.*' => ["required","mimes:jpg","jpeg,png"],
            "author"=>["required","max:255"],
            "categories[]"=>["required","max:255"]
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(["error"=>"validation.error","errors"=>$validator->errors()],400));
    }
}
