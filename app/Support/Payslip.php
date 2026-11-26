<?php

namespace App\Support;

use App\Models\Company;
use App\Models\Record;
use Carbon\Carbon;

/**
 * Builds everything the salary-slip template needs from a payroll row,
 * the matching employee record and the company the payroll belongs to.
 */
class Payslip
{
    private const EARN_PARTS = ['hra', 'special_allowance', 'conveyance', 'medical', 'bonus', 'other_earnings'];
    private const DED_PARTS  = ['pf', 'esi', 'pt', 'tds', 'loan_recovery', 'other_deductions'];

    /** Fill allowances / deductions / net pay from the itemised amounts when the payroll form is saved. */
    public static function totals(array $d): array
    {
        $sum = function (array $keys) use ($d) {
            $t = 0.0;
            foreach ($keys as $k) {
                $t += (float) ($d[$k] ?? 0);
            }
            return $t;
        };

        // Itemised amounts win over the typed totals; with no items the typed totals are kept.
        $earn = $sum(self::EARN_PARTS);
        $ded  = $sum(self::DED_PARTS);
        $allowances = $earn > 0 ? round($earn, 2) : (float) ($d['allowances'] ?? 0);
        $deductions = $ded > 0 ? round($ded, 2) : (float) ($d['deductions'] ?? 0);
        if ($earn > 0) {
            $d['allowances'] = $allowances;
        }
        if ($ded > 0) {
            $d['deductions'] = $deductions;
        }
        $d['net_pay'] = round((float) ($d['basic'] ?? 0) + $allowances - $deductions, 2);
        return $d;
    }

    /** Build the data array for resources/views/payroll/salary-slip.blade.php */
    public static function build($row): array
    {
        $company = $row->company_id ? Company::find($row->company_id) : null;

        $emp = null;
        if ($row->employee) {
            $q = Record::of('employees')->newQuery()->withoutGlobalScopes()->whereNull('deleted_at')
                ->where('full_name', $row->employee);
            $row->company_id ? $q->where('company_id', $row->company_id) : $q->whereNull('company_id');
            $emp = $q->first();
        }

        $f = fn ($k) => (float) ($row->{$k} ?? 0);

        // Earnings: if nothing is itemised, the stored "allowances" total is shown as Other Earnings.
        $earn = [
            'Basic Salary'               => $f('basic'),
            'House Rent Allowance (HRA)' => $f('hra'),
            'Special Allowance'          => $f('special_allowance'),
            'Conveyance Allowance'       => $f('conveyance'),
            'Medical Allowance'          => $f('medical'),
            'Bonus / Incentive'          => $f('bonus'),
            'Other Earnings'             => $f('other_earnings'),
        ];
        $itemisedEarn = $earn['House Rent Allowance (HRA)'] + $earn['Special Allowance'] + $earn['Conveyance Allowance']
            + $earn['Medical Allowance'] + $earn['Bonus / Incentive'] + $earn['Other Earnings'];
        if ($itemisedEarn == 0 && $f('allowances') > 0) {
            $earn['Other Earnings'] = $f('allowances');
        }

        $ded = [
            'Provident Fund (PF)'             => $f('pf'),
            'Employee State Insurance (ESI)'  => $f('esi'),
            'Professional Tax (PT)'           => $f('pt'),
            'Income Tax (TDS)'                => $f('tds'),
            'Loan / Advance Recovery'         => $f('loan_recovery'),
            'Other Deductions'                => $f('other_deductions'),
        ];
        if (array_sum($ded) == 0 && $f('deductions') > 0) {
            $ded['Other Deductions'] = $f('deductions');
        }

        $gross = array_sum($earn);
        $total = array_sum($ded);
        $net   = round($gross - $total, 2);

        try {
            $period = Carbon::createFromFormat('!Y-m', (string) $row->period)->format('F Y');
        } catch (\Throwable $e) {
            $period = (string) $row->period;
        }

        $dash = fn ($v) => ($v === null || trim((string) $v) === '') ? '-' : (string) $v;
        $num  = fn ($k) => ($row->{$k} === null || $row->{$k} === '') ? '-' : rtrim(rtrim(number_format((float) $row->{$k}, 2, '.', ''), '0'), '.');
        $date = fn ($v) => $v ? Carbon::parse($v)->format('d/m/Y') : '-';

        return [
            'company' => [
                'name'    => $company->name ?? config('bvinfy.name'),
                'address' => $company->address ?? '',
                'gstin'   => $company->gstin ?? '',
                'logo'    => self::logo($company),
            ],
            'period' => $period,
            'emp' => [
                'name'        => $dash($emp->full_name ?? $row->employee),
                'code'        => $dash($emp->employee_code ?? null),
                'designation' => $dash($emp->job_title ?? null),
                'department'  => $dash($emp->department ?? null),
                'joining'     => $date($emp->joining_date ?? null),
                'pan'         => $dash($emp->pan ?? null),
                'bank'        => $dash($emp->bank_name ?? null),
                'account'     => $dash($emp->bank_account ?? null),
                'uan'         => $dash($emp->uan ?? null),
                'pf_no'       => $dash($emp->pf_number ?? null),
                'esi_no'      => $dash($emp->esi_number ?? null),
                'location'    => $dash($emp->location ?? null),
            ],
            'days' => [
                'working' => $num('working_days'),
                'present' => $num('days_present'),
                'leave'   => $num('paid_leave'),
                'lop'     => $num('lop_days'),
                'paid'    => $num('days_paid'),
            ],
            'earnings'    => $earn,
            'deductions'  => $ded,
            'gross'       => $gross,
            'total_ded'   => $total,
            'net'         => $net,
            'net_words'   => self::words($net),
            'mode'        => $dash($row->payment_mode) === '-' ? 'Bank Transfer' : $row->payment_mode,
            'employer'    => [
                'pf'       => $f('employer_pf'),
                'esi'      => $f('employer_esi'),
                'gratuity' => $f('gratuity'),
            ],
            'filename' => 'Salary-Slip-' . preg_replace('/[^A-Za-z0-9]+/', '-', trim(($emp->employee_code ?? $row->employee ?? 'employee') . '-' . $row->period, '-')) . '.pdf',
        ];
    }

