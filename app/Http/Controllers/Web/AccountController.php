<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Account;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Account::class, 'account');
    }

    public function index(): View
    {
        $accounts = Account::query()->with('vendor')->orderByDesc('id')->paginate(15);

        return view('accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();

        return view('accounts.create', compact('vendors'));
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (($data['api_key'] ?? '') === '') {
            $data['api_key'] = null;
        }
        Account::query()->create($data);

        return redirect()->route('accounts.index')->with('status', __('messages.status_saved'));
    }

    public function show(Account $account): View
    {
        $account->load('vendor', 'services');

        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();

        return view('accounts.edit', compact('account', 'vendors'));
    }

    public function update(UpdateAccountRequest $request, Account $account): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if (array_key_exists('api_key', $data) && $data['api_key'] === '') {
            $data['api_key'] = null;
        }
        $account->update($data);

        return redirect()->route('accounts.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(Account $account): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $account->delete(), 'accounts.index');
    }
}
