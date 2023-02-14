<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DeviceRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {

        if (request()->routeIs('devices.store')) {

            $uniqueRule = 'unique:device';

        } elseif (request()->routeIs('devices.update')) {

            $uniqueRule = Rule::unique('device')->ignore($this->device->id);

        }

        return [
            'name' => ['required', 'string'],
            'code' => ['required', 'string', @$uniqueRule],
            'serial_number' => ['required', 'string', @$uniqueRule],
            'model' => ['required', 'string'],
            'unit_id' => ['required', 'string','exists:units,id'],
            'department_id' => ['required', 'string','exists:departments,id'],            
            'description' => ['required', 'string'],
            'ownername' => ['required', 'string'],
            'address' => ['required', 'string'],
            'phone_number' => ['required', 'string'],
            'email' => ['required', 'string'],
            'date_of_purchase' => ['required', 'string'],
            'installation_date' => ['required', 'string'],
            'commissioning_date' => ['required', 'string'],
            'status' => ['sometimes', 'in:0,1,2,3'],            
        ];
    }

    protected function prepareForValidation()
    {
        /* if ($this->file == null) {
             $this->request->remove('file');
         }

         if ($this->plan == null) {
             $this->request->remove('plan');
         }

         if ($this->electrical_schema == null) {
             $this->request->remove('electrical_schema');
         }

         if ($this->picture == null) {
             $this->request->remove('picture');
         }*/
    }

    public function failedValidation(Validator $validator)
    {
        dd($validator->errors());
    }

    
}
