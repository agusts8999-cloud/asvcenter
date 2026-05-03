<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepositEntryRequest;
use App\Http\Requests\UpdateFxRateRequest;
use App\Models\BankAccount;
use App\Models\DepositEntry;
use App\Services\DepositBalanceService;
use App\Services\FxRateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepositEntryController extends Controller
{
    public function __construct(
        private readonly FxRateService $fxRates,
        private readonly DepositBalanceService $balance,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', DepositEntry::class);

        $entries = DepositEntry::query()
            ->with('bankAccount')
            ->orderByDesc('deposited_at')
            ->orderByDesc('id')
            ->paginate(20);

        $bankAccounts = BankAccount::query()->orderBy('name')->get();
        $currentRate = $this->fxRates->currentIdrPerUsd();
        $availableIdr = $this->balance->availableIdr();
        $totalDepositedIdr = $this->balance->totalDepositedIdr();
        $totalSpentIdr = $this->balance->totalSpentIdr();

        return view('deposits.index', compact(
            'entries',
            'bankAccounts',
            'currentRate',
            'availableIdr',
            'totalDepositedIdr',
            'totalSpentIdr',
        ));
    }

    public function store(StoreDepositEntryRequest $request): RedirectResponse
    {
        $rate = $this->fxRates->currentIdrPerUsd();
        if ($rate === null || $rate === '') {
            throw ValidationException::withMessages([
                'amount_idr' => __('deposits.fx_rate_required'),
            ]);
        }

        $validated = $request->validated();
        $idr = (string) $validated['amount_idr'];
        $amountUsd = bcdiv($idr, $rate, 2);

        DepositEntry::query()->create([
            'bank_account_id' => $validated['bank_account_id'],
            'amount_idr' => $idr,
            'idr_per_usd' => $rate,
            'amount_usd' => $amountUsd,
            'deposited_at' => $validated['deposited_at'] ?? now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('deposits.index')->with('status', __('deposits.entry_saved'));
    }

    public function updateFxRate(UpdateFxRateRequest $request): RedirectResponse
    {
        $idrPerUsd = (string) $request->validated('idr_per_usd');
        $this->fxRates->updateRate($idrPerUsd, $request->user());

        return redirect()->route('deposits.index')->with('status', __('deposits.fx_rate_updated'));
    }
}
