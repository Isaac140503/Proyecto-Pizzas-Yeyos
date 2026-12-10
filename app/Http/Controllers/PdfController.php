<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function generarPdf()
    {
        $invoice = (object) ['id' => 101, 'cliente' => 'Isaac Salas'];

        $pdf = Pdf::loadView('pdf.factura', compact('invoice'));

        // Opción A: Descargar directamente el PDF
        return $pdf->download('factura-101.pdf');

        // Opción B: Mostrarlo en el navegador (vista previa)
        // return $pdf->stream('factura-101.pdf');
    }
}