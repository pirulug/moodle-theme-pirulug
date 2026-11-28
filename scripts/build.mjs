/**
 * Build script for theme_pirulug:
 * 1. Copies locally installed Fontsource variable fonts into fonts/<family>/
 * 2. Copies locally installed Bootstrap Icons fonts into fonts/bootstrap-icons/
 * 3. Generates style/fonts.css using Moodle's [[font:theme|...]] URL token syntax
 * 4. Compiles Tailwind CSS v4 (src/tailwind.css -> style/pirulug.css)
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

let combinedFontsCss = '/* Auto-generated from Fontsource & Bootstrap Icons by scripts/build.mjs */\n';

for (const {pkg, folder} of fontPackages) {
    const pkgDir = path.join(rootDir, 'node_modules', ...pkg.split('/'));
    const filesDir = path.join(pkgDir, 'files');
    const cssPath = path.join(pkgDir, 'index.css');

    if (!fs.existsSync(cssPath)) {
        throw new Error(`Missing Fontsource package CSS: ${cssPath}. Run "npm install" first.`);
    }

    const destDir = path.join(fontsRoot, folder);
    fs.mkdirSync(destDir, {recursive: true});

    for (const file of fs.readdirSync(filesDir)) {
        if (file.endsWith('.woff2')) {
            fs.copyFileSync(path.join(filesDir, file), path.join(destDir, file));
        }
    }

    const rawCss = fs.readFileSync(cssPath, 'utf8');
    const rewrittenCss = rawCss.replace(
        /url\(\.\/files\/([^)]+)\)/g,
        `url('[[font:theme|${folder}/$1]]')`
    );

    combinedFontsCss += `\n/* ${pkg} */\n${rewrittenCss}\n`;
}

// Bundle Bootstrap Icons fonts + CSS locally using Moodle's [[font:theme|...]] syntax.
const biDir = path.join(rootDir, 'node_modules', 'bootstrap-icons', 'font');
const biFontsSrc = path.join(biDir, 'fonts');
const biCssPath = path.join(biDir, 'bootstrap-icons.min.css');

if (!fs.existsSync(biCssPath)) {
    throw new Error(`Missing bootstrap-icons CSS: ${biCssPath}. Run "npm install" first.`);
}

const biDestDir = path.join(fontsRoot, 'bootstrap-icons');
fs.mkdirSync(biDestDir, {recursive: true});

for (const file of fs.readdirSync(biFontsSrc)) {
    if (file.endsWith('.woff2') || file.endsWith('.woff')) {
        fs.copyFileSync(path.join(biFontsSrc, file), path.join(biDestDir, file));
    }
}

const rawBiCss = fs.readFileSync(biCssPath, 'utf8');
const rewrittenBiCss = rawBiCss.replace(
    /url\(["']?(?:\.\/)?fonts\/(bootstrap-icons\.woff2?)(?:\?[^"')]+)?["']?\)/g,
    `url('[[font:theme|bootstrap-icons/$1]]')`
);

combinedFontsCss += `\n/* bootstrap-icons */\n${rewrittenBiCss}\n`;

fs.writeFileSync(path.join(styleRoot, 'fonts.css'), combinedFontsCss, 'utf8');
console.log('✓ Generated style/fonts.css (Fontsource + Bootstrap Icons) and copied fonts to fonts/');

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
