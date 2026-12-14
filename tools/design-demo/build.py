#!/usr/bin/env python3
"""Build an isolated /design-demo/ from an explicit allowlist; never deploy."""
from pathlib import Path
import hashlib
import json
import re
import shutil
import subprocess
import tempfile
import zipfile

ROOT = Path(__file__).resolve().parents[2]
HERE = Path(__file__).resolve().parent
PREFIX = '/design-demo'
OUTPUT = ROOT / 'design-demo'
ARTIFACTS = ROOT / '.local-backups/design-demo'
FRONTEND = ROOT / 'local/templates/ik_preview/frontend'
PHP_FILES = [
    'catalog.php', 'catalog-card.php', 'clearance-commerce.php', 'clearance-data.php',
    'content-data.php', 'content-view.php', 'detail.php', 'header.php', 'morphology.php',
    'product.php', 'search-data.php', 'search-highlight.php', 'search-view.php', 'view.php',
    'content/clearance.php', 'content/delivery.php', 'content/publications.php',
    'content/sale-dropdown.php', 'content/sale-sidebar.php', 'content/sale.php', 'content/shops.php',
]
GUARD = "\nif (!defined('IK_DEMO_AUTHORIZED') || IK_DEMO_AUTHORIZED !== true) { http_response_code(404); exit; }\n"


def replace_once(text, old, new):
    if text.count(old) != 1:
        raise RuntimeError(f'Source changed: expected one occurrence of {old[:85]!r}')
    return text.replace(old, new, 1)


def routes(text):
    # The copied projection and its listing parser use the same prefixed URLs.
    for path in ['/catalog/', '/search/', '/info/', '/shops/', '/otzyvy/', '/wholesale/', '/franchise_application/']:
        text = text.replace(path, PREFIX + path)
    text = text.replace('href="/"', 'href="/design-demo/"')
    return text


def guarded(text):
    if 'namespace Interkom;' in text:
        return replace_once(text, 'namespace Interkom;', 'namespace Interkom;' + GUARD)
    if not text.startswith('<?php'):
        raise RuntimeError('Expected PHP opening tag')
    return text.replace('<?php', '<?php' + GUARD, 1)


def write(path, content):
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(content)


