#!/usr/bin/env python3
"""Anonymous HTTP boundary checks; no credentials and no state-changing payloads."""
import ssl
import urllib.error
import urllib.request

BASE='https://interkom.ddev.site'
CONTEXT=ssl._create_unverified_context()  # Local DDEV certificate only.

def check(path, expected, method='GET'):
    request=urllib.request.Request(BASE+path, method=method)
    try:
        response=urllib.request.urlopen(request,context=CONTEXT)
    except urllib.error.HTTPError as error:
        response=error
    assert response.status==expected, (method,path,response.status)
    if path.startswith('/design-demo/'):
        assert 'no-store' in response.headers.get('Cache-Control',''), path
        assert 'noindex' in response.headers.get('X-Robots-Tag',''), path
    print(method, path, response.status)

for path in ['/design-demo/','/design-demo/index.php','/design-demo/catalog/',
             '/design-demo/api/products.php?ids=331548','/design-demo/api/suggest.php?q=KIXX',
             '/design-demo/local/templates/ik_preview/dist/shop.js',
             '/design-demo/local/templates/interkom/catalog.php','/design-demo/config.php',
             '/design-demo/manifest.json','/design-demo/INSTALL.md']:
    check(path,404)
for method in ['POST','PUT','PATCH','DELETE','OPTIONS']:
    for path in ['/design-demo/','/design-demo/api/products.php','/design-demo/preview/sale.php',
                 '/design-demo/preview/auth.php','/design-demo/local/templates/ik_preview/dist/shop.js']:
        check(path,405,method)
for path in ['/','/catalog/','/preview/','/bitrix/admin/']:
    check(path,200)
