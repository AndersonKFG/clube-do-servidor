<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer esta requisição.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação fundamentais (Equivalente ao fields e clean_cpf).
     */
    public function rules(): array
    {
        return [
            'cpf'           => ['required', 'string', new \App\Rules\CpfValidationRule, 'unique:users,cpf'],
            'password'      => ['required', 'string', 'min:6'],
            'complete_name' => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users,email'],
            'selfie'        => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'], // Proteção contra uploads maliciosos
            'phone'         => ['nullable', 'string', 'max:15'],
        ];
    }

    /**
     * Regras de validação condicionais cruzadas.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $contractType = $this->input('contract_type');
            $agency = $this->input('agency');
            $enrollment = $this->input('enrollment');

            $precisaTudo = ['efetivo', 'comissionado', 'estagiario', 'temporario'];

            if ($contractType) {
                // Regra 3: Se o tipo de vínculo exige campos específicos, mas eles vieram vazios
                if (in_array($contractType, $precisaTudo)) {
                    if (!$agency) {
                        $validator->errors()->add('agency', 'Para este tipo de vínculo, a secretaria é obrigatória.');
                    }
                    if (!$enrollment) {
                        $validator->errors()->add('enrollment', 'Para este tipo de vínculo, a matrícula é obrigatória.');
                    }
                }
            }
        });
    }

    /**
     * Customização e sanitização dos dados pós-validação (Equivalente ao cleaned_data).
     */
    public function passedValidation(): void
    {
        $contractType = $this->input('contract_type');
        $precisaTudo = ['efetivo', 'comissionado', 'estagiario', 'temporario'];

        // Garante que CPF e Telefone contenham apenas números antes de chegar ao Service/Controller
        $cpfLimpo = preg_replace('/\D/', '', $this->input('cpf'));
        $telefoneLimpo = $this->input('phone') ? preg_replace('/\D/', '', $this->input('phone')) : null;

        $this->merge([
            'cpf' => $cpfLimpo,
            'phone' => $telefoneLimpo,
        ]);

        // Regra 1 e 2: Força a anulação de campos com base no tipo de contrato
        if ($contractType === 'terceirizado') {
            $this->merge(['enrollment' => null]);
        } elseif (!in_array($contractType, $precisaTudo)) {
            $this->merge([
                'agency'     => null,
                'enrollment' => null,
            ]);
        }
    }
}