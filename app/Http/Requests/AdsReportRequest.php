<?php

namespace App\Http\Requests;

use App\Enums\AdsPlatform;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdsReportRequest extends FormRequest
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
        $adsReportId = $this->route('ads_report') ? $this->route('ads_report')->id : null;

        return [
            'date' => [
                'required',
                'date',
                Rule::unique('ads_reports', 'report_date')
                    ->where(function ($query) {
                        return $query->where('ads_platform_name', $this->input('ads_platform_name'))
                                     ->where('campaign_name', $this->input('campaign_name'));
                    })
                    ->ignore($adsReportId),
            ],
            'ads_platform_name' => 'required|string',
            'campaign_name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'revenue' => 'required|numeric|min:0',
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'date.unique' => 'Data laporan platform tersebut untuk campaign ini pada tanggal tersebut sudah ada.',
        ];
    }
}
