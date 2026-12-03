import assert from 'node:assert/strict';
import { mkdtemp, mkdir, readFile, rm, writeFile } from 'node:fs/promises';
import os from 'node:os';
import path from 'node:path';
import test from 'node:test';
import { generateBuildLinks } from './generate-build-links.mjs';

async function fixture(t, manifest, files) {
    const root = await mkdtemp(path.join(os.tmpdir(), 'kriszvill-build-links-'));
    t.after(() => rm(root, { recursive: true, force: true }));
    await mkdir(path.join(root, 'public/build/assets'), { recursive: true });
    await writeFile(path.join(root, 'public/build/manifest.json'), JSON.stringify(manifest));
    for (const file of files) await writeFile(path.join(root, 'public/build', file), '');
    return root;
}

const entries = {
    'resources/css/app.css': { file: 'assets/app-hash.css', isEntry: true },
    'resources/js/app.js': { file: 'assets/app-hash.js', isEntry: true },
};

test('generates escaped Blade links, shared CSS and preloads without eager lazy chunks', async (t) => {
    const manifest = {
        ...entries,
        'resources/css/app.css': { ...entries['resources/css/app.css'], assets: ['assets/font-hash.ttf'] },
        'resources/js/app.js': {
            ...entries['resources/js/app.js'],
            imports: ['shared'],
            dynamicImports: ['lazy'],
        },
        shared: { file: 'assets/shared-hash.js', css: ['assets/shared-hash.css'], imports: ['cycle'] },
        cycle: { file: 'assets/cycle-hash.js', imports: ['shared'] },
        lazy: { file: 'assets/lazy-hash.js', css: ['assets/lazy-hash.css'] },
    };
    const root = await fixture(t, manifest, [
        'assets/app-hash.css', 'assets/app-hash.js', 'assets/font-hash.ttf',
        'assets/shared-hash.js', 'assets/shared-hash.css', 'assets/cycle-hash.js',
        'assets/lazy-hash.js', 'assets/lazy-hash.css',
    ]);
    const output = await readFile(await generateBuildLinks(root), 'utf8');

    assert.ok(output.includes('<link rel="stylesheet" href="{{ asset(\'build/assets/app-hash.css\') }}">'));
    assert.ok(output.includes('<script type="module" src="{{ asset(\'build/assets/app-hash.js\') }}"></script>'));
    assert.equal(output.match(/rel="modulepreload"/g).length, 2);
    assert.equal(output.match(/shared-hash.css/g).length, 1);
    assert.ok(!output.includes('lazy-hash'));
    assert.ok(!output.includes('@vite'));
});

test('fails on missing emitted files before writing the partial', async (t) => {
    const root = await fixture(t, entries, ['assets/app-hash.css']);
    await assert.rejects(generateBuildLinks(root), /ENOENT.*app-hash\.js/);
    await assert.rejects(readFile(path.join(root, 'resources/views/partials/build-assets.blade.php')), /ENOENT/);
});

test('fails on missing entrypoints', async (t) => {
    const root = await fixture(t, {}, []);
    await assert.rejects(generateBuildLinks(root), /Missing Vite entrypoint/);
});

test('rejects unsafe asset paths', async (t) => {
    const root = await fixture(t, {
        ...entries,
        'resources/css/app.css': { file: 'assets/../../unsafe.css', isEntry: true },
    }, []);
    await assert.rejects(generateBuildLinks(root), /Unsafe build asset path/);
});
