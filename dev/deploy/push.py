"""Deploy to Hostinger through the file-manager session.

  python3 push.py <repo> plan            show what would be uploaded and what is obsolete on the server
  python3 push.py <repo> upload [prefix] upload added/changed files (optionally only paths starting with prefix)
  python3 push.py <repo> verify          compare sizes on the server with the repository

Never touches inc/config.php, inc/secret.php or storage/. Deletes nothing.
"""
import os, sys, json, subprocess, urllib.parse

BASELINE = os.environ.get('BASELINE', 'fe9f037')
base, auth, rest = os.environ['FB_BASE'], os.environ['FB_AUTH'], os.environ['FB_REST']
repo, mode = sys.argv[1], sys.argv[2]
prefix = sys.argv[3] if len(sys.argv) > 3 else ''
NEVER = ('inc/config.php', 'inc/secret.php')
SKIP_PREFIX = ('dev/', 'docs/', 'media-masters/', 'storage/', '.git')
SKIP_FILES = ('inc/config.example.php',)


def git(*a):
    return subprocess.run(['git', '-C', repo, *a], capture_output=True, text=True, check=True).stdout


def deployable(p):
    if p in NEVER or p.startswith('storage/'):
        return False
    return not p.startswith(SKIP_PREFIX) and p not in SKIP_FILES


def changes():
    up, gone = [], []
    for line in git('diff', '--name-status', '--no-renames', BASELINE, 'HEAD').splitlines():
        st, p = line.split('\t', 1)
        if st == 'D':
            if p not in NEVER and not p.startswith('storage/'):
                gone.append(p)
        elif deployable(p):
            up.append(p)
    order = lambda p: (0 if p.startswith('assets/') else 1 if p.startswith('sections/') else 2 if p.startswith('inc/') else 4 if p == '.htaccess' else 3, p)
    return sorted(up, key=order), sorted(gone)


def curl(*a):
    r = subprocess.run(['curl', '-sS', '--retry', '3', '-H', 'X-Auth: ' + auth, '-H', 'X-Auth-Rest: ' + rest, *a], capture_output=True)
    return r.returncode, r.stdout.decode(errors='replace'), r.stderr.decode(errors='replace')


def upload(p):
    local = os.path.join(repo, p)
    size = os.path.getsize(local)
    url = f"{base}/tus/public_html/{urllib.parse.quote(p)}?override=true"
    rc, out, err = curl('-o', '/dev/null', '-w', '%{http_code}', '-X', 'POST', '-H', 'Tus-Resumable: 1.0.0', '-H', f'Upload-Length: {size}', '-H', 'Content-Length: 0', url)
    if out not in ('201', '200', '204'):
        raise SystemExit(f'create failed {p}: {out} {err}')
    rc, out, err = curl('-o', '/dev/null', '-w', '%{http_code}', '-X', 'PATCH', '-H', 'Tus-Resumable: 1.0.0', '-H', 'Upload-Offset: 0',
                        '-H', 'Content-Type: application/offset+octet-stream', '--data-binary', '@' + local, url)
    if out not in ('204', '200'):
        raise SystemExit(f'upload failed {p}: {out} {err}')
    return size


def server_sizes():
    sizes = {}

    def walk(rel):
        rc, out, err = curl(f"{base}/resources/public_html/{urllib.parse.quote(rel)}")
        for it in json.loads(out).get('items', []):
            p = (rel + '/' if rel else '') + it['name']
            if it.get('isSymlink') or p == 'storage':
                continue
            if it['isDir']:
                walk(p)
            else:
                sizes[p] = it['size']
    walk('')
    return sizes


up, gone = changes()
if mode == 'plan':
    total = sum(os.path.getsize(os.path.join(repo, p)) for p in up)
    print('upload', len(up), 'files', round(total / 1e6, 1), 'MB')
    for p in up:
        print('  +', p)
    print('obsolete on server', len(gone))
    for p in gone:
        print('  -', p)
elif mode == 'upload':
    n = b = 0
    for p in up:
        if not p.startswith(prefix):
            continue
        b += upload(p)
        n += 1
        print('ok', p, flush=True)
    print('uploaded', n, 'files', round(b / 1e6, 1), 'MB')
elif mode == 'verify':
    sizes = server_sizes()
    bad = [p for p in up if sizes.get(p) != os.path.getsize(os.path.join(repo, p))]
    print('checked', len(up), 'mismatched or missing:', bad)
    print('obsolete still on server:', [p for p in gone if p in sizes])
    print('protected present:', [p for p in NEVER if p in sizes])
