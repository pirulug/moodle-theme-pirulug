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

namespace theme_pirulug\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\writer;
use theme_pirulug\colour_mode;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy Subsystem implementation for theme_pirulug.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\user_preference_provider {

    /**
     * Describe user preferences stored by theme_pirulug.
     *
     * @param collection $items
     * @return collection
     */
    public static function get_metadata(collection $items): collection {
        $items->add_user_preference(
            colour_mode::PREFERENCE,
            'privacy:metadata:preference:colourmode'
        );
        return $items;
    }

    /**
     * Export user preferences stored by theme_pirulug.
     *
     * @param int $userid
     */
    public static function export_user_preferences(int $userid): void {
        $mode = get_user_preferences(colour_mode::PREFERENCE, null, $userid);
        if ($mode !== null) {
            writer::export_user_preference(
                'theme_pirulug',
                colour_mode::PREFERENCE,
                $mode,
                get_string('privacy:metadata:preference:colourmode', 'theme_pirulug')
            );
        }
    }
}
