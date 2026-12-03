<?php

namespace App\Laravel\Requests\Api\Backoffice;

use App\Laravel\Requests\Api\RegisterRequest;
use Illuminate\Validation\Rule;

class AdminManagementRequest extends RegisterRequest
{
    public function rules()
    {
        $email = Rule::unique('admin', 'email');
        $id = $this->route('id');

        if ($id) {
            $email->ignore($id);
        }

        $passwordRule = $this->route()->getActionMethod() === 'store'
            ? 'required|string|min:8|confirmed'
            : 'nullable|string|min:8|confirmed';

        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', $email],
            'password' => $passwordRule,
        ];
    }
}
