<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class SaleController extends Controller
{
    /**
     * Display the client-facing invoice.
     */
    public function invoice(Sale $sale): Factory | View
    {
        return view('tenant.sales.invoice', [
            'sale' => $sale->load(['project', 'items.product']),
        ]);
    }

    /**
     * Display the internal production manifest.
     */
    public function manifest(Sale $sale): Factory | View
    {
        return view('tenant.sales.manifest', [
            'sale' => $sale->load(['project', 'items.product']),
        ]);
    }
}
