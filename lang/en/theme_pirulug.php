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
 * English language strings for theme_pirulug.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Pirulug';
$string['choosereadme'] = 'Pirulug is a modern Moodle 5.3 theme built with Tailwind CSS v4, locally bundled Fontsource variable fonts, and native Light/Dark/System colour modes.';
$string['configtitle'] = 'Pirulug';
$string['region-side-pre'] = 'Right';

$string['generalsettings'] = 'General settings';
$string['advancedsettings'] = 'Advanced settings';

$string['brandcolor'] = 'Brand accent colour';
$string['brandcolor_desc'] = 'Primary accent colour used across buttons, links, focus rings, and active highlights.';

$string['enablecolourmodes'] = 'Enable colour mode switcher';
$string['enablecolourmodes_desc'] = 'Allow users to switch between Light, Dark, and System appearance modes from the navigation bar.';

$string['defaultcolourmode'] = 'Default colour mode';
$string['defaultcolourmode_desc'] = 'The appearance mode used for visitors and users who have not explicitly chosen a preference.';

$string['colourmode:light'] = 'Light';
$string['colourmode:dark'] = 'Dark';
$string['colourmode:auto'] = 'System';
$string['colourmodeselected'] = 'Colour mode: {$a}';
$string['colourmodetoggle'] = 'Switch colour mode';

$string['fontpairing'] = 'Typography (Fontsource)';
$string['fontpairing_desc'] = 'Choose the locally bundled Fontsource variable font pairing used across the interface.';
$string['fontpairing_inter_jakarta'] = 'Plus Jakarta Sans (Headings) + Inter (Body)';
$string['fontpairing_inter_only'] = 'Inter (Headings & Body)';
$string['fontpairing_system'] = 'System UI fonts';

$string['unaddableblocks'] = 'Unneeded blocks';
$string['unaddableblocks_desc'] = 'The blocks specified are not needed when using this theme and will not be listed in the "Add a block" menu.';

$string['backgroundimage'] = 'Background image';
$string['backgroundimage_desc'] = 'An optional background image displayed behind the main layout on desktop screens.';

$string['loginbackgroundimage'] = 'Login page hero image';
$string['loginbackgroundimage_desc'] = 'An optional background image displayed on the split-screen login hero panel.';

$string['rawscsspre'] = 'Raw initial SCSS';
$string['rawscsspre_desc'] = 'In this field you can provide initialising SCSS code; it will be injected before everything else.';

$string['rawscss'] = 'Raw SCSS';
$string['rawscss_desc'] = 'Use this field to provide SCSS or CSS code which will be injected at the end of the style sheet.';

$string['privacy:metadata:preference:colourmode'] = 'The user\'s preferred appearance mode (light, dark, or system).';
