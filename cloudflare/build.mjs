import {mkdir, copyFile, writeFile} from 'node:fs/promises';
await mkdir('dist', {recursive:true});
await copyFile('worker.mjs', 'dist/_worker.js');
await writeFile('dist/index.html', '<!doctype html><title>CryptArc</title><p>CryptArc lab is starting.</p>');
