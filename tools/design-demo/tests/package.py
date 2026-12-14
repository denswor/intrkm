#!/usr/bin/env python3
"""Validate deliverable contents and absence of writable/identity interfaces."""
from pathlib import Path
import base64
import re
import hashlib
import json
import zipfile

root=Path(__file__).resolve().parents[3]
archive=root/'.local-backups/design-demo/design-demo.zip'
with zipfile.ZipFile(archive) as bundle:
    assert bundle.testzip() is None
    names=bundle.namelist()
    assert all(n.startswith('design-demo/') and '..' not in n.split('/') for n in names)
    assert not any('/preview/' in n or '/node_modules/' in n or '/upload/' in n or n.endswith('.map') for n in names)
    assert 'design-demo/.htaccess' in names
    assert 'design-demo/urls.php' in names
    assert 'design-demo/assets/shop.js.php' in names
    assert not any('/dist/' in n for n in names)
    manifest=json.loads(bundle.read('design-demo/manifest.json'))['files']
    assert set(names)=={'design-demo/'+n for n in manifest}|{'design-demo/manifest.json'}
    for name,digest in manifest.items():
        data=bundle.read('design-demo/'+name)
        assert hashlib.sha256(data).hexdigest()==digest, name
        assert (root/'design-demo'/name).read_bytes()==data, name
        if name.startswith('assets/') and name.endswith(('.js.php','.css.php')):
            match=re.search(rb"return base64_decode\('([A-Za-z0-9+/=]+)'\);",data)
            assert match,name
            decoded=base64.b64decode(match[1]).decode()
            assert '/preview/auth.php' not in decoded and '/preview/sale.php' not in decoded,name
            assert '/design-demo/local/templates/ik_preview/dist/' not in decoded,name
            assert 'fetch("/design-demo/api/' not in decoded,name
            assert 'location.assign("/design-demo/search/' not in decoded,name
        if name.endswith('.js'):
            text=data.decode()
            assert '/preview/auth.php' not in text and '/preview/sale.php' not in text, name
            assert 'fetch("/bitrix/' not in text, name
        if name.endswith('.php'):
            text=data.decode()
            assert 'CUser::' not in text and 'Sale\\Order' not in text and 'Sale\\Basket' not in text, name
            if name not in ['index.php','access.php','config.php','urls.php']:
                assert 'IK_DEMO_AUTHORIZED' in text,name
    shell=bundle.read('design-demo/local/templates/ik_preview/shell.php').decode()
    assert "filemtime(__DIR__.'/dist/" not in shell
    assert "'customer'=>0" in shell and "'sessid'=>''" in shell
    state=bundle.read('design-demo/local/templates/ik_preview/state.php').decode()
    assert '$USER' not in state and '$_SESSION' not in state
print(f'Package: {len(names)} files, hashes verified, no writers or customer identity interfaces')
