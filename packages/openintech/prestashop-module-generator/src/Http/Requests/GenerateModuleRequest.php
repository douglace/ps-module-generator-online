<?php

namespace OpenInTech\PrestashopModuleGenerator\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenInTech\PrestashopModuleGenerator\ModuleConfig;

class GenerateModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ModuleConfig::validationRules();
    }
}
