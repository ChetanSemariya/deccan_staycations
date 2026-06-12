<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\Helper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PostInquiryRequest extends FormRequest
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
        return [
            'pickup_location'     => 'required',
            'pickup_loc_lat'      => 'required',
            'pickup_loc_lng'      => 'required',
            'drop_location'       => 'required',
            'vehicle_id'          => 'required|exists:vehicles,id',
            'description_of_goods'=> 'nullable|string',
            'estimated_weight'    => 'nullable',
            'schedule_date'       => 'nullable',
            'schedule_time'       => 'nullable',
            'budget_price'        => 'nullable',
            'job_number'          => 'nullable|unique:post_inquiries',
            'driver_notes'        => 'nullable',
            'receiver_name'       => 'required',
            'receiver_contact_number'=>'required'
        ];
    }
    
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            Helper::validationResponse($validator, 400)
        );
    }
}
