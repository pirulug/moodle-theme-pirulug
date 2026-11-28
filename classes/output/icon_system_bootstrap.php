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

namespace theme_pirulug\output;

defined('MOODLE_INTERNAL') || die();

/**
 * Bootstrap Icons icon system for theme_pirulug.
 *
 * Maps Moodle core icons to locally bundled Bootstrap Icons (`bi bi-*`)
 * while gracefully falling back to Font Awesome for any unmapped plugin icons.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class icon_system_bootstrap extends \core\output\icon_system_fontawesome {
    /**
     * Preserve Bootstrap Icons classes without prepending the Font Awesome `fa` family.
     *
     * @param string $cssclasses
     * @return string
     */
    protected function add_family(string $cssclasses): string {
        $classes = explode(' ', $cssclasses);
        if (in_array('bi', $classes, true)) {
            return $cssclasses;
        }
        return parent::add_family($cssclasses);
    }

    /**
     * Core icon mapping overriding Moodle UI icons with Bootstrap Icons.
     *
     * @return array<string, string>
     */
    public function get_core_icon_map(): array {
        $map = parent::get_core_icon_map();

        $bootstrapicons = [
            // General & help.
            'core:docs' => 'bi bi-info-circle',
            'core:book' => 'bi bi-book',
            'core:help' => 'bi bi-question-circle text-info',
            'core:req' => 'bi bi-exclamation-circle text-danger',
            'core:a/help' => 'bi bi-question-circle text-info',
            'core:e/question' => 'bi bi-question-lg',
            'core:i/info' => 'bi bi-info-circle',
            'core:i/caution' => 'bi bi-exclamation-triangle text-warning',
            'core:i/warning' => 'bi bi-exclamation-triangle text-warning',
            'core:i/valid' => 'bi bi-check-circle text-success',
            'core:i/invalid' => 'bi bi-x-circle text-danger',
            'core:i/checked' => 'bi bi-check-lg',
            'core:i/checkedcircle' => 'bi bi-check-circle',
            'core:i/uncheckedcircle' => 'bi bi-circle',

            // Navigation, drawers & layout.
            'core:e/sidebar_left' => 'bi bi-layout-sidebar',
            'core:e/sidebar_right' => 'bi bi-layout-sidebar-reverse',
            'core:i/home' => 'bi bi-house',
            'core:i/dashboard' => 'bi bi-speedometer2',
            'core:i/course' => 'bi bi-mortarboard',
            'core:i/courseevent' => 'bi bi-mortarboard',
            'core:i/navigationitem' => 'bi bi-chevron-right',
            'core:i/siteevent' => 'bi bi-globe',
            'core:i/calendar' => 'bi bi-calendar3',
            'core:i/calendareventdescription' => 'bi bi-text-left',
            'core:i/calendareventtime' => 'bi bi-clock',
            'core:i/menu' => 'bi bi-three-dots-vertical',
            'core:i/moremenu' => 'bi bi-three-dots',
            'core:i/dragdrop' => 'bi bi-grip-vertical',

            // Chevrons, arrows & collapse/expand.
            'core:t/collapsed' => 'bi bi-chevron-right',
            'core:t/collapsed_rtl' => 'bi bi-chevron-left',
            'core:t/collapsedchevron' => 'bi bi-chevron-right',
            'core:t/collapsedchevron_rtl' => 'bi bi-chevron-left',
            'core:t/collapsedchevron_up' => 'bi bi-chevron-up',
            'core:t/expanded' => 'bi bi-chevron-down',
            'core:t/expandedchevron' => 'bi bi-chevron-down',
            'core:t/angles-down' => 'bi bi-arrows-expand',
            'core:t/angles-up' => 'bi bi-arrows-collapse',
            'core:t/right' => 'bi bi-arrow-right',
            'core:t/left' => 'bi bi-arrow-left',
            'core:t/up' => 'bi bi-arrow-up',
            'core:t/down' => 'bi bi-arrow-down',
            'core:t/sort' => 'bi bi-arrow-down-up',
            'core:t/sort_asc' => 'bi bi-sort-up',
            'core:t/sort_desc' => 'bi bi-sort-down',
            'core:e/backward' => 'bi bi-arrow-left',
            'core:e/forward' => 'bi bi-arrow-right',

            // User, auth, notifications & messaging.
            'core:i/user' => 'bi bi-person',
            'core:i/users' => 'bi bi-people',
            'core:i/group' => 'bi bi-people',
            'core:i/enrolusers' => 'bi bi-person-plus',
            'core:i/notifications' => 'bi bi-bell',
            'core:t/message' => 'bi bi-chat-dots',
            'core:t/messages' => 'bi bi-chat-dots',
            'core:t/messages-o' => 'bi bi-chat-left-text',
            'core:t/email' => 'bi bi-envelope',
            'core:t/emailno' => 'bi bi-envelope-slash',
            'core:i/email' => 'bi bi-envelope',
            'core:a/logout' => 'bi bi-box-arrow-right',
            'core:i/key' => 'bi bi-key',
            'core:i/lock' => 'bi bi-lock',
            'core:i/unlock' => 'bi bi-unlock',
            'core:t/lock' => 'bi bi-lock',
            'core:t/unlock' => 'bi bi-unlock',
            'core:t/locked' => 'bi bi-lock-fill',
            'core:t/unlocked' => 'bi bi-unlock',

            // Actions, CRUD, settings & search.
            'core:a/search' => 'bi bi-search',
            'core:i/search' => 'bi bi-search',
            'core:a/setting' => 'bi bi-gear',
            'core:i/settings' => 'bi bi-gear',
            'core:i/cog' => 'bi bi-gear',
            'core:i/edit' => 'bi bi-pencil',
            'core:t/edit' => 'bi bi-pencil',
            'core:t/editstring' => 'bi bi-pencil',
            'core:t/editinline' => 'bi bi-pencil',
            'core:b/document-edit' => 'bi bi-pencil',
            'core:i/delete' => 'bi bi-trash3',
            'core:t/delete' => 'bi bi-trash3',
            'core:i/trash' => 'bi bi-trash3',
            'core:b/edit-delete' => 'bi bi-trash3',
            'core:t/add' => 'bi bi-plus-lg',
            'core:i/addblock' => 'bi bi-plus-square',
            'core:a/add_file' => 'bi bi-file-earmark-plus',
            'core:a/create_folder' => 'bi bi-folder-plus',
            'core:a/download_all' => 'bi bi-download',
            'core:t/download' => 'bi bi-download',
            'core:a/refresh' => 'bi bi-arrow-clockwise',
            'core:t/copy' => 'bi bi-copy',
            'core:e/copy' => 'bi bi-copy',
            'core:t/move' => 'bi bi-arrows-move',
            'core:t/more' => 'bi bi-three-dots-vertical',
            'core:e/cancel' => 'bi bi-x-lg',
            'core:e/cancel_solid_circle' => 'bi bi-x-circle-fill',

            // Visibility & password toggle.
            'core:i/hide' => 'bi bi-eye',
            'core:i/show' => 'bi bi-eye-slash',
            'core:t/hide' => 'bi bi-eye',
            'core:t/show' => 'bi bi-eye-slash',
            'core:i/preview' => 'bi bi-eye',
            'core:t/preview' => 'bi bi-eye',

            // Files, folders, grades & reports.
            'core:i/folder' => 'bi bi-folder',
            'core:i/files' => 'bi bi-files',
            'core:i/grades' => 'bi bi-award',
            'core:t/grades' => 'bi bi-award',
            'core:i/report' => 'bi bi-bar-chart-line',
            'core:i/stats' => 'bi bi-graph-up',
            'core:i/backup' => 'bi bi-cloud-arrow-up',
            'core:i/restore' => 'bi bi-cloud-arrow-down',
            'core:i/import' => 'bi bi-box-arrow-in-down',
            'core:i/export' => 'bi bi-box-arrow-up',
            'core:i/filter' => 'bi bi-funnel',
            'core:i/star' => 'bi bi-star-fill',
            'core:i/star-o' => 'bi bi-star',
            'core:i/link' => 'bi bi-link-45deg',
            'core:i/externallink' => 'bi bi-box-arrow-up-right',
            'core:i/share' => 'bi bi-share',
            'core:i/language' => 'bi bi-translate',
            'core:i/location' => 'bi bi-geo-alt',
            'core:i/privatefiles' => 'bi bi-folder2-open',
            'core:a/view_icon_active' => 'bi bi-grid',
            'core:a/view_list_active' => 'bi bi-list-ul',
            'core:a/view_tree_active' => 'bi bi-diagram-3',
        ];

        return array_merge($map, $bootstrapicons);
    }
}
