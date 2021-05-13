<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegistrationRequest extends FormRequest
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
        return [
            "login"=>["required","unique:users","max:255"],
            "name"=>["required","max:255"],
            "surname"=>["required","max:255"],
            "middlename"=>["required","max:255"],
            "email"=>["email","unique:users"],
            "password"=>["required","max:255"],
            "type"=>["email","unique:users"],
            "avatar"=>["required_with:type","mimes:jpg,jpeg,png"],
            "info"=>["required_with:type"]
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(["error"=>"validation.error","errors"=>$validator->errors()],400));
    }


}
