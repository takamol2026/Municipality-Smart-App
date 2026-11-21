<?php

namespace App\Support;

class AccessCatalog
{
    public static function superAdminSlug(): string
    {
        return (string) config('access.super_admin_slug', 'super-admin');
    }

    /**
     * @return array<string, array{label: string, actions: list<string>}>
     */
    public static function modules(): array
    {
        return config('access.modules', []);
    }

    /**
     * @return array{module: string, action: string|null}|null
     */
    public static function resolve(?string $routeName): ?array
    {
        if ($routeName === null || $routeName === '') {
            return null;
        }

        $modules = self::modules();
        uksort($modules, fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        foreach ($modules as $key => $module) {
            $prefix = $key.'.';

            if (! str_starts_with($routeName, $prefix)) {
                continue;
            }

            $suffix = substr($routeName, strlen($prefix));
            $actions = config('access.route_actions', []);
            $action = is_array($actions) ? ($actions[$suffix] ?? null) : null;
            $allowed = $module['actions'] ?? [];

            if (! is_string($action) || ! in_array($action, $allowed, true)) {
                return ['module' => $key, 'action' => null];
            }

            return ['module' => $key, 'action' => $action];
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $input
     * @return list<string>
     */
    public static function slugsFromInput(array $input): array
    {
        $slugs = [];

        foreach (self::modules() as $key => $module) {
            $actions = $input[$key] ?? [];

            if (! is_array($actions)) {
                continue;
            }

            foreach ($actions as $action) {
                if (is_string($action) && in_array($action, $module['actions'], true)) {
                    $slugs[] = $key.'.'.$action;
                }
            }
        }

        return array_values(array_unique($slugs));
    }

    public static function roleLabel(string $slug): string
    {
        if ($slug === self::superAdminSlug()) {
            return (string) __('access.super_admin');
        }

        [$module, $action] = array_pad(explode('.', $slug, 2), 2, '');
        $label = config('access.modules.'.$module.'.label');

        return (string) __('access.role_name', [
            'page' => is_string($label) ? __($label) : $module,
            'action' => __('access.actions.'.$action),
        ]);
    }
}
