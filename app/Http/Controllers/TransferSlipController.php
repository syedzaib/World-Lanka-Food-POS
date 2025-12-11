<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class TransferSlipController extends Controller
{
    /**
     * Generate and download a transfer slip as PDF.
     * Route: /transfer-slips/{transfer}/download
     */
    public function downloadPdf(Transfer $transfer)
    {
        if (!$transfer->slip) {
            return response()->json(['error' => 'No slip data found for this transfer.'], 404);
        }

        $data = [
            'transfer' => $transfer,
            'slip' => $transfer->slip,
            'items' => $transfer->items,
        ];

        $pdf = Pdf::loadView('transfer-slip', $data);

        return $pdf->download('transfer-' . $transfer->transfer_no . '.pdf');
    }

    /**
     * Display transfer slip as HTML.
     * Route: /transfer-slips/{transfer}
     */
    public function show(Transfer $transfer)
    {
        if (!$transfer->slip) {
            return response()->json(['error' => 'No slip data found for this transfer.'], 404);
        }

        $data = [
            'transfer' => $transfer,
            'slip' => $transfer->slip,
            'items' => $transfer->items,
        ];

        return view('transfer-slip', $data);
    }
}
