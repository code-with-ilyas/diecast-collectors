<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Show web preview of invoice (HTML)
     */
    public function preview(Sale $sale)
    {
        $sale->load(['items.product']);
        $invoice = $this->buildInvoiceData($sale);

        return view('admin.sales.invoice-preview', compact('sale', 'invoice'));
    }

    /**
     * Download invoice as PDF
     */
    public function download(Sale $sale)
    {
        $sale->load(['items.product']);
        $invoice = $this->buildInvoiceData($sale);

        $pdf = Pdf::loadView('admin.sales.invoice-pdf', compact('sale', 'invoice'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'sans-serif',
            ]);

        $filename = 'Invoice-' . $invoice['invoice_number'] . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Build invoice data (store info + invoice number)
     */
    private function buildInvoiceData(Sale $sale): array
    {
        $invoiceNumber = 'INV-' . $sale->sale_date->format('Y') . '-' . str_pad($sale->id, 4, '0', STR_PAD_LEFT);

        return [
            'invoice_number' => $invoiceNumber,
            'store' => [
                'name' => Setting::get('store_name', 'Diecast Collectors By Faizan'),
                'tagline' => Setting::get('footer_description', 'Premium Hot Wheels & Diecast Models in Pakistan'),
                'phone' => Setting::get('store_phone', '+92 349 1583681'),
                'whatsapp' => Setting::get('store_whatsapp', '923491583681'),
                'email' => Setting::get('store_email', 'hello@diecastcollectors.pk'),
                'address' => Setting::get('store_address', 'Karachi, Pakistan'),
                'website' => Setting::get('store_website', 'www.diecastcollectors.pk'),
                'logo' => Setting::get('store_logo', null),
            ],
        ];
    }
}