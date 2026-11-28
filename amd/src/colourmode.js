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
 * Colour mode switcher for theme_pirulug (Light, Dark, System).
 *
 * Updates both Bootstrap's data-bs-theme and Tailwind's .dark class,
 * persists to Moodle user preferences when logged in, and mirrors to a cookie.
 *
 * @module     theme_pirulug/colourmode
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {setUserPreference} from 'core_user/repository';

const PREFERENCE = 'theme_pirulug_colourmode';

const SELECTORS = {
    MENU: '[data-region="pirulug-colourmode-menu"]',
    OPTION: '[data-action="pirulug-set-colourmode"]',
    CURRENTICON: '[data-region="pirulug-colourmode-current-icon"]',
    CURRENTLABEL: '[data-region="pirulug-colourmode-current-label"]',
};

const MODES = {
    LIGHT: 'light',
    DARK: 'dark',
    AUTO: 'auto',
};

let registered = false;

/**
 * Resolve 'auto' into 'light' or 'dark' based on prefers-color-scheme.
 *
 * @param {string} mode
 * @returns {string}
 */
const resolveMode = (mode) => {
    if (mode !== MODES.AUTO) {
        return mode;
    }
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? MODES.DARK : MODES.LIGHT;
};

/**
 * Mirror chosen mode into a browser cookie so login/logged-out pages stay in sync.
 *
 * @param {string} mode
 */
const rememberCookie = (mode) => {
    const menu = document.querySelector(SELECTORS.MENU);
    if (!menu || !Object.values(MODES).includes(mode)) {
        return;
    }
    document.cookie = `${PREFERENCE}=${mode}${menu.dataset.cookieattributes || '; Path=/; SameSite=Lax'}`;
};

/**
 * Apply the selected colour mode immediately.
 *
 * @param {string} mode
 */
const applyMode = (mode) => {
    if (!Object.values(MODES).includes(mode)) {
        return;
    }

    const root = document.documentElement;
    const resolved = resolveMode(mode);

    root.setAttribute('data-colourmode', mode);
    root.setAttribute('data-bs-theme', resolved);
    root.classList.toggle('dark', resolved === MODES.DARK);

    let shouldPersist = false;

    document.querySelectorAll(SELECTORS.MENU).forEach((menu) => {
        if (menu.dataset.canpersist === '1') {
            shouldPersist = true;
        }
        menu.querySelectorAll(SELECTORS.OPTION).forEach((option) => {
            const isActive = option.dataset.colourmode === mode;
            option.setAttribute('aria-checked', isActive ? 'true' : 'false');
            option.classList.toggle('active', isActive);
            if (!isActive) {
                return;
            }
            const icon = menu.querySelector(SELECTORS.CURRENTICON);
            if (icon) {
                icon.className = `icon fa ${option.dataset.icon} fa-fw m-0`;
            }
            const label = menu.querySelector(SELECTORS.CURRENTLABEL);
            if (label) {
                label.textContent = option.dataset.togglelabel;
            }
        });
    });

    if (shouldPersist) {
        setUserPreference(PREFERENCE, mode).catch(() => {
            // Fallback silently to cookie if user session expired.
        });
    }
    rememberCookie(mode);
};

/**
 * Initialize colour mode menu listeners.
 */
export const init = () => {
    if (registered) {
        return;
    }
    registered = true;

    const current = document.documentElement.dataset.colourmode;
    if (current) {
        rememberCookie(current);
    }

    document.addEventListener('click', (e) => {
        const option = e.target.closest(SELECTORS.OPTION);
        if (!option) {
            return;
        }
        e.preventDefault();
        applyMode(option.dataset.colourmode);
    });
};
