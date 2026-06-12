<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Helpers\Helper;

class VerifyOtpRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ($this->input('context') === 'reset-password') 
        ? [
            'otp'           => 'required|integer',
            'mobile_number' => 'required|min:10|exists:users,mobile_number',
        ] 
        : [
            'mobile_number'    => 'required|string|exists:otp_verifications,mobile_number',
            'otp'              => 'required|integer',
            'type'             => 'required|string|in:customer,driver',
            'name'             => 'required|string',
            'company_name'     => 'nullable|string',
            'country_code'     => 'required',
            'email'            => 'nullable|email|unique:users',
            'password'         => 'required|min:6',
            'confirm_password' => 'required|same:password',
            'fcm_token'        => 'required',
            'device_id'        => 'required',
            'device_type'      => 'required|in:android,ios',
        ];
    }
    
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(Helper::validationResponse($validator, 400));
    }
}
