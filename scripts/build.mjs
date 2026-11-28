/**
 * Build script for theme_pirulug:
 * 1. Copies locally installed Fontsource variable fonts into fonts/<family>/
 * 2. Generates style/fonts.css using Moodle's [[font:theme|...]] URL token syntax
 * 3. Compiles Tailwind CSS v4 (src/tailwind.css -> style/pirulug.css)
 */

import fs from 'node:fs';
import path from 'node:path';
import {execSync} from 'node:child_process';
import {fileURLToPath} from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const rootDir = path.resolve(__dirname, '..');

const fontPackages = [
    {pkg: '@fontsource-variable/inter', folder: 'inter'},
    {pkg: '@fontsource-variable/plus-jakarta-sans', folder: 'plus-jakarta-sans'},
    {pkg: '@fontsource-variable/jetbrains-mono', folder: 'jetbrains-mono'},
];

const fontsRoot = path.join(rootDir, 'fonts');
const styleRoot = path.join(rootDir, 'style');

fs.mkdirSync(fontsRoot, {recursive: true});
fs.mkdirSync(styleRoot, {recursive: true});

let combinedFontsCss = '/* Auto-generated from Fontsource packages by scripts/build.mjs */\n';

for (const {pkg, folder} of fontPackages) {
    const pkgDir = path.join(rootDir, 'node_modules', ...pkg.split('/'));
    const filesDir = path.join(pkgDir, 'files');
    const cssPath = path.join(pkgDir, 'index.css');

    if (!fs.existsSync(cssPath)) {
        throw new Error(`Missing Fontsource package CSS: ${cssPath}. Run "npm install" first.`);
    }

    const destDir = path.join(fontsRoot, folder);
    fs.mkdirSync(destDir, {recursive: true});

    // Copy all woff2 files for this Fontsource variable font.
    for (const file of fs.readdirSync(filesDir)) {
        if (file.endsWith('.woff2')) {
            fs.copyFileSync(path.join(filesDir, file), path.join(destDir, file));
        }
    }

    // Rewrite relative Fontsource URLs to Moodle's [[font:theme|...]] placeholder.
    const rawCss = fs.readFileSync(cssPath, 'utf8');
    const rewrittenCss = rawCss.replace(
        /url\(\.\/files\/([^)]+)\)/g,
        `url('[[font:theme|${folder}/$1]]')`
    );

    combinedFontsCss += `\n/* ${pkg} */\n${rewrittenCss}\n`;
}

fs.writeFileSync(path.join(styleRoot, 'fonts.css'), combinedFontsCss, 'utf8');
console.log('✓ Generated style/fonts.css and copied Fontsource .woff2 files to fonts/');

// Compile Tailwind CSS v4.
const twBin = path.join(
    rootDir,
    'node_modules',
    '.bin',
    process.platform === 'win32' ? 'tailwindcss.cmd' : 'tailwindcss'
);

execSync(`"${twBin}" -i "${path.join(rootDir, 'src', 'tailwind.css')}" -o "${path.join(styleRoot, 'pirulug.css')}" --minify`, {
    cwd: rootDir,
    stdio: 'inherit',
});

console.log('✓ Compiled Tailwind CSS v4 -> style/pirulug.css');
