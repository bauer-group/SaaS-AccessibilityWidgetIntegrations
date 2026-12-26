<?php

/**
 * Source of the ConfigBuilder class that scripts/generate-config.mjs writes into
 * every PHP plugin. The plugins ship as separate ZIPs and cannot share a package,
 * so each one gets its own copy under its own namespace. Edit this file, never a
 * copy, then run `pnpm generate-config`.
 */

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget;

/**
 * Turns stored plugin settings into window.AccessibilityWidgetConfig.
 *
 * Free of platform APIs: the plugin passes its generated schema and a callback
 * that reads one stored setting.
 */
final class ConfigBuilder
{
    /**
     * @param array<string, mixed> $schema The plugin's generated config schema.
     * @param callable(array<string, mixed>): mixed $read Returns the stored value of a field, or null when it was never saved.
     *
     * @return array{config: array<string, mixed>, loader: string}
     */
    public static function build(array $schema, callable $read): array
    {
        $config = [];
        $initial = [];
        $disabled = [];
        $assets = ['base' => '', 'core' => '', 'coreIntegrity' => ''];

        foreach ($schema['fields'] as $field) {
            $raw = $read($field) ?? $field['default'] ?? '';

            if (isset($field['asset'])) {
                $assets[$field['asset']] = trim((string) $raw);
            } elseif ($field['type'] === 'feature_state') {
                if ($raw === 'on' || $raw === 'off') {
                    $initial[$field['feature']] = $raw === 'on';
                } elseif ($raw === 'disabled') {
                    $disabled[] = $field['feature'];
                }
            } elseif ($field['type'] === 'features-list') {
                foreach (array_filter(array_map('trim', explode(',', (string) $raw))) as $feature) {
                    if ($field['mode'] === 'enable') {
                        $initial[$feature] = true;
                    } else {
                        $disabled[] = $feature;
                    }
                }
            } else {
                $value = self::coerce($field, $raw);
                if ($value === null) {
                    continue;
                }
                if (str_starts_with($field['runtimeKey'] ?? '', 'offset.')) {
                    $config['offset'][substr($field['runtimeKey'], 7)] = $value;
                } else {
                    $config[$field['key']] = $value;
                }
            }
        }

        if ($initial) {
            $config['initialFeatures'] = $initial;
        }
        if ($disabled) {
            $config['disabledFeatures'] = $disabled;
        }

        $files = $schema['assetFiles'];
        $base = rtrim($assets['base'] !== '' ? $assets['base'] : $schema['cdnBase'], '/');
        if ($assets['core'] !== '' || $base !== $schema['cdnBase']) {
            $config['corePath'] = $assets['core'] !== '' ? $assets['core'] : $base . '/' . $files['core'];
            if ($assets['coreIntegrity'] !== '') {
                $config['coreIntegrity'] = $assets['coreIntegrity'];
            }
        }
        // Without corePath the loader takes the matching core from the CDN and checks
        // it itself. A stored hash would override that check and block the core.

        return ['config' => $config, 'loader' => $base . '/' . $files['loader']];
    }

    /**
     * JSON for an inline script: JSON_HEX_* escapes <, >, &, ' and ", so no stored
     * value can end the script element.
     *
     * @param array<string, mixed> $config
     */
    public static function toJson(array $config): string
    {
        return json_encode(
            $config,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        ) ?: '{}';
    }

    /**
     * True for an http, https or mailto URL and for a path, query or fragment on
     * the same site: the rule the widget applies to links. It drops anything else
     * (tel:, javascript:, //host), so accepting such a value here would store a
     * link that never shows up.
     */
    public static function isSafeUrl(string $url): bool
    {
        // Browsers ignore these characters when they parse a URL, so they must not hide a scheme.
        $url = preg_replace('/^[\p{Z}\p{Cc}\x{FEFF}]+|[\p{Z}\p{Cc}\x{FEFF}]+$|[\t\n\r]/u', '', $url) ?? '';

        if ($url === '' || preg_match('~^[/\\\\]{2}~', $url)) {
            return false;
        }
        if (!preg_match('~^([a-z][a-z0-9+.-]*):(.*)$~is', $url, $match)) {
            return true;
        }

        return match (strtolower($match[1])) {
            'http', 'https' => (bool) preg_match('~^[/\\\\]*[^\s/\\\\?#]+(?:[/\\\\?#]|$)~', $match[2]),
            'mailto' => true,
            default => false,
        };
    }

    /**
     * The runtime value of one field, or null to leave the widget's own default.
     *
     * @param array<string, mixed> $field
     */
    private static function coerce(array $field, mixed $raw): mixed
    {
        if ($field['type'] === 'bool') {
            return (bool) $raw;
        }
        if ($field['type'] === 'int') {
            return max((int) $raw, (int) ($field['min'] ?? PHP_INT_MIN));
        }

        $value = trim((string) $raw);
        if (($field['special'] ?? '') === 'keyboardShortcut') {
            return $value === '' ? false : $value;
        }
        if ($value === '' || (($field['validate'] ?? '') === 'url-safe' && !self::isSafeUrl($value))) {
            return null;
        }

        return $value;
    }
}
