<?php

use App\Models\Setting;

if (! function_exists('erp_setting')) {
    function erp_setting(string $key, mixed $default = null): mixed
    {
        $settings = view()->shared('erpSettings') ?? [];
        return $settings[$key] ?? $default;
    }
}

if (! function_exists('money_lkr')) {
    function money_lkr(float|int|null $amount): string
    {
        return 'LKR '.number_format((float) $amount, 2);
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return ucfirst($role ?? 'user');
    }
}
