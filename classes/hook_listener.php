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

use core\hook\output\before_html_attributes;
use core\hook\output\before_standard_head_html_generation;
use core\output\html_writer;

/**
 * Output hook listeners for theme_pirulug.
 *
 * Applies data-bs-theme, data-colourmode, and a zero-FOUC head script
 * so both Bootstrap 5.3 and Tailwind CSS v4 render the correct mode immediately.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_listener {
    /**
     * Set initial colour mode attributes on the <html> element.
     *
     * @param before_html_attributes $hook
     */
    public static function before_html_attributes_listener(before_html_attributes $hook): void {
        if (!colour_mode::is_pirulug_theme()) {
            return;
        }

        $mode = colour_mode::get_current_mode();
        $resolved = $mode === colour_mode::AUTO ? colour_mode::LIGHT : $mode;

        $hook->add_attribute('data-bs-theme', $resolved);
        $hook->add_attribute('data-colourmode', $mode);
    }

    /**
     * Inject synchronous colour-mode resolver script into <head> to prevent FOUC.
     *
     * @param before_standard_head_html_generation $hook
     */
    public static function before_standard_head_html_generation_listener(
        before_standard_head_html_generation $hook
    ): void {
        if (!colour_mode::is_pirulug_theme() || defined('BEHAT_SITE_RUNNING')) {
            return;
        }

        $config = json_encode([
            'auto' => colour_mode::AUTO,
            'dark' => colour_mode::DARK,
            'light' => colour_mode::LIGHT,
        ]);

        $js = <<<EOF
(function() {
    var cfg = {$config};
    var root = document.documentElement;
    var mq = window.matchMedia('(prefers-color-scheme: dark)');
    var resolve = function() {
        var mode = root.getAttribute('data-colourmode') || cfg.auto;
        var resolved = mode === cfg.auto ? (mq.matches ? cfg.dark : cfg.light) : mode;
        root.setAttribute('data-bs-theme', resolved);
        root.classList.toggle('dark', resolved === cfg.dark);
    };
    resolve();
    if (mq.addEventListener) {
        mq.addEventListener('change', resolve);
    }
})();
EOF;

        $hook->add_html(html_writer::script($js));
    }
}