    /** Company logo as an inline data URI sized to fit the 96px logo box, or null. */
    private static function logo(?Company $company): ?array
    {
        if (!$company || !$company->logo) {
            return null;
        }
        $path = public_path($company->logo);
        if (!is_file($path) || !str_starts_with($company->logo, 'uploads/logos/')) {
            return null;
        }
        $info = @getimagesize($path);
        $mime = $info['mime'] ?? '';
        if (!$info || !in_array($mime, ['image/png', 'image/jpeg', 'image/gif'], true)) {
            return null;
        }
        $box = 96;
        $scale = min($box / max(1, $info[0]), $box / max(1, $info[1]), 1);
        return [
            'src' => 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path)),
            'w'   => max(1, (int) round($info[0] * $scale)),
            'h'   => max(1, (int) round($info[1] * $scale)),
        ];
    }

    /** 1234567.5 => "12,34,567.50" (Indian digit grouping) */
    public static function inr($v): string
    {
        $v = round((float) $v, 2);
        $neg = $v < 0;
        [$int, $dec] = explode('.', number_format(abs($v), 2, '.', ''));
        $last3 = substr($int, -3);
        $rest = substr($int, 0, -3);
        if ($rest !== '' && $rest !== false) {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',';
        }
        return ($neg ? '-' : '') . $rest . $last3 . '.' . $dec;
    }

    /** 45250.5 => "Forty Five Thousand Two Hundred Fifty Rupees and Fifty Paise Only" */
    public static function words($amount): string
    {
        $amount = round((float) $amount, 2);
        $rupees = (int) floor(abs($amount));
        $paise  = (int) round((abs($amount) - $rupees) * 100);
        if ($paise === 100) {
            $rupees++;
            $paise = 0;
        }
        $out = ($rupees === 0 ? 'Zero' : self::inWords($rupees)) . ' Rupees';
        if ($paise > 0) {
            $out .= ' and ' . self::inWords($paise) . ' Paise';
        }
        return $out . ' Only';
    }

    private static function inWords(int $n): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
                 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $parts = [];
        foreach ([10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand'] as $div => $name) {
            if ($n >= $div) {
                $parts[] = self::inWords(intdiv($n, $div)) . ' ' . $name;
                $n %= $div;
            }
        }
        if ($n >= 100) {
            $parts[] = $ones[intdiv($n, 100)] . ' Hundred';
            $n %= 100;
        }
        if ($n > 0) {
            $parts[] = $n < 20 ? $ones[$n] : trim($tens[intdiv($n, 10)] . ' ' . $ones[$n % 10]);
        }
        return implode(' ', $parts);
    }
}
