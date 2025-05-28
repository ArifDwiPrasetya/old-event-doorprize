<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    //
    public function exportPDF(Request $request)
    {
        $eventData = $request->input('dataEvent.event');
        $dataList = $request->input('dataList');

        $pdf = Pdf::loadView('export.peserta', [
            'event' => $eventData,
            'dataList' => $dataList
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('data-peserta-event.pdf');
    }
}
