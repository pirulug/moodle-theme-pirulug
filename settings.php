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
 * Pirulug theme settings.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs('themesettingpirulug', get_string('configtitle', 'theme_pirulug'));

    // General settings tab.
    $page = new admin_settingpage('theme_pirulug_general', get_string('generalsettings', 'theme_pirulug'));

    // Brand accent color.
    $setting = new admin_setting_configcolourpicker(
        'theme_pirulug/brandcolor',
        get_string('brandcolor', 'theme_pirulug'),
        get_string('brandcolor_desc', 'theme_pirulug'),
        '#4f46e5'
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Enable dark/light mode switcher.
    $setting = new admin_setting_configcheckbox(
        'theme_pirulug/enablecolourmodes',
        get_string('enablecolourmodes', 'theme_pirulug'),
        get_string('enablecolourmodes_desc', 'theme_pirulug'),
        1
    );
    $page->add($setting);

    // Default colour mode.
    $modechoices = [
        \theme_pirulug\colour_mode::AUTO => get_string('colourmode:auto', 'theme_pirulug'),
        \theme_pirulug\colour_mode::LIGHT => get_string('colourmode:light', 'theme_pirulug'),
        \theme_pirulug\colour_mode::DARK => get_string('colourmode:dark', 'theme_pirulug'),
    ];
    $setting = new admin_setting_configselect(
        'theme_pirulug/defaultcolourmode',
        get_string('defaultcolourmode', 'theme_pirulug'),
        get_string('defaultcolourmode_desc', 'theme_pirulug'),
        \theme_pirulug\colour_mode::AUTO,
        $modechoices
    );
    $page->add($setting);

    // Font pairing (Fontsource).
    $fontchoices = [
        'inter_jakarta' => get_string('fontpairing_inter_jakarta', 'theme_pirulug'),
        'inter_only' => get_string('fontpairing_inter_only', 'theme_pirulug'),
        'system' => get_string('fontpairing_system', 'theme_pirulug'),
    ];
    $setting = new admin_setting_configselect(
        'theme_pirulug/fontpairing',
        get_string('fontpairing', 'theme_pirulug'),
        get_string('fontpairing_desc', 'theme_pirulug'),
        'inter_jakarta',
        $fontchoices
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Unaddable blocks.
    $setting = new admin_setting_configtext(
        'theme_pirulug/unaddableblocks',
        get_string('unaddableblocks', 'theme_pirulug'),
        get_string('unaddableblocks_desc', 'theme_pirulug'),
        'navigation,settings,course_list',
        PARAM_TEXT
    );
    $page->add($setting);

    // Background image.
    $setting = new admin_setting_configstoredfile(
        'theme_pirulug/backgroundimage',
        get_string('backgroundimage', 'theme_pirulug'),
        get_string('backgroundimage_desc', 'theme_pirulug'),
        'backgroundimage'
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Login background image.
    $setting = new admin_setting_configstoredfile(
        'theme_pirulug/loginbackgroundimage',
        get_string('loginbackgroundimage', 'theme_pirulug'),
        get_string('loginbackgroundimage_desc', 'theme_pirulug'),
        'loginbackgroundimage'
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);

    // Advanced settings tab.
    $page = new admin_settingpage('theme_pirulug_advanced', get_string('advancedsettings', 'theme_pirulug'));

    $setting = new admin_setting_scsscode(
        'theme_pirulug/scsspre',
        get_string('rawscsspre', 'theme_pirulug'),
        get_string('rawscsspre_desc', 'theme_pirulug'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_scsscode(
        'theme_pirulug/scss',
        get_string('rawscss', 'theme_pirulug'),
        get_string('rawscss_desc', 'theme_pirulug'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);
}
