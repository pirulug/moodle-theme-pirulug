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

/**
 * Theme Pirulug library functions.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the main SCSS content for the theme.
 *
 * Loads Boost's default preset so all core Moodle 5.3 components and Bootstrap 5.3
 * colour modes remain 100% compatible, then layers Pirulug's SCSS tokens on top.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_pirulug_get_main_scss_content($theme): string {
    global $CFG;

    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $post = file_get_contents($CFG->dirroot . '/theme/pirulug/scss/post.scss');

    return $scss . "\n" . $post;
}

/**
 * Get SCSS to prepend before compilation.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_pirulug_get_pre_scss($theme): string {
    global $CFG;

    $scss = file_get_contents($CFG->dirroot . '/theme/pirulug/scss/pre.scss') . "\n";

    $brandcolor = !empty($theme->settings->brandcolor) ? $theme->settings->brandcolor : '#4f46e5';
    $scss .= "\$primary: {$brandcolor};\n";

    // Font family selection backed by locally bundled Fontsource variable fonts.
    $fontpairing = !empty($theme->settings->fontpairing) ? $theme->settings->fontpairing : 'inter_jakarta';
    if ($fontpairing === 'inter_only') {
        $scss .= "\$font-family-sans-serif: 'Inter Variable', 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;\n";
        $scss .= "\$headings-font-family: 'Inter Variable', 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;\n";
    } else if ($fontpairing === 'system') {
        $scss .= "\$font-family-sans-serif: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;\n";
        $scss .= "\$headings-font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;\n";
    } else {
        $scss .= "\$font-family-sans-serif: 'Inter Variable', 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;\n";
        $scss .= "\$headings-font-family: 'Plus Jakarta Sans Variable', 'Plus Jakarta Sans', 'Inter Variable', system-ui, sans-serif;\n";
    }
    $scss .= "\$font-family-monospace: 'JetBrains Mono Variable', 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;\n";

    if (defined('BEHAT_SITE_RUNNING')) {
        $scss .= "\$behatsite: true;\n";
    }

    if (!empty($theme->settings->scsspre)) {
        $scss .= "\n" . $theme->settings->scsspre;
    }

    return $scss;
}

/**
 * Inject additional SCSS after the main SCSS.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_pirulug_get_extra_scss($theme): string {
    $content = '';

    $imageurl = $theme->setting_file_url('backgroundimage', 'backgroundimage');
    if (!empty($imageurl)) {
        $content .= '@media (min-width: 768px) { body { ';
        $content .= "background-image: url('{$imageurl}'); background-size: cover; background-attachment: fixed;";
        $content .= ' } }';
    }

    $loginbgurl = $theme->setting_file_url('loginbackgroundimage', 'loginbackgroundimage');
    if (!empty($loginbgurl)) {
        $content .= "body.pagelayout-login .pirulug-login-hero { background-image: url('{$loginbgurl}'); background-size: cover; background-position: center; }\n";
    }

    if (!empty($theme->settings->brandcolor)) {
        $brand = $theme->settings->brandcolor;
        $content .= ":root { --pirulug-accent: {$brand}; }\n";
    }

    return !empty($theme->settings->scss) ? "{$theme->settings->scss}\n{$content}" : $content;
}

/**
 * Serves files associated with the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_pirulug_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []): bool {
    if (
        $context->contextlevel == CONTEXT_SYSTEM
        && in_array($filearea, ['logo', 'backgroundimage', 'loginbackgroundimage'], true)
    ) {
        $theme = theme_config::load('pirulug');
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    }

    send_file_not_found();
    return false;
}

/**
 * Declare user preferences managed by theme_pirulug.
 *
 * @return array[]
 */
function theme_pirulug_user_preferences(): array {
    return [
        \theme_pirulug\colour_mode::PREFERENCE => [
            'type' => PARAM_ALPHA,
            'null' => NULL_NOT_ALLOWED,
            'choices' => \theme_pirulug\colour_mode::get_modes(),
            'default' => \theme_pirulug\colour_mode::AUTO,
            'permissioncallback' => [core_user::class, 'is_current_user'],
        ],
    ];
}
