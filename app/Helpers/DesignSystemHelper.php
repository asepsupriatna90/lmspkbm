<?php
/**
 * DESIGN SYSTEM HELPERS
 *
 * Utility functions for accessing design system tokens in views and code.
 * Usage: ds('colors.primary.600') or getButtonClasses('primary', 'md')
 */

if (!function_exists('ds')) {
    /**
     * Get a design system token
     *
     * @param string $key Dot-notation key (e.g., 'colors.primary.600')
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    function ds(string $key, $default = null)
    {
        return config("design-system.{$key}", $default);
    }
}

if (!function_exists('getButtonClasses')) {
    /**
     * Generate button CSS classes based on variant and size
     *
     * @param string $variant primary|secondary|danger|success|ghost|outline
     * @param string $size xs|sm|md|lg|xl
     * @param bool $loading Show loading state
     * @param bool $disabled Disable button
     * @return string CSS classes
     */
    function getButtonClasses(string $variant = 'primary', string $size = 'md', bool $loading = false, bool $disabled = false): string
    {
        $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';

        $variantConfig = ds("buttons.{$variant}", ds('buttons.primary'));
        $sizeClasses = ds("button-sizes.{$size}", ds('button-sizes.md'));

        $variantClasses = implode(' ', array_filter([
            $variantConfig['bg'] ?? '',
            $variantConfig['hover'] ?? '',
            $variantConfig['text'] ?? '',
            $variantConfig['ring'] ?? '',
            $disabled || $loading ? $variantConfig['disabled'] ?? '' : '',
            isset($variantConfig['border']) ? $variantConfig['border'] : '',
        ]));

        $disabledClasses = ($disabled || $loading) ? 'opacity-50 cursor-not-allowed' : '';

        return "{$baseClasses} {$sizeClasses} {$variantClasses} {$disabledClasses}";
    }
}

if (!function_exists('getColorClass')) {
    /**
     * Get color class for a specific color scale
     *
     * @param string $colorName Color name (e.g., 'primary', 'danger')
     * @param int|string $shade Shade (50-900)
     * @return string Tailwind class
     */
    function getColorClass(string $colorName, $shade = '500'): string
    {
        $shadeMap = [
            50 => '50', 100 => '100', 200 => '200', 300 => '300', 400 => '400',
            500 => '500', 600 => '600', 700 => '700', 800 => '800', 900 => '900',
        ];

        $shadeClass = $shadeMap[$shade] ?? '500';
        return "text-{$colorName}-{$shadeClass}";
    }
}

if (!function_exists('getBgColorClass')) {
    /**
     * Get background color class
     *
     * @param string $colorName Color name
     * @param int|string $shade Shade
     * @return string Tailwind class
     */
    function getBgColorClass(string $colorName, $shade = '500'): string
    {
        $shadeMap = [
            50 => '50', 100 => '100', 200 => '200', 300 => '300', 400 => '400',
            500 => '500', 600 => '600', 700 => '700', 800 => '800', 900 => '900',
        ];

        $shadeClass = $shadeMap[$shade] ?? '500';
        return "bg-{$colorName}-{$shadeClass}";
    }
}

if (!function_exists('getSpacingClass')) {
    /**
     * Get spacing class
     *
     * @param string $size xs|sm|md|lg|xl|2xl|3xl
     * @return string Tailwind class (px-2, px-4, etc.)
     */
    function getSpacingClass(string $size = 'md'): string
    {
        $map = ['xs' => 2, 'sm' => 4, 'md' => 6, 'lg' => 8, 'xl' => 10, '2xl' => 12, '3xl' => 16];
        $pxValue = $map[$size] ?? $map['md'];
        return "p-{$pxValue}";
    }
}

if (!function_exists('getRoundedClass')) {
    /**
     * Get border radius class
     *
     * @param string $size none|sm|md|lg|full
     * @return string Tailwind class
     */
    function getRoundedClass(string $size = 'md'): string
    {
        $map = ['none' => 'rounded-none', 'sm' => 'rounded-md', 'md' => 'rounded-lg', 'lg' => 'rounded-xl', 'full' => 'rounded-full'];
        return $map[$size] ?? $map['md'];
    }
}

if (!function_exists('getZIndex')) {
    /**
     * Get z-index layer value
     *
     * @param string $layer hide|base|content|dropdown|sticky|fixed|modal-backdrop|modal|popover|tooltip|notification
     * @return string z-index value
     */
    function getZIndex(string $layer = 'content'): string
    {
        return ds("zindex.{$layer}", '10');
    }
}

if (!function_exists('getAnimationDuration')) {
    /**
     * Get animation duration
     *
     * @param string $speed fast|base|slow|slower
     * @return string Duration in milliseconds
     */
    function getAnimationDuration(string $speed = 'base'): string
    {
        return ds("animations.{$speed}", '200ms');
    }
}

if (!function_exists('canAccessFeature')) {
    /**
     * Check if current user can access a licensed feature (wrapper for FeatureGate)
     *
     * @param string $feature Feature key
     * @return bool
     */
    function canAccessFeature(string $feature): bool
    {
        // If FeatureGate facade exists, use it
        if (class_exists('App\\Facades\\FeatureGate')) {
            return \App\Facades\FeatureGate::check($feature);
        }

        // Fallback: check role or subscription
        return auth()->check() && !auth()->user()->isFreePlan();
    }
}

if (!function_exists('getFeatureGateClasses')) {
    /**
     * Get CSS classes for feature-gated UI (blur effect + upgrade modal trigger)
     *
     * @param bool $isLocked Whether the feature is locked
     * @return string CSS classes
     */
    function getFeatureGateClasses(bool $isLocked = false): string
    {
        if (!$isLocked) {
            return '';
        }

        return 'relative backdrop-blur-sm opacity-75 pointer-events-none';
    }
}
