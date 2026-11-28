<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_pirulug;

/**
 * Colour mode manager for theme_pirulug (Light, Dark, System).
 *
 * Synchronizes Moodle user preferences, browser cookies (for logged-out/login pages),
 * Bootstrap 5.3 `data-bs-theme`, and Tailwind CSS `.dark` / `[data-bs-theme="dark"]`.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class colour_mode {
    /** @var string Light mode. */
    public const LIGHT = 'light';

    /** @var string Dark mode. */
    public const DARK = 'dark';

    /** @var string Follow OS / browser preference. */
    public const AUTO = 'auto';

    /** @var string User preference and cookie key. */
    public const PREFERENCE = 'theme_pirulug_colourmode';

    /** @var array<string, string> Font Awesome icons for each mode. */
    private const ICONS = [
        self::LIGHT => 'fa-sun',
        self::DARK => 'fa-moon',
        self::AUTO => 'fa-circle-half-stroke',
    ];

    /**
     * Supported colour modes.
     *
     * @return string[]
     */
    public static function get_modes(): array {
        return [self::LIGHT, self::DARK, self::AUTO];
    }

    /**
     * Validate a colour mode string.
     *
     * @param string|null $mode
     * @return bool
     */
    public static function is_valid_mode(?string $mode): bool {
        return $mode !== null && in_array($mode, self::get_modes(), true);
    }

    /**
     * Whether colour mode switching is enabled for Pirulug (enabled by default).
     *
     * @return bool
     */
    public static function is_enabled(): bool {
        if (during_initial_install()) {
            return false;
        }
        $setting = get_config('theme_pirulug', 'enablecolourmodes');
        if ($setting === false) {
            return true;
        }
        return (bool) $setting;
    }

    /**
     * Whether the active page theme is Pirulug.
     *
     * @return bool
     */
    public static function is_pirulug_theme(): bool {
        global $PAGE;

        if (empty($PAGE)) {
            return false;
        }

        $theme = $PAGE->theme;
        return $theme && ($theme->name === 'pirulug' || in_array('pirulug', $theme->parents, true));
    }

    /**
     * Site default colour mode.
     *
     * @return string
     */
    public static function get_site_default(): string {
        if (during_initial_install()) {
            return self::LIGHT;
        }
        $default = get_config('theme_pirulug', 'defaultcolourmode');
        return self::is_valid_mode($default) ? $default : self::AUTO;
    }

    /**
     * Read colour mode from browser cookie.
     *
     * @return string|null
     */
    protected static function get_browser_mode(): ?string {
        $mode = $_COOKIE[self::PREFERENCE] ?? null;
        if (!is_string($mode) || !self::is_valid_mode($mode)) {
            return null;
        }
        return $mode;
    }

    /**
     * Cookie attributes aligned with Moodle session cookie settings.
     *
     * @return string
     */
    public static function get_cookie_attributes(): string {
        global $CFG;

        $attributes = [
            'Max-Age=' . YEARSECS,
            'Path=' . ($CFG->sessioncookiepath ?? '/'),
            'SameSite=Lax',
        ];

        if (!empty($CFG->sessioncookiedomain)) {
            $attributes[] = 'Domain=' . $CFG->sessioncookiedomain;
        }

        if (is_moodle_cookie_secure()) {
            $attributes[] = 'Secure';
        }

        return '; ' . implode('; ', $attributes);
    }

    /**
     * Whether the current user can persist a user preference in the database.
     *
     * @return bool
     */
    public static function can_persist_preference(): bool {
        return isloggedin() && !isguestuser();
    }

    /**
     * Resolve the current mode for this request.
     *
     * @return string
     */
    public static function get_current_mode(): string {
        if (!self::is_enabled()) {
            return self::get_site_default();
        }

        if (self::can_persist_preference()) {
            $preference = get_user_preferences(self::PREFERENCE);
            if (self::is_valid_mode($preference)) {
                return $preference;
            }
        }

        $browsermode = self::get_browser_mode();
        if ($browsermode !== null) {
            return $browsermode;
        }

        return self::get_site_default();
    }

    /**
     * Render the colour mode switcher menu.
     *
     * @param \renderer_base $output
     * @return string
     */
    public static function render_menu(\renderer_base $output): string {
        if (!self::is_enabled()) {
            return '';
        }

        $current = self::get_current_mode();
        $modes = [];
        foreach (self::get_modes() as $mode) {
            $label = get_string('colourmode:' . $mode, 'theme_pirulug');
            $modes[] = [
                'mode' => $mode,
                'label' => $label,
                'icon' => self::ICONS[$mode],
                'togglelabel' => get_string('colourmodeselected', 'theme_pirulug', $label),
                'isactive' => $mode === $current,
            ];
        }

        return $output->render_from_template('theme_pirulug/colour_mode_menu', [
            'cookieattributes' => self::get_cookie_attributes(),
            'canpersist' => self::can_persist_preference() ? '1' : '0',
            'currenticon' => self::ICONS[$current],
            'currenttogglelabel' => get_string(
                'colourmodeselected',
                'theme_pirulug',
                get_string('colourmode:' . $current, 'theme_pirulug')
            ),
            'modes' => $modes,
        ]);
    }
}
