<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\BankAccount;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\Vendor;
use App\Services\DepositBalanceService;
use App\Services\FxRateService;
use App\Services\TransactionAmountService;
use App\Services\TransactionFundingValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionAmountService $amounts,
        private readonly TransactionFundingValidator $funding,
        private readonly FxRateService $fxRates,
        private readonly DepositBalanceService $depositBalance,
    ) {
        $this->authorizeResource(Transaction::class, 'transaction');
    }

    public function index(): View
    {
        $transactions = Transaction::query()
            ->with(['vendor', 'subscription.vendor'])
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();
        $subscriptions = Subscription::query()->with('vendor')->orderBy('name')->get();
        $bankAccounts = BankAccount::query()->orderBy('name')->get();
        $defaultExchangeRate = $this->fxRates->currentIdrPerUsd();
        $availableIdr = $this->depositBalance->availableIdr();

        return view('transactions.create', compact('vendors', 'subscriptions', 'bankAccounts', 'defaultExchangeRate', 'availableIdr'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        return DB::transaction(function () use ($request) {
            $data = $request->transactionPayload();
            $transaction = new Transaction($data);
            $this->amounts->apply($transaction);
            $this->funding->assertCanCreate($transaction);
            $transaction->save();

            return redirect()->route('transactions.index')->with('status', __('messages.status_saved'));
        });
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('vendor', 'subscription.vendor', 'bankAccount');

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();
        $subscriptions = Subscription::query()->with('vendor')->orderBy('name')->get();
        $bankAccounts = BankAccount::query()->orderBy('name')->get();
        $defaultExchangeRate = $this->fxRates->currentIdrPerUsd();
        $availableIdr = $this->depositBalance->availableIdr();
        $transaction->loadMissing('vendor', 'subscription.vendor');

        return view('transactions.edit', compact('transaction', 'vendors', 'subscriptions', 'bankAccounts', 'defaultExchangeRate', 'availableIdr'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $previousAmountIdr = (string) $transaction->amount_idr;

        return DB::transaction(function () use ($request, $transaction, $previousAmountIdr) {
            $data = $request->transactionPayload();
            $transaction->fill($data);
            $this->amounts->apply($transaction);
            $this->funding->assertCanUpdate($transaction, $previousAmountIdr);
            $transaction->save();

            return redirect()->route('transactions.index')->with('status', __('messages.status_saved'));
        });
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(
            fn () => DB::transaction(static fn () => $transaction->delete()),
            'transactions.index',
        );
    }
}
