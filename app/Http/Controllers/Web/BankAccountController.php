<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBankAccountRequest;
use App\Http\Requests\UpdateBankAccountRequest;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(BankAccount::class, 'bank_account');
    }

    public function index(): View
    {
        $bankAccounts = BankAccount::query()->orderBy('name')->paginate(15);

        return view('bank_accounts.index', compact('bankAccounts'));
    }

    public function create(): View
    {
        return view('bank_accounts.create');
    }

    public function store(StoreBankAccountRequest $request): RedirectResponse
    {
        BankAccount::query()->create($request->validated());

        return redirect()->route('bank-accounts.index')->with('status', __('messages.status_saved'));
    }

    public function show(BankAccount $bankAccount): View
    {
        $bankAccount->loadCount(['depositEntries', 'transactions']);

        return view('bank_accounts.show', compact('bankAccount'));
    }

    public function edit(BankAccount $bankAccount): View
    {
        return view('bank_accounts.edit', compact('bankAccount'));
    }

    public function update(UpdateBankAccountRequest $request, BankAccount $bankAccount): RedirectResponse
    {
        $bankAccount->update($request->validated());

        return redirect()->route('bank-accounts.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $bankAccount->delete(), 'bank-accounts.index');
    }
}
