<?php

namespace App\Http\Requests\Patient;

use Illuminate\Foundation\Http\FormRequest;

class PatientUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Patient identity
            'patient_name' => 'required|string|max:255',
            'patient_f_name' => 'required|string|max:255',
            'patient_m_name' => 'required|string|max:255',
            'age' => 'required|integer|min:0|max:100',
            'gender' => 'required|in:male,female,other',

            // Contact
            'phone_1' => 'required|string|max:20',
            'phone_2' => 'nullable|string|max:20',
            'phone_f_1' => 'nullable|string|max:20',
            'phone_m_1' => 'nullable|string|max:20',

            // Location
            'location_type' => 'required|in:1,2,3',
            'location_simple' => 'nullable|string',
            'house_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'post_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'passport_no' => 'nullable|string|max:100',

            // Patient information
            'patient_problem_description' => 'nullable|string',
            'patient_drug_description' => 'nullable|string',
            'remarks' => 'nullable|string',

            // Referral
            'is_referred' => 'nullable|boolean',
            'referred_doctor_name' => 'nullable|string|max:255',
            'referred_note' => 'nullable|string',

            // Emergency
            'is_emergency' => 'nullable|boolean',
            'reason' => 'nullable|string|max:500',
            'emergency_date' => 'nullable|date',

            // Treatment
            'is_treatment' => 'nullable|boolean',
            'treatment_information' => 'nullable|string',
            'treatment_type' => 'nullable|in:OPD,OT',
            'treatment_images' => 'nullable|array',
            'treatment_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // Investigation
            'is_investigated' => 'nullable|boolean',
            'investigation_information' => 'nullable|string',
            'investigation_type' => 'nullable|string',
            'investigation_images' => 'nullable|array',
            'investigation_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // Cancer
            'is_old_cancer' => 'nullable|boolean',
            'total_cancer' => 'nullable|integer|min:1',
            'xray_photo' => 'nullable|array',
            'xray_photo.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'xray_description' => 'nullable|string',
            'cancer_remarks' => 'nullable|string',

            // Documents
            'documents' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',

            // Profile photo
            'patient_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Hospital
            'date_of_patient_added' => 'required|date',
        ];
    }
}
