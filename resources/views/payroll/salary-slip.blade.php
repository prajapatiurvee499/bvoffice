@php
    $inr = fn ($v) => \App\Support\Payslip::inr($v);
    $amt = fn ($v) => ((float) $v) != 0 ? \App\Support\Payslip::inr($v) : '';
    $eRows = array_keys($s['earnings']);
    $dRows = array_keys($s['deductions']);
    $rowCount = 8;
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Salary Slip - {{ $s['emp']['name'] }} - {{ $s['period'] }}</title>
<style>
    @@page { margin: 22px; }
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #111; margin: 0; }
    .frame { border: 2px solid #1F3A5F; padding: 18px 16px 12px 16px; }
    table { width: 100%; border-collapse: collapse; }
    td, th { border: 1px solid #333; padding: 5px 8px; vertical-align: middle; text-align: left; }
    table.plain td { border: 0; padding: 0; }
    .lbl { background: #E8EEF7; font-weight: bold; }
    .c { text-align: center; }
    .r { text-align: right; }
    .navy { background: #1F3A5F; color: #fff; font-weight: bold; }
    .banner { background: #1F3A5F; color: #fff; font-weight: bold; font-size: 16px; letter-spacing: .5px; text-align: center; padding: 8px 0; margin-top: 14px; }
    .month { text-align: right; font-weight: bold; font-size: 11px; margin: 10px 0 6px 0; }
    .company { font-size: 21px; font-weight: bold; color: #1F3A5F; text-align: center; }
    .addr { text-align: center; font-size: 10px; margin-top: 4px; line-height: 1.5; }
    table.plain td.logo { border: 1px solid #888; width: 100px; height: 100px; text-align: center; vertical-align: middle; }
    .sp { height: 12px; }
    .heading { font-weight: bold; color: #1F3A5F; font-size: 10.5px; margin: 8px 0 3px 0; }
    .sign td { padding-top: 4px; text-align: center; }
    .foot { text-align: center; color: #777; font-size: 9px; margin-top: 10px; }
    .tools { padding: 10px; text-align: center; font-family: Arial, sans-serif; }
    .tools button { font-size: 14px; padding: 8px 18px; cursor: pointer; }
    @@media print { .tools { display: none; } }
</style>
</head>
<body>
@if($mode === 'html')
<div class="tools"><button type="button" onclick="window.print()">Download / Print as PDF</button>
    <div style="font-size:11px;color:#666;margin-top:6px">Choose “Save as PDF” as the printer. (Install <b>dompdf</b> with <code>composer require dompdf/dompdf</code> for one-click PDF downloads.)</div></div>
@endif
<div class="frame">

    <table class="plain">
        <tr>
            @if($s['company']['logo'])
            <td style="width:112px;">
                <table class="plain"><tr><td class="logo"><img src="{{ $s['company']['logo']['src'] }}" width="{{ $s['company']['logo']['w'] }}" height="{{ $s['company']['logo']['h'] }}" alt=""></td></tr></table>
            </td>
            @endif
            <td style="text-align:center;">
                <div class="company">{{ strtoupper($s['company']['name']) }}</div>
                <div class="addr">
                    @if($s['company']['address']){{ $s['company']['address'] }}<br>@endif
                    @if($s['company']['gstin']){{ $s['company']['gstin'] }}@endif
                </div>
            </td>
            @if($s['company']['logo'])<td style="width:112px;"></td>@endif
        </tr>
    </table>

    <div class="banner">SALARY SLIP</div>
    <div class="month">For the month of: {{ $s['period'] }}</div>

    <table>
        <tr><td class="lbl" style="width:19%">Employee Name</td><td style="width:31%">{{ $s['emp']['name'] }}</td><td class="lbl" style="width:19%">Employee ID</td><td style="width:31%">{{ $s['emp']['code'] }}</td></tr>
        <tr><td class="lbl">Designation</td><td>{{ $s['emp']['designation'] }}</td><td class="lbl">Department</td><td>{{ $s['emp']['department'] }}</td></tr>
        <tr><td class="lbl">Date of Joining</td><td>{{ $s['emp']['joining'] }}</td><td class="lbl">PAN</td><td>{{ $s['emp']['pan'] }}</td></tr>
        <tr><td class="lbl">Bank Name</td><td>{{ $s['emp']['bank'] }}</td><td class="lbl">Bank A/C No.</td><td>{{ $s['emp']['account'] }}</td></tr>
        <tr><td class="lbl">UAN</td><td>{{ $s['emp']['uan'] }}</td><td class="lbl">PF No.</td><td>{{ $s['emp']['pf_no'] }}</td></tr>
        <tr><td class="lbl">ESI No.</td><td>{{ $s['emp']['esi_no'] }}</td><td class="lbl">Location</td><td>{{ $s['emp']['location'] }}</td></tr>
    </table>

    <div class="sp"></div>

    <table>
        <tr class="lbl">
            <td class="lbl c" style="width:20%">Total Working Days</td><td class="lbl c" style="width:20%">Days Present</td><td class="lbl c" style="width:20%">Paid Leave</td>
            <td class="lbl c" style="width:20%">LOP Days</td><td class="lbl c" style="width:20%">Days Paid</td>
        </tr>
        <tr>
            <td class="c">{{ $s['days']['working'] }}</td><td class="c">{{ $s['days']['present'] }}</td><td class="c">{{ $s['days']['leave'] }}</td>
            <td class="c">{{ $s['days']['lop'] }}</td><td class="c">{{ $s['days']['paid'] }}</td>
        </tr>
    </table>

    <div class="sp"></div>

    <table>
        <tr class="navy">
            <td class="navy" style="width:32%">EARNINGS</td><td class="navy r" style="width:18%">Amount (₹)</td>
            <td class="navy" style="width:32%">DEDUCTIONS</td><td class="navy r" style="width:18%">Amount (₹)</td>
        </tr>
        @for($i = 0; $i < $rowCount; $i++)
        <tr>
            <td style="height:17px">{{ $eRows[$i] ?? '' }}</td>
            <td class="r">{{ isset($eRows[$i]) ? $amt($s['earnings'][$eRows[$i]]) : '' }}</td>
            <td>{{ $dRows[$i] ?? '' }}</td>
            <td class="r">{{ isset($dRows[$i]) ? $amt($s['deductions'][$dRows[$i]]) : '' }}</td>
        </tr>
        @endfor
        <tr>
            <td class="lbl" style="height:22px">Gross Earnings</td><td class="lbl r">{{ $inr($s['gross']) }}</td>
            <td class="lbl">Total Deductions</td><td class="lbl r">{{ $inr($s['total_ded']) }}</td>
        </tr>
    </table>

    <div class="sp"></div>

    <table>
        <tr>
            <td class="lbl" style="width:75%;padding:9px 8px">NET SALARY (Gross Earnings − Total Deductions)</td>
            <td class="lbl r" style="padding:9px 8px">₹ {{ $inr($s['net']) }}</td>
        </tr>
        <tr><td colspan="2" style="padding:7px 8px"><b>Net Salary in words:</b> {{ $s['net_words'] }}</td></tr>
        <tr><td colspan="2" style="padding:7px 8px"><b>Mode of Payment:</b> &nbsp; {{ $s['mode'] }}</td></tr>
    </table>

    <div class="heading">Employer Contributions (Optional)</div>
    <table>
        <tr><td class="lbl c" style="width:33.3%">Employer PF</td><td class="lbl c" style="width:33.3%">Employer ESI</td><td class="lbl c" style="width:33.4%">Gratuity Provision</td></tr>
        <tr><td class="c">{{ $inr($s['employer']['pf']) }}</td><td class="c">{{ $inr($s['employer']['esi']) }}</td><td class="c">{{ $inr($s['employer']['gratuity']) }}</td></tr>
    </table>

    <div style="height:44px"></div>
    <table class="plain sign">
        <tr>
            <td style="width:4%"></td>
            <td style="width:38%;border-top:1px solid #333">Employer Signature</td>
            <td style="width:16%"></td>
            <td style="width:38%;border-top:1px solid #333">Employee Signature</td>
            <td style="width:4%"></td>
        </tr>
    </table>

    <div class="foot">This is a computer-generated payslip. Confidential.</div>
</div>
@if($mode === 'html')<script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });</script>@endif
</body>
</html>
