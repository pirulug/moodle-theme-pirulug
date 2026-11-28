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
 * Spanish language strings for theme_pirulug.
 *
 * @package    theme_pirulug
 * @copyright  2026 Pirulug
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Pirulug';
$string['choosereadme'] = 'Pirulug es un tema moderno para Moodle 5.3 construido con Tailwind CSS v4, fuentes variables locales de Fontsource y modo Claro/Oscuro/Sistema nativo.';
$string['configtitle'] = 'Pirulug';
$string['region-side-pre'] = 'Derecha';

$string['generalsettings'] = 'Ajustes generales';
$string['advancedsettings'] = 'Ajustes avanzados';

$string['brandcolor'] = 'Color de acento de marca';
$string['brandcolor_desc'] = 'Color principal utilizado en botones, enlaces, anillos de enfoque y elementos activos.';

$string['enablecolourmodes'] = 'Habilitar selector de modo claro/oscuro';
$string['enablecolourmodes_desc'] = 'Permite a los usuarios alternar entre modo Claro, Oscuro y Sistema desde la barra de navegación.';

$string['defaultcolourmode'] = 'Modo de color predeterminado';
$string['defaultcolourmode_desc'] = 'Modo de apariencia utilizado para visitantes y usuarios que aún no han elegido una preferencia.';

$string['colourmode:light'] = 'Claro';
$string['colourmode:dark'] = 'Oscuro';
$string['colourmode:auto'] = 'Sistema';
$string['colourmodeselected'] = 'Modo de color: {$a}';
$string['colourmodetoggle'] = 'Cambiar modo de color';

$string['fontpairing'] = 'Tipografía (Fontsource)';
$string['fontpairing_desc'] = 'Elige la combinación de fuentes variables locales de Fontsource utilizada en la interfaz.';
$string['fontpairing_inter_jakarta'] = 'Plus Jakarta Sans (Títulos) + Inter (Texto)';
$string['fontpairing_inter_only'] = 'Inter (Títulos y Texto)';
$string['fontpairing_system'] = 'Fuentes del sistema';

$string['unaddableblocks'] = 'Bloques innecesarios';
$string['unaddableblocks_desc'] = 'Los bloques especificados no son necesarios en este tema y no aparecerán en el menú "Añadir un bloque".';

$string['backgroundimage'] = 'Imagen de fondo';
$string['backgroundimage_desc'] = 'Imagen de fondo opcional que se muestra detrás del diseño principal en pantallas de escritorio.';

$string['loginbackgroundimage'] = 'Imagen lateral de acceso';
$string['loginbackgroundimage_desc'] = 'Imagen opcional que se muestra en el panel visual de la página de inicio de sesión.';

$string['rawscsspre'] = 'SCSS inicial';
$string['rawscsspre_desc'] = 'Código SCSS inicial que se inyectará antes de las variables principales del tema.';

$string['rawscss'] = 'SCSS adicional';
$string['rawscss_desc'] = 'Código SCSS o CSS adicional que se inyectará al final de la hoja de estilos.';

$string['privacy:metadata:preference:colourmode'] = 'El modo de apariencia preferido por el usuario (claro, oscuro o sistema).';
