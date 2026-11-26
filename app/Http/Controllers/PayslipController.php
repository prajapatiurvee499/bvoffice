<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Record;
use App\Support\Modules;
use App\Support\Payslip;

/** Downloads the salary slip (PDF) for one payroll record. */
class PayslipController extends Controller
{
    public function download(int $id)
    {
        abort_unless(Modules::allowed(Modules::get('payroll')), 403, 'You do not have access to payroll.');

        $row = Record::of('payroll')->newQuery()->findOrFail($id);
        $slip = Payslip::build($row);
        AuditLog::log('export', 'payroll', $row->id, 'Downloaded salary slip ' . $slip['period']);

        // With dompdf installed (composer require dompdf/dompdf) the slip downloads as a real PDF.
        if (class_exists(\Dompdf\Dompdf::class)) {
            $html = view('payroll.salary-slip', ['s' => $slip, 'mode' => 'pdf'])->render();

            $options = new \Dompdf\Options();
            $options->set('defaultFont', 'DejaVu Sans');
            $options->set('isRemoteEnabled', false);

            $pdf = new \Dompdf\Dompdf($options);
            $pdf->loadHtml($html, 'UTF-8');
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $slip['filename'] . '"',
            ]);
        }

        // Fallback until the package is installed: printable page that opens the browser's "Save as PDF".
        return response(view('payroll.salary-slip', ['s' => $slip, 'mode' => 'html'])->render());
    }
}