def main():
    if not (FRONTEND / 'node_modules/.bin/vite').exists():
        raise RuntimeError('Install the existing frontend dependencies with npm ci first.')
    # Build outside the site. Only replace our generated directory after successful compilation.
    with tempfile.TemporaryDirectory(prefix='interkom-design-demo-') as tmp:
        stage = Path(tmp)
        package = stage / 'design-demo'
        interkom = package / 'local/templates/interkom'
        preview = package / 'local/templates/ik_preview'
        source_hashes = {}
        for name in PHP_FILES:
            source = ROOT / 'local/templates/interkom' / name
            text = source.read_text()
            source_hashes[str(source.relative_to(ROOT))] = hashlib.sha256(source.read_bytes()).hexdigest()
            if name == 'clearance-commerce.php':
                start = text.index('    if (strtolower(')
                end = text.index('    $ids=', start)
                text = text[:start] + text[end:]
            write(interkom / name, guarded(routes(text)))
        for name in ['products.php', 'shell.php', 'footer.php']:
            text = (ROOT / 'local/templates/ik_preview' / name).read_text()
            if name == 'shell.php':
                text = replace_once(text, "'/local/templates/ik_preview/dist/'", "'/design-demo/local/templates/ik_preview/dist/'")
                text = text.replace("filemtime(__DIR__.'/dist/main.css')", "filemtime(dirname(__DIR__, 3).'/assets/main.css.php')")
                text = text.replace("filemtime(__DIR__.'/dist/shop.js')", "filemtime(dirname(__DIR__, 3).'/assets/shop.js.php')")
                text = re.sub(r'<div class="preview-note">.*?</div>',
                    '<div class="preview-note">Закрытая демонстрация дизайна · Корзина только в этом браузере · Заказы, оплата и изменение пользователей отключены</div>', text, count=1)
                text = replace_once(text, "'sessid'=>bitrix_sessid()", "'sessid'=>'','demo'=>true")
                text = replace_once(text, "'customer'=>(int)$USER->GetID()", "'customer'=>0")
            write(preview / name, guarded(routes(text)))
        write(preview / 'state.php', (HERE / 'runtime/state.php').read_text())
        write(preview / 'frontend/src/icons.json', (FRONTEND / 'src/icons.json').read_text())
        for name in ['index.php', 'config.php', 'access.php', 'urls.php', '.htaccess']:
            shutil.copyfile(HERE / 'runtime' / name, package / name)
        suggest = (ROOT / 'local/templates/interkom/suggest.php').read_text()
        suggest = suggest[suggest.index('    require_once __DIR__'):suggest.index('} catch (')]
        # Includes must resolve within the copied templates, not the public entry point.
        suggest = suggest.replace("__DIR__.'/", "__DIR__.'/local/templates/interkom/")
        suggest = suggest.replace("dirname(__DIR__).'/ik_preview/", "__DIR__.'/local/templates/ik_preview/")
        suggest = suggest.replace('        exit;', '        return;')
        write(package / 'suggest-body.php', '<?php' + GUARD + routes(suggest))

        work = stage / 'frontend'
        shutil.copytree(FRONTEND / 'src', work / 'src')
        for path in (work / 'src').rglob('*'):
            if path.suffix not in ['.ts', '.json']:
                continue
            text = routes(path.read_text())
            if path.name == 'main.ts':
                text = text.replace('Предпросмотр · Локальная база Битрикса', 'Демонстрация дизайна · Без оформления заказов')
                text = text.replace('tree ? "/" :', 'tree ? "/design-demo/" :')
                text = text.replace('==="#home"?"/":', '==="#home"?"/design-demo/":')
                text = text.replace('a.href="/"', 'a.href="/design-demo/"')
                text = text.replace('location.assign("/design-demo/search/?q="', 'location.assign("/design-demo/index.php?route=%2Fsearch%2F&q="')
                # PDF links belong to the old site and are outside this review surface.
                text = text.replace('/upload/pravila.pdf', '/design-demo/unavailable/')
            if path.name == 'predictive.ts':
                text = replace_once(text, '/local/templates/interkom/suggest.php?q=', '/design-demo/index.php?route=%2Fapi%2Fsuggest.php&q=')
            if path.name == 'store.ts':
                begin = text.index('  async function send(')
                end = text.index('  const total =', begin)
                text = text[:begin] + '''  async function send(action: string, rows: string, _body?: FormData) {
    if (action !== 'cart') throw new Error('Orders are disabled');
    const parsed=JSON.parse(rows);
    if (Object.keys(parsed).length>48) throw new Error('Demo cart limit');
    try {sessionStorage.setItem('ik-design-demo-cart-v1', rows);} catch {}
    sale.version++;
    return {version:sale.version,id:0,total:0};
  }
''' + text[end:]
                # Never render an invented successful order, even with crafted browser history.
                text = replace_once(text, 'hash === "#success" && history.state?.receipt', 'hash === "#success" && history.state?.receipt && !sale.demo')
            if path.name == 'checkout.ts':
                text = replace_once(text, '<h1>Оформление заказа</h1>', '<h1>Оформление заказа</h1><p class="demo-checkout-note">Просмотр формы. Заказ не создаётся. Не вводите реальные контакты.</p>')
                text = replace_once(text, 'Заказ и контакты сохранятся в локальном Битриксе. Используйте тестовые данные.', 'Создание заказа отключено. Данные формы не отправляются на сервер.')
                text = replace_once(text, '      e.preventDefault();\n      const pending', '      e.preventDefault();\n      return; // No submission, including programmatic submit events.\n      const pending')
                text = replace_once(text, '      submit.classList.toggle("co-dark", pending);', '      submit.textContent = "Создание заказа отключено";\n      submit.disabled = true;\n      submit.classList.toggle("co-dark", pending);')
            path.write_text(text)
        shutil.copyfile(HERE / 'frontend/auth.ts', work / 'src/auth.ts')
        shutil.copyfile(HERE / 'frontend/account.ts', work / 'src/account.ts')
        shutil.copyfile(HERE / 'frontend/demo-entry.ts', work / 'src/demo-entry.ts')
        shutil.copyfile(HERE / 'frontend/demo-url.ts', work / 'src/demo-url.ts')
        shutil.copyfile(HERE / 'frontend/demo.scss', work / 'src/demo.scss')
        with (work / 'src/main.ts').open('a') as file:
            file.write('\nimport "./demo.scss";\n')
        for name in ['package.json', 'tsconfig.json']:
            shutil.copyfile(FRONTEND / name, work / name)
        (work / 'node_modules').symlink_to(FRONTEND / 'node_modules', target_is_directory=True)
        write(work / 'vite.config.ts', '''import {defineConfig} from 'vite';
export default defineConfig({base:'/design-demo/local/templates/ik_preview/dist/',build:{
  target:'es2022',outDir:''' + json.dumps(str(preview / 'dist')) + ''',emptyOutDir:true,
  rollupOptions:{input:'src/demo-entry.ts',output:{entryFileNames:'shop.js',chunkFileNames:'[name]-[hash].js',assetFileNames:'[name][extname]'}}}});
''')
        subprocess.run(['npm', 'run', 'build'], cwd=work, check=True)
        # Reject accidental writer endpoints and unguarded copied PHP before packaging.
        for path in package.rglob('*.php'):
            if path.name not in ['index.php', 'config.php', 'access.php', 'urls.php'] and 'IK_DEMO_AUTHORIZED' not in path.read_text():
                raise RuntimeError(f'Unguarded PHP: {path}')
        for path in (preview / 'dist').glob('*.js'):
            text = path.read_text()
            if '/preview/auth.php' in text or '/preview/sale.php' in text:
                raise RuntimeError('Writable endpoint reference leaked into demo JS')
        # Serve every compiled asset through the same authenticated entry point.
        dist = preview / 'dist'
        asset_names = [p.name for p in dist.iterdir() if p.is_file()]
        for path in dist.iterdir():
            if path.suffix not in ['.js', '.css']:
                continue
            text = path.read_text()
            for name in sorted(asset_names, key=len, reverse=True):
                target = '/design-demo/index.php?asset=' + name
                text = text.replace('/design-demo/local/templates/ik_preview/dist/' + name, target)
                text = text.replace('./' + name, target)
            text = text.replace('/design-demo/local/templates/ik_preview/dist/', '/design-demo/index.php?asset=')
            path.write_text(text)
        import base64
        for path in dist.iterdir():
            encoded = base64.b64encode(path.read_bytes()).decode()
            write(package / 'assets' / (path.name + '.php'),
                  '<?php' + GUARD + "return base64_decode('" + encoded + "');\n")
        shutil.rmtree(dist)
        shutil.copyfile(HERE / 'INSTALL.md', package / 'INSTALL.md')
        manifest = {str(p.relative_to(package)):hashlib.sha256(p.read_bytes()).hexdigest()
                    for p in sorted(package.rglob('*')) if p.is_file()}
        write(package / 'manifest.json', json.dumps({'files':manifest,'sourcePhp':source_hashes}, ensure_ascii=False, indent=2)+'\n')
        if OUTPUT.exists():
            if not (OUTPUT / '.generated-design-demo').exists():
                raise RuntimeError('Refusing to overwrite an unmanaged design-demo directory')
            shutil.rmtree(OUTPUT)
        shutil.copytree(package, OUTPUT)
        write(OUTPUT / '.generated-design-demo', 'Generated by tools/design-demo/build.py\n')
        ARTIFACTS.mkdir(parents=True, exist_ok=True)
        archive = ARTIFACTS / 'design-demo.zip'
        with zipfile.ZipFile(archive, 'w', compression=zipfile.ZIP_DEFLATED) as bundle:
            for path in sorted(package.rglob('*')):
                if path.is_file(): bundle.write(path, 'design-demo/'+str(path.relative_to(package)))
        checksum = hashlib.sha256(archive.read_bytes()).hexdigest()
        write(ARTIFACTS / 'design-demo.zip.sha256', checksum+'  design-demo.zip\n')
        print(f'Package: {archive}\nSHA256: {checksum}\nFiles: {len(manifest)+1}\nBytes: {archive.stat().st_size}')

if __name__ == '__main__':
    main()
