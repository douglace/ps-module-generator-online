<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrestashopModuleRequest extends FormRequest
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
            'moduleName' => 'required|string|min:3|regex:/^[a-zA-Z0-9_]+$/',
            'authorName' => 'required|string|min:1',
            'entities' => 'present|array',
            'entities.*.id' => 'required|string',
            'entities.*.name' => 'required|string|min:1',
            'entities.*.isMultilang' => 'boolean',
            'entities.*.isMultistore' => 'boolean',
            'entities.*.hasMainImage' => 'boolean',
            'entities.*.hasSortPosition' => 'boolean',
            'entities.*.fields' => 'array',
            'entities.*.fields.*.id' => 'required|string',
            'entities.*.fields.*.name' => 'required|string|min:1',
            'entities.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'entities.*.fields.*.isMultilang' => 'boolean',
            'entities.*.fields.*.isRichText' => 'boolean',
            'entities.*.fields.*.enumValues' => 'nullable|string',

            'adminControllers' => 'present|array',
            'adminControllers.*.id' => 'required|string',
            'adminControllers.*.name' => 'required|string|min:1',
            'adminControllers.*.linkedToEntity' => 'boolean',
            'adminControllers.*.entityId' => 'nullable|string',
            'adminControllers.*.isConfigController' => 'boolean',
            'adminControllers.*.configFields' => 'present|array',
            'adminControllers.*.configFields.*.id' => 'required|string',
            'adminControllers.*.configFields.*.name' => 'required|string|min:1',
            'adminControllers.*.configFields.*.type' => 'required|string|in:string,text,html,integer,decimal,enum,boolean,image',
            'adminControllers.*.configFields.*.isMultilang' => 'boolean',
            'adminControllers.*.configFields.*.isMultistore' => 'boolean',
            'adminControllers.*.configFields.*.enumValues' => 'nullable|string',

            'frontControllers' => 'present|array',
            'frontControllers.*.id' => 'required|string',
            'frontControllers.*.name' => 'required|string|min:1',
            'frontControllers.*.linkedToEntity' => 'boolean',
            'frontControllers.*.entityId' => 'nullable|string',

            'tables' => 'present|array',
            'tables.*.id' => 'required|string',
            'tables.*.name' => 'required|string|min:1',
            'tables.*.fields' => 'array',
            'tables.*.fields.*.id' => 'required|string',
            'tables.*.fields.*.name' => 'required|string|min:1',
            'tables.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'tables.*.fields.*.enumValues' => 'nullable|string',

            'hooks' => 'present|array',
            'hooks.*.id' => 'required|string',
            'hooks.*.name' => 'required|string|min:1',
            'hooks.*.isCustom' => 'boolean',
            'hooks.*.displayEntity' => 'boolean',
            'hooks.*.entityId' => 'nullable|string',

            'features' => 'present|array',
            'features.*.id' => 'required|string',
            'features.*.name' => 'required|string|min:1',
            'features.*.pageType' => 'required|string|in:product,category,brand,supplier',
            'features.*.isMultistore' => 'boolean',
            'features.*.fields' => 'array',
            'features.*.fields.*.id' => 'required|string',
            'features.*.fields.*.name' => 'required|string|min:1',
            'features.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'features.*.fields.*.isRichText' => 'boolean',
            'features.*.fields.*.isLangField' => 'boolean',
            'features.*.fields.*.enumValues' => 'nullable|string',
        ];
    }
}
