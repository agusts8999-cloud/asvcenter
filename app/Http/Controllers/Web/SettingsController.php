<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\CurrencySettingsRequest;
use App\Http\Requests\Settings\DatabaseEnvRequest;
use App\Http\Requests\Settings\GuiSettingsRequest;
use App\Http\Requests\Settings\CatalogSettingsRequest;
use App\Http\Requests\Settings\EmailSettingsRequest;
use App\Http\Requests\Settings\LocaleSettingsRequest;
use App\Http\Requests\Settings\RolePermissionsUpdateRequest;
use App\Http\Requests\Settings\SystemSettingsRequest;
use App\Http\Requests\Settings\TelegramSettingsRequest;
use App\Http\Requests\Settings\WhatsAppSettingsRequest;
use App\Services\ActivityLogService;
use App\Services\EnvWriterService;
use App\Services\MailSettingsConfigurator;
use App\Services\SettingsService;
use App\Services\SystemLogoService;
use App\Support\ActivityActions;
use App\Support\CatalogOptions;
use App\Support\SettingKeys;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Throwable;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly EnvWriterService $env,
        private readonly ActivityLogService $activityLog,
    ) {
        $this->middleware('can:settings.manage');
    }

    public function index(): RedirectResponse
    {
        return redirect()->route('settings.system');
    }

    public function system(): View
    {
        $changelogPath = base_path('CHANGELOG.md');
        $changelogText = null;
        if (is_file($changelogPath) && is_readable($changelogPath)) {
            $raw = file_get_contents($changelogPath);
            if ($raw !== false) {
                $changelogText = mb_substr($raw, 0, 120000);
            }
        }

        return view('settings.system', [
            'tab' => 'system',
            'appName' => config('app.name'),
            'timezone' => config('app.timezone'),
            'debug' => (bool) config('app.debug'),
            'contactPhone' => $this->settings->get(SettingKeys::SYSTEM_CONTACT_PHONE, ''),
            'contactEmail' => $this->settings->get(SettingKeys::SYSTEM_CONTACT_EMAIL, ''),
            'credits' => $this->settings->get(SettingKeys::SYSTEM_CREDITS, ''),
            'logoPath' => $this->settings->get(SettingKeys::SYSTEM_LOGO_PATH, ''),
            'changelogText' => $changelogText,
            'changelogFilename' => 'CHANGELOG.md',
            'activityLogs' => $this->activityLog->recent(60),
        ]);
    }

    public function updateSystem(SystemSettingsRequest $request, SystemLogoService $logoService): RedirectResponse
    {
        $validated = $request->validated();

        $updates = [
            'APP_NAME' => $validated['app_name'],
            'APP_TIMEZONE' => $validated['app_timezone'],
            'APP_DEBUG' => $validated['app_debug'] ? 'true' : 'false',
        ];

        $result = $this->env->mergeAndWrite($updates, testDatabaseAfterMerge: false, treatEmptyPasswordAsNoop: false, clearConfigAfterWrite: true);
        if (! $result['ok']) {
            return back()->withErrors(['env' => $result['message'] ?? __('settings.env_write_failed')])->withInput();
        }

        $this->settings->set(SettingKeys::SYSTEM_CONTACT_PHONE, $validated['contact_phone'] ?? '', SettingKeys::GROUP_SYSTEM);
        $this->settings->set(SettingKeys::SYSTEM_CONTACT_EMAIL, $validated['contact_email'] ?? '', SettingKeys::GROUP_SYSTEM);
        $this->settings->set(SettingKeys::SYSTEM_CREDITS, $validated['credits'] ?? '', SettingKeys::GROUP_SYSTEM);

        $existingLogo = $this->settings->get(SettingKeys::SYSTEM_LOGO_PATH, '');

        if ($request->hasFile('logo')) {
            try {
                $newPath = $logoService->storeFromUploadedFile($request->file('logo'));
            } catch (RuntimeException) {
                throw ValidationException::withMessages([
                    'logo' => [__('settings.system.logo_process_failed')],
                ]);
            }
            if ($existingLogo) {
                Storage::disk('public')->delete($existingLogo);
            }
            $this->settings->set(SettingKeys::SYSTEM_LOGO_PATH, $newPath, SettingKeys::GROUP_SYSTEM);
        } elseif ($request->boolean('remove_logo') && $existingLogo) {
            Storage::disk('public')->delete($existingLogo);
            $this->settings->set(SettingKeys::SYSTEM_LOGO_PATH, null, SettingKeys::GROUP_SYSTEM);
        }

        $props = [];
        if ($request->hasFile('logo')) {
            $props['logo'] = 'uploaded';
        } elseif ($request->boolean('remove_logo')) {
            $props['logo'] = 'removed';
        }

        $this->activityLog->log(
            $request->user()?->id,
            ActivityActions::SETTINGS_SYSTEM_UPDATED,
            __('activity.settings_system'),
            $props
        );

        return back()->with('status', __('settings.saved'));
    }

    public function clearConfigCache(): RedirectResponse
    {
        try {
            Artisan::call('config:clear');
        } catch (Throwable) {
            return back()->withErrors(['cache' => __('settings.config_clear_failed')]);
        }

        $this->activityLog->log(
            request()->user()?->id,
            ActivityActions::SETTINGS_CONFIG_CLEARED,
            __('activity.settings_config_cleared')
        );

        return back()->with('status', __('settings.config_cleared'));
    }

    public function currency(): View
    {
        return view('settings.currency', [
            'tab' => 'currency',
            'defaultCode' => $this->settings->get(SettingKeys::CURRENCY_DEFAULT, 'USD'),
            'displayFormat' => $this->settings->get(SettingKeys::CURRENCY_FORMAT, ''),
            'thousandSeparator' => $this->settings->get(SettingKeys::CURRENCY_THOUSAND_SEP, '.'),
            'decimalSeparator' => $this->settings->get(SettingKeys::CURRENCY_DECIMAL_SEP, ','),
            'symbolPosition' => $this->settings->get(SettingKeys::CURRENCY_SYMBOL_POSITION, 'prefix'),
            'symbolIdr' => $this->settings->get(SettingKeys::CURRENCY_SYMBOL_IDR, 'Rp'),
            'symbolUsd' => $this->settings->get(SettingKeys::CURRENCY_SYMBOL_USD, '$'),
        ]);
    }

    public function updateCurrency(CurrencySettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->set(SettingKeys::CURRENCY_DEFAULT, strtoupper($validated['default_code']), SettingKeys::GROUP_CURRENCY);
        $this->settings->set(SettingKeys::CURRENCY_FORMAT, $validated['display_format'] ?? '', SettingKeys::GROUP_CURRENCY);
        $this->settings->set(SettingKeys::CURRENCY_THOUSAND_SEP, $validated['thousand_separator'], SettingKeys::GROUP_CURRENCY);
        $this->settings->set(SettingKeys::CURRENCY_DECIMAL_SEP, $validated['decimal_separator'], SettingKeys::GROUP_CURRENCY);
        $this->settings->set(SettingKeys::CURRENCY_SYMBOL_POSITION, $validated['symbol_position'], SettingKeys::GROUP_CURRENCY);
        $this->settings->set(SettingKeys::CURRENCY_SYMBOL_IDR, $validated['symbol_idr'], SettingKeys::GROUP_CURRENCY);
        $this->settings->set(SettingKeys::CURRENCY_SYMBOL_USD, $validated['symbol_usd'], SettingKeys::GROUP_CURRENCY);

        return back()->with('status', __('settings.saved'));
    }

    public function locale(): View
    {
        return view('settings.locale', [
            'tab' => 'locale',
            'defaultLocale' => $this->settings->get(SettingKeys::LOCALE_DEFAULT, config('app.locale')),
        ]);
    }

    public function updateLocale(LocaleSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->set(SettingKeys::LOCALE_DEFAULT, $validated['default_locale'], SettingKeys::GROUP_LOCALE);

        return back()->with('status', __('settings.saved'));
    }

    public function roles(): View
    {
        $roles = Role::query()->where('guard_name', 'web')->withCount('permissions')->orderBy('name')->get();

        return view('settings.roles', [
            'tab' => 'roles',
            'roles' => $roles,
        ]);
    }

    public function editRole(Role $role): View
    {
        abort_unless($role->guard_name === 'web', 404);

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('settings.role_edit', [
            'tab' => 'roles',
            'role' => $role,
            'permissions' => $permissions,
            'assigned' => $role->permissions->pluck('name')->all(),
        ]);
    }

    public function updateRole(RolePermissionsUpdateRequest $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);

        $validated = $request->validated();
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('settings.roles')
            ->with('status', __('settings.role_permissions_updated', ['role' => $role->name]));
    }

    public function database(): View
    {
        $default = config('database.default');
        $conn = config('database.connections.'.$default, []);

        return view('settings.database', [
            'tab' => 'database',
            'db_connection' => (string) ($conn['driver'] ?? $default),
            'db_host' => (string) ($conn['host'] ?? ''),
            'db_port' => (int) ($conn['port'] ?? 5432),
            'db_database' => (string) ($conn['database'] ?? ''),
            'db_username' => (string) ($conn['username'] ?? ''),
            'db_charset' => (string) ($conn['charset'] ?? 'utf8'),
            'db_sslmode' => (string) ($conn['sslmode'] ?? 'prefer'),
        ]);
    }

    public function updateDatabase(DatabaseEnvRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $updates = [
            'DB_CONNECTION' => $validated['db_connection'],
            'DB_HOST' => $validated['db_host'],
            'DB_PORT' => (string) $validated['db_port'],
            'DB_DATABASE' => $validated['db_database'],
            'DB_USERNAME' => $validated['db_username'],
            'DB_CHARSET' => $validated['db_charset'] ?: ($validated['db_connection'] === 'mysql' ? 'utf8mb4' : 'utf8'),
            'DB_SSLMODE' => $validated['db_sslmode'] ?: 'prefer',
        ];

        if ($request->filled('db_password')) {
            $updates['DB_PASSWORD'] = (string) $validated['db_password'];
        }

        $result = $this->env->mergeAndWrite(
            $updates,
            testDatabaseAfterMerge: true,
            treatEmptyPasswordAsNoop: true,
            clearConfigAfterWrite: true,
        );

        if (! $result['ok']) {
            return back()->withErrors(['database' => $result['message'] ?? __('settings.db_test_failed')])->withInput();
        }

        return back()->with('status', __('settings.db_saved'));
    }

    public function whatsapp(): View
    {
        return view('settings.whatsapp', [
            'tab' => 'whatsapp',
            'apiUrl' => $this->settings->get(SettingKeys::WHATSAPP_API_URL, ''),
            'toNumber' => $this->settings->get(SettingKeys::WHATSAPP_TO, ''),
            'hasToken' => filled($this->settings->get(SettingKeys::WHATSAPP_TOKEN)),
        ]);
    }

    public function updateWhatsapp(WhatsAppSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->set(SettingKeys::WHATSAPP_API_URL, $validated['api_url'] ?? '', SettingKeys::GROUP_MESSAGING);
        $this->settings->set(SettingKeys::WHATSAPP_TO, $validated['to_number'] ?? '', SettingKeys::GROUP_MESSAGING);

        if ($request->filled('token')) {
            $this->settings->set(SettingKeys::WHATSAPP_TOKEN, (string) $validated['token'], SettingKeys::GROUP_MESSAGING);
        }

        return back()->with('status', __('settings.saved'));
    }

    public function telegram(): View
    {
        return view('settings.telegram', [
            'tab' => 'telegram',
            'chatId' => $this->settings->get(SettingKeys::TELEGRAM_CHAT_ID, ''),
            'hasBotToken' => filled($this->settings->get(SettingKeys::TELEGRAM_BOT_TOKEN)),
        ]);
    }

    public function updateTelegram(TelegramSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->set(SettingKeys::TELEGRAM_CHAT_ID, $validated['chat_id'] ?? '', SettingKeys::GROUP_MESSAGING);

        if ($request->filled('bot_token')) {
            $this->settings->set(SettingKeys::TELEGRAM_BOT_TOKEN, (string) $validated['bot_token'], SettingKeys::GROUP_MESSAGING);
        }

        return back()->with('status', __('settings.saved'));
    }

    public function gui(): View
    {
        return view('settings.gui', [
            'tab' => 'gui',
            'theme' => $this->settings->get(SettingKeys::GUI_THEME, 'dark'),
            'density' => $this->settings->get(SettingKeys::GUI_DENSITY, 'comfortable'),
            'layout' => $this->settings->get(SettingKeys::GUI_LAYOUT, 'topnav') ?: 'topnav',
            'showMenu' => ($this->settings->get(SettingKeys::GUI_SHOW_MENU, '1') !== '0'),
            'showAppTitle' => ($this->settings->get(SettingKeys::GUI_SHOW_APP_TITLE, '1') !== '0'),
            'showProfile' => ($this->settings->get(SettingKeys::GUI_SHOW_PROFILE, '1') !== '0'),
            'showNotifications' => ($this->settings->get(SettingKeys::GUI_SHOW_NOTIFICATIONS, '1') !== '0'),
            'showAppVersion' => ($this->settings->get(SettingKeys::GUI_SHOW_APP_VERSION, '1') !== '0'),
        ]);
    }

    public function updateGui(GuiSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->set(SettingKeys::GUI_THEME, $validated['theme'], SettingKeys::GROUP_GUI);
        $this->settings->set(SettingKeys::GUI_DENSITY, $validated['density'], SettingKeys::GROUP_GUI);
        $this->settings->set(SettingKeys::GUI_LAYOUT, $validated['layout'], SettingKeys::GROUP_GUI);

        $toBin = static fn (bool $v): string => $v ? '1' : '0';

        $this->settings->set(SettingKeys::GUI_SHOW_MENU, $toBin($request->boolean('show_menu')), SettingKeys::GROUP_GUI);
        $this->settings->set(SettingKeys::GUI_SHOW_APP_TITLE, $toBin($request->boolean('show_app_title')), SettingKeys::GROUP_GUI);
        $this->settings->set(SettingKeys::GUI_SHOW_PROFILE, $toBin($request->boolean('show_profile')), SettingKeys::GROUP_GUI);
        $this->settings->set(SettingKeys::GUI_SHOW_NOTIFICATIONS, $toBin($request->boolean('show_notifications')), SettingKeys::GROUP_GUI);
        $this->settings->set(SettingKeys::GUI_SHOW_APP_VERSION, $toBin($request->boolean('show_app_version')), SettingKeys::GROUP_GUI);

        return back()->with('status', __('settings.saved'));
    }

    public function email(): View
    {
        return view('settings.email', [
            'tab' => 'email',
            'smtpHost' => $this->settings->get(SettingKeys::MAIL_SMTP_HOST, '') ?? '',
            'smtpPort' => $this->settings->get(SettingKeys::MAIL_SMTP_PORT, '587') ?? '587',
            'smtpUsername' => $this->settings->get(SettingKeys::MAIL_SMTP_USERNAME, '') ?? '',
            'smtpEncryption' => $this->settings->get(SettingKeys::MAIL_SMTP_ENCRYPTION, 'tls') ?: 'tls',
            'mailFromAddress' => $this->settings->get(SettingKeys::MAIL_FROM_ADDRESS, '') ?? '',
            'mailFromName' => $this->settings->get(SettingKeys::MAIL_FROM_NAME, '') ?? '',
            'hasSmtpPassword' => filled($this->settings->get(SettingKeys::MAIL_SMTP_PASSWORD)),
        ]);
    }

    public function updateEmail(EmailSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->set(SettingKeys::MAIL_SMTP_HOST, $validated['smtp_host'] ?? '', SettingKeys::GROUP_MAIL);
        $port = $validated['smtp_port'] ?? null;
        $this->settings->set(SettingKeys::MAIL_SMTP_PORT, $port !== null ? (string) $port : '587', SettingKeys::GROUP_MAIL);
        $this->settings->set(SettingKeys::MAIL_SMTP_USERNAME, $validated['smtp_username'] ?? '', SettingKeys::GROUP_MAIL);

        if ($request->filled('smtp_password')) {
            $this->settings->set(
                SettingKeys::MAIL_SMTP_PASSWORD,
                Crypt::encryptString((string) $validated['smtp_password']),
                SettingKeys::GROUP_MAIL
            );
        }

        $enc = $validated['smtp_encryption'] ?? 'tls';
        $this->settings->set(SettingKeys::MAIL_SMTP_ENCRYPTION, $enc === 'none' ? 'none' : $enc, SettingKeys::GROUP_MAIL);
        $this->settings->set(SettingKeys::MAIL_FROM_ADDRESS, $validated['mail_from_address'] ?? '', SettingKeys::GROUP_MAIL);
        $this->settings->set(SettingKeys::MAIL_FROM_NAME, $validated['mail_from_name'] ?? '', SettingKeys::GROUP_MAIL);

        app(MailSettingsConfigurator::class)->apply();

        return back()->with('status', __('settings.saved'));
    }

    public function catalog(): View
    {
        $vendorJson = $this->settings->get(SettingKeys::CATALOG_VENDOR_TYPES);
        $serviceOsJson = $this->settings->get(SettingKeys::CATALOG_SERVICE_OPERATING_SYSTEMS);

        $vendorTypesText = $this->catalogLinesToTextarea($vendorJson, CatalogOptions::defaultVendorTypes());
        $serviceOsText = $this->catalogLinesToTextarea($serviceOsJson, []);

        return view('settings.catalog', [
            'tab' => 'catalog',
            'vendorTypesText' => $vendorTypesText,
            'serviceOperatingSystemsText' => $serviceOsText,
        ]);
    }

    public function updateCatalog(CatalogSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $vendorLines = CatalogOptions::parseLines($validated['vendor_types'] ?? null);
        $osLines = CatalogOptions::parseLines($validated['service_operating_systems'] ?? null);

        $this->settings->set(
            SettingKeys::CATALOG_VENDOR_TYPES,
            json_encode($vendorLines, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            SettingKeys::GROUP_CATALOG
        );
        $this->settings->set(
            SettingKeys::CATALOG_SERVICE_OPERATING_SYSTEMS,
            json_encode($osLines, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            SettingKeys::GROUP_CATALOG
        );

        return back()->with('status', __('settings.saved'));
    }

    /**
     * @param  list<string>  $fallbackWhenDecodedEmpty
     */
    private function catalogLinesToTextarea(?string $json, array $fallbackWhenDecodedEmpty): string
    {
        if ($json === null || $json === '') {
            return implode("\n", $fallbackWhenDecodedEmpty);
        }

        try {
            $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return implode("\n", $fallbackWhenDecodedEmpty);
        }

        if (! is_array($decoded)) {
            return implode("\n", $fallbackWhenDecodedEmpty);
        }

        $lines = [];
        foreach ($decoded as $item) {
            if (is_string($item)) {
                $t = trim($item);
                if ($t !== '') {
                    $lines[] = $t;
                }
            }
        }

        $lines = array_values(array_unique($lines));

        if ($lines === []) {
            return implode("\n", $fallbackWhenDecodedEmpty);
        }

        return implode("\n", $lines);
    }
}
