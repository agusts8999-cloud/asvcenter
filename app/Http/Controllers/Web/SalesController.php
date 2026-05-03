<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Sale::class, 'sale');
    }

    public function index(): View
    {
        $sales = Sale::query()->withCount('customers')->orderBy('name')->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        return view('sales.create');
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        Sale::query()->create($request->validated());

        return redirect()->route('sales.index')->with('status', __('messages.status_saved'));
    }

    public function show(Sale $sale): View
    {
        $sale->load(['customers' => fn ($q) => $q->orderBy('name')]);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale): View
    {
        return view('sales.edit', compact('sale'));
    }

    public function update(UpdateSaleRequest $request, Sale $sale): RedirectResponse
    {
        $sale->update($request->validated());

        return redirect()->route('sales.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $sale->delete(), 'sales.index');
    }
}
