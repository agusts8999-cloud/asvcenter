<?php

namespace App\Services;

use App\Support\SettingKeys;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Applies SMTP / from-address settings from the database so Mail uses them at runtime
 * (e.g. billing notices to customers, commission receipts to sales).
 */
final class MailSettingsConfigurator
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function apply(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        try {
            $host = $this->settings->get(SettingKeys::MAIL_SMTP_HOST);
            if ($host === null || $host === '') {
                return;
            }

            $port = (int) ($this->settings->get(SettingKeys::MAIL_SMTP_PORT, '587') ?: 587);
            $username = $this->settings->get(SettingKeys::MAIL_SMTP_USERNAME, '') ?? '';
            $encryption = strtolower((string) ($this->settings->get(SettingKeys::MAIL_SMTP_ENCRYPTION, 'tls') ?: 'tls'));
            $passwordRaw = $this->settings->get(SettingKeys::MAIL_SMTP_PASSWORD);
            $password = $this->decryptPassword($passwordRaw);

            $fromAddress = $this->settings->get(SettingKeys::MAIL_FROM_ADDRESS);
            $fromName = $this->settings->get(SettingKeys::MAIL_FROM_NAME);

            $smtp = array_merge(config('mail.mailers.smtp', []), [
                'transport' => 'smtp',
                'host' => $host,
                'port' => $port > 0 ? $port : 587,
                'username' => $username !== '' ? $username : null,
                'password' => $password !== '' ? $password : null,
            ]);

            if ($encryption === 'ssl') {
                $smtp['scheme'] = 'smtps';
            } else {
                $smtp['scheme'] = null;
            }

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp' => $smtp,
            ]);

            if ($fromAddress !== null && $fromAddress !== '') {
                config([
                    'mail.from.address' => $fromAddress,
                    'mail.from.name' => $fromName !== null && $fromName !== '' ? $fromName : config('app.name'),
                ]);
            }
        } catch (Throwable) {
            // Keep default mail config if settings are incomplete or decrypt fails
        }
    }

    /**
     * True when database SMTP host and from-address are set so outbound mail can be sent.
     */
    public function isReadyToSend(): bool
    {
        if (! Schema::hasTable('settings')) {
            return false;
        }

        try {
            $host = $this->settings->get(SettingKeys::MAIL_SMTP_HOST);
            $from = $this->settings->get(SettingKeys::MAIL_FROM_ADDRESS);

            return $host !== null && $host !== ''
                && $from !== null && $from !== '';
        } catch (Throwable) {
            return false;
        }
    }

    private function decryptPassword(?string $stored): string
    {
        if ($stored === null || $stored === '') {
            return '';
        }

        try {
            return Crypt::decryptString($stored);
        } catch (Throwable) {
            return $stored;
        }
    }
}
