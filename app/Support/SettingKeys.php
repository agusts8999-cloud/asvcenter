<?php

namespace App\Support;

final class SettingKeys
{
    public const CURRENCY_DEFAULT = 'currency.default_code';

    public const CURRENCY_FORMAT = 'currency.display_format';

    public const CURRENCY_THOUSAND_SEP = 'currency.thousand_separator';

    public const CURRENCY_DECIMAL_SEP = 'currency.decimal_separator';

    public const CURRENCY_SYMBOL_POSITION = 'currency.symbol_position';

    public const CURRENCY_SYMBOL_IDR = 'currency.symbol_idr';

    public const CURRENCY_SYMBOL_USD = 'currency.symbol_usd';

    public const LOCALE_DEFAULT = 'locale.default';

    public const GUI_THEME = 'gui.theme';

    public const GUI_DENSITY = 'gui.density';

    /** topnav | sidebar (sidebar + header + konten + footer) */
    public const GUI_LAYOUT = 'gui.layout';

    public const GUI_SHOW_MENU = 'gui.show_menu';

    public const GUI_SHOW_APP_TITLE = 'gui.show_app_title';

    public const GUI_SHOW_PROFILE = 'gui.show_profile';

    public const GUI_SHOW_NOTIFICATIONS = 'gui.show_notifications';

    public const GUI_SHOW_APP_VERSION = 'gui.show_app_version';

    public const WHATSAPP_API_URL = 'messaging.whatsapp.api_url';

    public const WHATSAPP_TOKEN = 'messaging.whatsapp.token';

    public const WHATSAPP_TO = 'messaging.whatsapp.to_number';

    public const TELEGRAM_BOT_TOKEN = 'messaging.telegram.bot_token';

    public const TELEGRAM_CHAT_ID = 'messaging.telegram.chat_id';

    public const GROUP_SYSTEM = 'system';

    public const GROUP_CURRENCY = 'currency';

    public const GROUP_LOCALE = 'locale';

    public const GROUP_MESSAGING = 'messaging';

    public const GROUP_GUI = 'gui';

    public const GROUP_INSTANCE = 'instance';

    public const GROUP_MAIL = 'mail';

    public const GROUP_CATALOG = 'catalog';

    /** Public disk path to resized app logo, or null */
    public const SYSTEM_LOGO_PATH = 'system.logo_path';

    public const SYSTEM_CONTACT_PHONE = 'system.contact_phone';

    public const SYSTEM_CONTACT_EMAIL = 'system.contact_email';

    /** Multiline HTML-safe text; shown in system settings & optional footer */
    public const SYSTEM_CREDITS = 'system.credits';

    /** JSON array of strings — vendor form multi-select options */
    public const CATALOG_VENDOR_TYPES = 'catalog.vendor_types';

    /** JSON array of strings — service operating system dropdown options */
    public const CATALOG_SERVICE_OPERATING_SYSTEMS = 'catalog.service_operating_systems';

    /** Deployment / product label (shown in emails & reports) */
    public const INSTANCE_JENIS = 'instance.jenis';

    /** Host environment label */
    public const INSTANCE_SISTEM_OPERASI = 'instance.sistem_operasi';

    public const MAIL_SMTP_HOST = 'mail.smtp.host';

    public const MAIL_SMTP_PORT = 'mail.smtp.port';

    public const MAIL_SMTP_USERNAME = 'mail.smtp.username';

    /** Application-encrypted value (never plain in UI) */
    public const MAIL_SMTP_PASSWORD = 'mail.smtp.password';

    /** tls | ssl | none */
    public const MAIL_SMTP_ENCRYPTION = 'mail.smtp.encryption';

    public const MAIL_FROM_ADDRESS = 'mail.from.address';

    public const MAIL_FROM_NAME = 'mail.from.name';

    /** @return array<string, string> */
    public static function keyToGroup(): array
    {
        return [
            self::CURRENCY_DEFAULT => self::GROUP_CURRENCY,
            self::CURRENCY_FORMAT => self::GROUP_CURRENCY,
            self::CURRENCY_THOUSAND_SEP => self::GROUP_CURRENCY,
            self::CURRENCY_DECIMAL_SEP => self::GROUP_CURRENCY,
            self::CURRENCY_SYMBOL_POSITION => self::GROUP_CURRENCY,
            self::CURRENCY_SYMBOL_IDR => self::GROUP_CURRENCY,
            self::CURRENCY_SYMBOL_USD => self::GROUP_CURRENCY,
            self::LOCALE_DEFAULT => self::GROUP_LOCALE,
            self::GUI_THEME => self::GROUP_GUI,
            self::GUI_DENSITY => self::GROUP_GUI,
            self::GUI_LAYOUT => self::GROUP_GUI,
            self::GUI_SHOW_MENU => self::GROUP_GUI,
            self::GUI_SHOW_APP_TITLE => self::GROUP_GUI,
            self::GUI_SHOW_PROFILE => self::GROUP_GUI,
            self::GUI_SHOW_NOTIFICATIONS => self::GROUP_GUI,
            self::GUI_SHOW_APP_VERSION => self::GROUP_GUI,
            self::WHATSAPP_API_URL => self::GROUP_MESSAGING,
            self::WHATSAPP_TOKEN => self::GROUP_MESSAGING,
            self::WHATSAPP_TO => self::GROUP_MESSAGING,
            self::TELEGRAM_BOT_TOKEN => self::GROUP_MESSAGING,
            self::TELEGRAM_CHAT_ID => self::GROUP_MESSAGING,
            self::INSTANCE_JENIS => self::GROUP_INSTANCE,
            self::INSTANCE_SISTEM_OPERASI => self::GROUP_INSTANCE,
            self::MAIL_SMTP_HOST => self::GROUP_MAIL,
            self::MAIL_SMTP_PORT => self::GROUP_MAIL,
            self::MAIL_SMTP_USERNAME => self::GROUP_MAIL,
            self::MAIL_SMTP_PASSWORD => self::GROUP_MAIL,
            self::MAIL_SMTP_ENCRYPTION => self::GROUP_MAIL,
            self::MAIL_FROM_ADDRESS => self::GROUP_MAIL,
            self::MAIL_FROM_NAME => self::GROUP_MAIL,
            self::CATALOG_VENDOR_TYPES => self::GROUP_CATALOG,
            self::CATALOG_SERVICE_OPERATING_SYSTEMS => self::GROUP_CATALOG,
            self::SYSTEM_LOGO_PATH => self::GROUP_SYSTEM,
            self::SYSTEM_CONTACT_PHONE => self::GROUP_SYSTEM,
            self::SYSTEM_CONTACT_EMAIL => self::GROUP_SYSTEM,
            self::SYSTEM_CREDITS => self::GROUP_SYSTEM,
        ];
    }
}
