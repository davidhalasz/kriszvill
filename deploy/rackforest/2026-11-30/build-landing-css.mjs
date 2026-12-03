import fs from 'node:fs';
import path from 'node:path';
import { createRequire } from 'node:module';

const require = createRequire(path.resolve('package.json'));
const postcss = require('postcss');
const selectorParser = require('postcss-selector-parser');
const [templatesDirectory, compiledCss, additionsCss, outputBlade] = process.argv.slice(2);

if (!outputBlade) {
    throw new Error('Usage: node build-landing-css.mjs <views> <public/build/assets/file.css> <landing-additions.css> <output.blade.php>');
}

const visited = new Set();
const templates = [];

function readTemplate(name) {
    if (visited.has(name) || name === 'partials.build-assets' || name === 'partials.landing-styles') return;
    visited.add(name);
    const filename = path.join(templatesDirectory, ...name.split('.')) + '.blade.php';
    const template = fs.readFileSync(filename, 'utf8');
    templates.push(template);
    for (const match of template.matchAll(/@include\(\s*['"]([\w.-]+)['"]/g)) readTemplate(match[1]);
    for (const match of template.matchAll(/<livewire:([\w.-]+)\b/g)) readTemplate('livewire.' + match[1]);
    for (const match of template.matchAll(/<x-([\w.-]+)\b/g)) {
        const name = 'components.' + match[1];
        const component = path.join(templatesDirectory, ...name.split('.')) + '.blade.php';
        if (fs.existsSync(component)) readTemplate(name);
    }
}

readTemplate('layouts.guest');
readTemplate('welcome');

// Literal classes in Blade conditionals and Alpine transition/JavaScript strings count too.
const markup = templates.join('\n');
const css = fs.readFileSync(compiledCss, 'utf8').replace(/url\(([\w.-]+\.woff2)\)/g, 'url(/build/assets/$1)');
const sheet = postcss.parse(css);

sheet.walkAtRules('layer', layer => {
    if (layer.params !== 'utilities') return;
    layer.walkRules(rule => {
        const selectors = selectorParser().astSync(rule.selector);
        const canMatch = selectors.nodes.some(selector => {
            const classes = [];
            selector.walkClasses(node => classes.push(node.value));
            return classes.length === 0 || classes.some(name => markup.includes(name));
        });
        if (!canMatch) rule.remove();
    });
});

const additions = fs.readFileSync(additionsCss, 'utf8').trim();
fs.writeFileSync(outputBlade, '<style>\n@verbatim\n' + sheet.toString().trim() + '\n' + additions + '\n@endverbatim\n</style>\n');
