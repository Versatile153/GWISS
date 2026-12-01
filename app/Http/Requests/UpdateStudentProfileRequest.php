<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->student !== null;
    }

    public function rules(): array
    {
        return [
            // Editable by the student
            'first_name'      => ['required', 'string', 'max:80'],
            'last_name'       => ['required', 'string', 'max:80'],
            'other_name'      => ['nullable', 'string', 'max:80'],
            'date_of_birth'   => ['nullable', 'date', 'before:today'],
            'gender'          => ['nullable', 'in:male,female,other'],
            'guardian_name'   => ['nullable', 'string', 'max:120'],
            'guardian_phone'  => ['nullable', 'string', 'max:30'],
            'guardian_email'  => ['nullable', 'email', 'max:120'],
            'address'         => ['nullable', 'string', 'max:500'],
            'blood_group'     => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown'],
            'genotype'        => ['nullable', 'in:AA,AS,SS,AC,SC,Unknown'],
            'medical_notes'   => ['nullable', 'string', 'max:1000'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Read-only in the form (validated only if submitted, but we ignore them in update())
            'class_level'     => ['sometimes', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'photo.image' => 'The photo must be an image file.',
            'photo.max'   => 'The photo must be 2 MB or smaller.',
        ];
    }
}