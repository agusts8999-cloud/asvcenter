<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Mail\UserCredentialsMail;
use App\Models\User;
use App\Services\MailSettingsConfigurator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Throwable;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    public function index(): View
    {
        $users = User::query()->with('roles')->orderBy('name')->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = Role::query()->where('guard_name', 'web')->orderBy('name')->get();
        $mailReady = app(MailSettingsConfigurator::class)->isReadyToSend();

        return view('users.create', compact('roles', 'mailReady'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $roles = $data['roles'];
        $plainPassword = $data['password'];
        $sendEmail = $request->boolean('send_password_email');

        unset($data['roles'], $data['send_password_email']);

        $user = User::query()->create($data);
        $user->syncRoles($roles);

        $mailConfigurator = app(MailSettingsConfigurator::class);
        if ($sendEmail && $mailConfigurator->isReadyToSend()) {
            try {
                Mail::to($user->email)->send(new UserCredentialsMail($user, $plainPassword));

                return redirect()->route('users.index')->with('status', __('forms.users.saved_credentials_emailed'));
            } catch (Throwable $e) {
                Log::warning('User credentials email failed', ['exception' => $e]);

                return redirect()->route('users.index')
                    ->with('status', __('messages.status_saved'))
                    ->with('warning', __('forms.users.email_send_failed'));
            }
        }

        return redirect()->route('users.index')->with('status', __('messages.status_saved'));
    }

    public function show(User $user): View
    {
        $user->load('roles');

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $roles = Role::query()->where('guard_name', 'web')->orderBy('name')->get();
        $mailReady = app(MailSettingsConfigurator::class)->isReadyToSend();

        return view('users.edit', compact('user', 'roles', 'mailReady'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $roles = $data['roles'];
        $plainPassword = $data['password'] ?? null;
        $sendEmail = $request->boolean('send_password_email');

        unset($data['roles'], $data['send_password_email']);

        if (empty($data['password'])) {
            unset($data['password']);
            $plainPassword = null;
        }

        $user->update($data);
        $user->syncRoles($roles);

        $mailConfigurator = app(MailSettingsConfigurator::class);
        if ($sendEmail && $plainPassword !== null && $plainPassword !== '' && $mailConfigurator->isReadyToSend()) {
            try {
                Mail::to($user->email)->send(new UserCredentialsMail($user->refresh(), $plainPassword));

                return redirect()->route('users.index')->with('status', __('forms.users.saved_credentials_emailed'));
            } catch (Throwable $e) {
                Log::warning('User credentials email failed', ['exception' => $e]);

                return redirect()->route('users.index')
                    ->with('status', __('messages.status_saved'))
                    ->with('warning', __('forms.users.email_send_failed'));
            }
        }

        return redirect()->route('users.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        return $this->deleteResourceAndRedirect(fn () => $user->delete(), 'users.index');
    }
}
