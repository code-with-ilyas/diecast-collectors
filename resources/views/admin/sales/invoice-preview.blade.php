<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Invoice Preview</h2>
                <p class="text-xs text-slate-500">Sale #{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }} · {{ $invoice['invoice_number'] }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.sales.show', $sale) }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.02] px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.06] transition">
                    ← Back
                </a>
                <a href="{{ route('admin.sales.invoice.download', $sale) }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-white text-slate-900 rounded-2xl p-8 max-w-4xl mx-auto shadow-2xl">
        {{-- Preview — Same as PDF layout --}}
        <div style="font-family: 'DejaVu Sans', sans-serif;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #8b5cf6; padding-bottom: 20px; margin-bottom: 25px;">
                <div>
                    <h1 style="font-size: 24px; font-weight: 900; color: #0f0d14; margin: 0;">DIECAST<span style="color: #8b5cf6;">·</span>COLLECTORS</h1>
                    <p style="font-size: 10px; color: #666; margin: 4px 0;">{{ $invoice['store']['tagline'] }}</p>
                    <div style="font-size: 9px; color: #888; margin-top: 8px; line-height: 1.6;">
                        📞 {{ $invoice['store']['phone'] }}<br>
                        ✉️ {{ $invoice['store']['email'] }}<br>
                        📍 {{ $invoice['store']['address'] }}
                    </div>
                </div>
                <div style="text-align: right;">
                    <h2 style="font-size: 32px; font-weight: 900; color: #8b5cf6; letter-spacing: 2px; margin: 0;">INVOICE</h2>
                    <div style="font-size: 13px; font-weight: 700; color: #0f0d14; margin-top: 5px;">#{{ $invoice['invoice_number'] }}</div>
                    <div style="font-size: 10px; color: #666; margin-top: 5px;">{{ $sale->sale_date->format('d M Y') }}</div>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 25px; gap: 20px;">
                <div style="flex: 1; background: #f8f7fc; border-left: 4px solid #8b5cf6; padding: 12px 15px;">
                    <h3 style="font-size: 9px; text-transform: uppercase; letter-spacing: 1.5px; color: #8b5cf6; font-weight: 700; margin: 0 0 6px 0;">Bill To</h3>
                    <div style="font-size: 13px; font-weight: 700; color: #0f0d14; margin-bottom: 3px;">{{ $sale->customer_name }}</div>
                    @if($sale->customer_phone)
                    <div style="font-size: 10px; color: #555;">📞 {{ $sale->customer_phone }}</div>
                    @endif
                    @if($sale->customer_address)
                    <div style="font-size: 10px; color: #555;">📍 {{ $sale->customer_address }}</div>
                    @endif
                </div>
                <div style="flex: 1; background: #f8f7fc; border-left: 4px solid #8b5cf6; padding: 12px 15px;">
                    <h3 style="font-size: 9px; text-transform: uppercase; letter-spacing: 1.5px; color: #8b5cf6; font-weight: 700; margin: 0 0 6px 0;">Invoice Details</h3>
                    <div style="font-size: 10px; color: #555; line-height: 1.5;">
                        <strong>Invoice #:</strong> {{ $invoice['invoice_number'] }}<br>
                        <strong>Date:</strong> {{ $sale->sale_date->format('d M Y') }}<br>
                        <strong>Items:</strong> {{ $sale->items->sum('quantity') }}
                    </div>
                </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #0f0d14; color: #ffffff;">
                        <th style="padding: 10px 8px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; width: 5%;">#</th>
                        <th style="padding: 10px 8px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; width: 45%;">Product</th>
                        <th style="padding: 10px 8px; text-align: center; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; width: 10%;">Qty</th>
                        <th style="padding: 10px 8px; text-align: right; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; width: 15%;">Price</th>
                        <th style="padding: 10px 8px; text-align: right; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; width: 25%;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $index => $item)
                    <tr style="border-bottom: 1px solid #e5e5eb;">
                        <td style="padding: 10px 8px; text-align: center; font-size: 10px; color: #333;">{{ $index + 1 }}</td>
                        <td style="padding: 10px 8px; font-size: 10px;">
                            <div style="font-weight: 700; color: #0f0d14;">{{ $item->product->name ?? 'Deleted Product' }}</div>
                            @if($item->product && $item->product->sku)
                            <div style="font-size: 8px; color: #999; font-family: monospace;">SKU: {{ $item->product->sku }}</div>
                            @endif
                        </td>
                        <td style="padding: 10px 8px; text-align: center; font-size: 10px; color: #333;">{{ $item->quantity }}</td>
                        <td style="padding: 10px 8px; text-align: right; font-size: 10px; color: #333;">Rs {{ number_format($item->selling_price) }}</td>
                        <td style="padding: 10px 8px; text-align: right; font-size: 10px; font-weight: 700; color: #0f0d14;">Rs {{ number_format($item->total) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="display: flex; justify-content: flex-end; margin-bottom: 30px;">
                <table style="width: 280px;">
                    <tr>
                        <td style="padding: 6px 0; font-size: 11px; color: #666;">Subtotal</td>
                        <td style="padding: 6px 0; text-align: right; font-size: 11px; color: #0f0d14; font-weight: 600;">Rs {{ number_format($sale->total_amount + $sale->discount) }}</td>
                    </tr>
                    @if($sale->discount > 0)
                    <tr>
                        <td style="padding: 6px 0; font-size: 11px; color: #666;">Discount</td>
                        <td style="padding: 6px 0; text-align: right; font-size: 11px; color: #dc2626; font-weight: 600;">- Rs {{ number_format($sale->discount) }}</td>
                    </tr>
                    @endif
                    <tr style="border-top: 2px solid #8b5cf6;">
                        <td style="padding-top: 10px; font-size: 14px; font-weight: 900; color: #0f0d14;">TOTAL</td>
                        <td style="padding-top: 10px; text-align: right; font-size: 14px; font-weight: 900; color: #8b5cf6;">Rs {{ number_format($sale->total_amount) }}</td>
                    </tr>
                </table>
            </div>

            <div style="border-top: 2px solid #e5e5eb; padding-top: 20px; text-align: center;">
                <div style="font-size: 15px; font-weight: 700; color: #8b5cf6; margin-bottom: 8px;">💬 Thank you for your purchase!</div>
                <div style="font-size: 9px; color: #888; line-height: 1.6;">
                    For inquiries, contact us on WhatsApp: <strong>+{{ $invoice['store']['whatsapp'] }}</strong><br>
                    Email: <strong>{{ $invoice['store']['email'] }}</strong>
                </div>
                <div style="font-size: 10px; font-weight: 700; color: #0f0d14; margin-top: 12px;">
                    {{ $invoice['store']['name'] }} · {{ $invoice['store']['website'] }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>