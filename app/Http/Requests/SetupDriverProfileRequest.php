<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\Helper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SetupDriverProfileRequest extends FormRequest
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
        $rules = [
            'personal_information.account_type' => 'required|in:Individual Driver,Business Account',
        ];
    
        // personal information
        if ($this->has('personal_information')) {
            $rules += $this->personalInfoRules();
        }
        
        // business information
        if ($this->has('business_information')) {
            $accountType = $this->input('personal_information.account_type', $this->input('account_type'));
            if ($accountType === 'Business Account') {
                $rules += $this->businessInfoRules();
            }
        }
        
        // vehicle details
        if ($this->has('vehicle_details')) {
            $rules += $this->vehicleInfoRules();
        }
    
        // Coperating area
        if ($this->has('operating_area')) {
            $rules += $this->operatingAreaRules();
        }
    
        return $rules;
    }
    
    
    private function personalInfoRules(): array
    {
        return [
            'personal_information.name' => 'required|string',
            'personal_information.home_address' => 'required',
            'personal_information.home_address_lat' => 'required',
            'personal_information.home_address_lng' => 'required',
            'personal_information.police_clearance_certificate' => 'required',
            'personal_information.police_clearance_certificate_validity' => 'required|date|after:today',
            'personal_information.id_card' => 'required',
            'personal_information.driving_license_number' => 'required',
            'personal_information.driving_license_validity' => 'required|date|after:today',
            'personal_information.selfie_pic' => 'required',
            'personal_information.selfie_with_id_card' => 'required',
        ];
    }
    
   
    private function businessInfoRules(): array
    {
        return [
            'business_information.company_name' => 'required|string',
            'business_information.director_name' => 'required|string',
            'business_information.country' => 'required',
            'business_information.country_code' => 'required',
            'business_information.director_mobile_number' => 'required',
            'business_information.company_email_address' => 'nullable|email',
            'business_information.business_address' => 'required',
            'business_information.business_address_lat' => 'required',
            'business_information.business_address_lng' => 'required',
            'business_information.office_phone' => 'nullable',
            'business_information.director_id_card' => 'required',
            'business_information.business_license' => 'required',
            'business_information.company_tax_id' => 'required',
            'business_information.primary_contact_person_name' => 'required',
            'business_information.primary_contact_mobile_number' => 'required',
            'business_information.secondary_contact_person_name' => 'nullable',
            'business_information.secondary_contact_mobile_number' => 'nullable',
        ];
    }
    
   
    private function vehicleInfoRules(): array
    {
        return [
            'vehicle_details.vehicle_type' => 'required',
            'vehicle_details.vehicle_brand' => 'required',
            'vehicle_details.vehicle_model' => 'required',
            'vehicle_details.manufacture_year' => 'required',
            'vehicle_details.vehicle_id_number' => 'required',
            'vehicle_details.vin_validity' => 'required|date|after:today',
            'vehicle_details.vehicle_registration_certificate' => 'required',
            'vehicle_details.registration_certificate_validity' => 'required|date|after:today',
            'vehicle_details.vehicle_inspection_card' => 'required',
            'vehicle_details.kir_validity' => 'required|date|after:today',
        ];
    }
    
    private function operatingAreaRules(): array
    {
        return [
            'operating_area.operating_area' => 'required',
            'operating_area.operating_area_lat' => 'required',
            'operating_area.operating_area_lng' => 'required',
        ];
    }
    
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            Helper::validationResponse($validator, 400)
        );
    }
}
