<?php

namespace App\Http\Requests\Admin;

use Carbon\CarbonImmutable;
use App\Services\ReportService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * GET /admin/reports/revenue?from=YYYY-MM-DD&to=YYYY-MM-DD&group=day|week|month (Q-11).
 * Both dates are optional: the default is the last 30 days. At most one year at a time.
 */
class RevenueReportRequest extends FormRequest
{
    public const DEFAULT_DAYS = 30;

    public const MAX_DAYS = 366;

    public function authorize(): bool
    {
        return true; // the route is already behind the "admin" middleware
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'group' => ['nullable', Rule::in(array_keys(ReportService::GROUPS))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'from.date_format' => 'Từ ngày phải có dạng năm-tháng-ngày.',
            'to.date_format' => 'Đến ngày phải có dạng năm-tháng-ngày.',
            'from.before_or_equal' => 'Từ ngày không được sau hôm nay.',
            'to.after_or_equal' => 'Đến ngày phải từ "từ ngày" trở về sau.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            [$from, $to] = $this->range();
            if ($from->diffInDays($to) + 1 > self::MAX_DAYS) {
                $v->errors()->add('to', 'Mỗi lần xem tối đa '.self::MAX_DAYS.' ngày.');
            }
        });
    }

    public function group(): string
    {
        return $this->input('group') ?: 'day';
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public function range(): array
    {
        $to = $this->filled('to') ? CarbonImmutable::parse($this->input('to')) : CarbonImmutable::today();
        $from = $this->filled('from')
            ? CarbonImmutable::parse($this->input('from'))
            : $to->subDays(self::DEFAULT_DAYS - 1);

        return [$from->startOfDay(), $to->startOfDay()];
    }
}
