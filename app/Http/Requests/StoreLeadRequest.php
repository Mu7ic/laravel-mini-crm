<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    /**
     * The bearer token is checked here, so a wrong token gets 401 before any validation.
     */
    public function authorize(): bool
    {
        $expected = config('crm.lead_token');
        $given = $this->bearerToken();

        abort_if(! is_string($expected) || $expected === '', 404);

        return is_string($given) && hash_equals($expected, $given);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:32'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'page' => ['nullable', 'url', 'max:2048'],
        ];
    }

    protected function failedAuthorization(): never
    {
        abort(401);
    }
}
