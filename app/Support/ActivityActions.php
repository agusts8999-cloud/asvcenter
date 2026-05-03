<?php

namespace App\Support;

/** Action keys stored in {@see ActivityLog}. Descriptions use lang files. */
final class ActivityActions
{
    public const AUTH_LOGIN = 'auth.login';

    public const AUTH_LOGOUT = 'auth.logout';

    public const SETTINGS_SYSTEM_UPDATED = 'settings.system.updated';

    public const SETTINGS_CONFIG_CLEARED = 'settings.config.cleared';

    public const PROFILE_UPDATED = 'profile.updated';
}
