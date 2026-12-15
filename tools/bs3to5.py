#!/usr/bin/env python3
"""Conversor Bootstrap 3 -> 5 para la PoC. Uso: bs3to5.py <origen> <destino>
Solo toca atributos (data-*, class) y botones de cierre; imprime un resumen de cambios."""
import re, sys
from collections import Counter

GLYPH = {
    'search': 'search', 'list-alt': 'card-list', 'remove': 'x-lg', 'plus': 'plus-lg',
    'calendar': 'calendar3', 'user': 'person', 'usd': 'cash-coin', 'trash': 'trash',
    'plus-sign': 'plus-circle', 'play': 'play-fill', 'minus-sign': 'dash-circle',
    'file': 'file-earmark', 'bullhorn': 'megaphone', 'save': 'floppy', 'refresh': 'arrow-clockwise',
    'question-sign': 'question-circle', 'folder-open': 'folder2-open', 'envelope': 'envelope',
    'credit-card': 'credit-card', 'briefcase': 'briefcase', 'th-list': 'list-ul', 'send': 'send',
    'remove-circle': 'x-circle', 'print': 'printer', 'new-window': 'box-arrow-up-right',
    'menu-right': 'chevron-right', 'log-out': 'box-arrow-right', 'link': 'link-45deg',
    'info-sign': 'info-circle', 'filter': 'funnel', 'eye-open': 'eye', 'equalizer': 'sliders',
    'duplicate': 'copy', 'sort': 'arrow-down-up', 'ok': 'check-lg', 'pencil': 'pencil',
    'download-alt': 'download', 'upload': 'upload', 'time': 'clock', 'warning-sign': 'exclamation-triangle',
    'align-justify': 'justify', 'check': 'check-square', 'cloud-upload': 'cloud-upload', 'globe': 'globe',
    'ok-sign': 'check-circle-fill', 'record': 'record-circle', 'transfer': 'arrow-left-right',
    'road': 'car-front', 'step-backward': 'arrow-left', 'tag': 'tag',
    'lock': 'lock', 'hdd': 'hdd', 'log-in': 'box-arrow-in-right',
}
TOKENS = {
    'form-group': 'mb-3', 'control-label': 'form-label', 'input-group-addon': 'input-group-text',
    'panel': 'card', 'panel-heading': 'card-header', 'panel-body': 'card-body',
    'panel-footer': 'card-footer', 'panel-title': 'card-title', 'panel-default': None,
    'btn-default': 'btn-secondary', 'pull-left': 'float-start', 'pull-right': 'float-end',
    'text-left': 'text-start', 'text-right': 'text-end', 'btn-xs': 'btn-sm', 'btn-block': 'w-100',
    'img-responsive': 'img-fluid', 'sr-only': 'visually-hidden', 'help-block': 'form-text',
    'form-horizontal': None, 'visible-xs-inline': 'd-inline d-sm-none', 'hidden-xs': 'd-none d-sm-block',
    'in': 'show', 'close': 'btn-close',
}
stats = Counter()

def map_classes(value):
    out, toks = [], value.split(' ')
    glyph = 'glyphicon' in toks
    for t in toks:
        if t == '':
            out.append(t); continue
        m = re.fullmatch(r'col-xs-(\d+)', t)
        if m: stats['col-xs-*'] += 1; out.append('col-' + m.group(1)); continue
        m = re.fullmatch(r'col-(sm|md|lg)-offset-(\d+)', t)
        if m: stats['col-*-offset-*'] += 1; out.append(f'offset-{m.group(1)}-{m.group(2)}'); continue
        m = re.fullmatch(r'label-(default|primary|success|info|warning|danger)', t)
        if m and 'label' in toks: stats['label label-*'] += 1; out.append('bg-' + ('secondary' if m.group(1) == 'default' else m.group(1))); continue
        if t == 'label' and any(x.startswith('label-') for x in toks): out.append('badge'); continue
        if glyph and t == 'glyphicon': out.append('bi'); stats['glyphicon'] += 1; continue
        m = re.fullmatch(r'glyphicon-([a-z0-9-]+)', t)
        if m:
            name = GLYPH.get(m.group(1))
            if name is None: stats['SIN MAPEO glyphicon-' + m.group(1)] += 1; out.append(t)
            else: out.append('bi-' + name)
            continue
        if t in TOKENS and not (t == 'in' and not ({'collapse', 'fade'} & set(toks))):
            new = TOKENS[t]; stats[t] += 1
            if new: out.append(new)
            continue
        out.append(t)
    return ' '.join(x for x in out if x != '' ) if value.strip() else value

def conv_attr(m):
    pre, q, val, q2 = m.group(1), m.group(2), m.group(3), m.group(4)
    # no tocar expresiones Blade: solo los trozos fuera de {{ }} / {!! !!}
    parts = re.split(r'(\{\{.*?\}\}|\{!!.*?!!\})', val)
    parts = [p if p.startswith('{{') or p.startswith('{!!') else ((' ' if p.startswith(' ') else '') + map_classes(p.strip()) + (' ' if p.endswith(' ') and p.strip() else '')) for p in parts]
    return pre + q + ''.join(parts) + q2

def convert(src):
    s = src
    for a in ('toggle', 'target', 'dismiss', 'backdrop', 'keyboard', 'placement', 'parent', 'slide', 'ride', 'spy', 'offset'):
        n = len(re.findall(r'\bdata-' + a + r'=', s)); stats['data-' + a] += n
        s = re.sub(r'\bdata-' + a + r'=', 'data-bs-' + a + '=', s)
    # selectores jQuery/CSS con atributos BS3
    s = re.sub(r"\[data-(toggle|dismiss|target)([=\]])", r"[data-bs-\1\2", s)
    # class="..." / class='...' / class=\"...\" (cadenas JS)
    s = re.sub(r'(\bclass=)(\\"|")(.*?)(\\"|")', lambda m: conv_attr(m) if m.group(2) == m.group(4) else m.group(0), s)
    s = re.sub(r"(\bclass=)(')([^']*?)(')", conv_attr, s)
    # botones de cierre: sin &times; dentro; en cabecera de modal, al final (orden flex)
    def close_btn(m):
        tag = m.group(1)
        if 'data-bs-dismiss=\\"modal\\"' in tag or 'data-bs-dismiss="modal"' in tag:
            tag = tag.replace('btn-close', 'btn-close order-last', 1)
        stats['btn-close sin &times;'] += 1
        return tag + '</button>'
    s = re.sub(r'(<button[^>]*\bbtn-close\b[^>]*>)\s*(?:<span[^>]*>)?\s*&times;\s*(?:</span>)?\s*</button>', close_btn, s)
    # <select class="form-control"> -> form-select (BS5 da la flecha solo con .form-select)
    s = re.sub(r'(<select\b[^>]*\bclass=(\\?["\']))([^"\']*)', lambda m: m.group(1) + re.sub(r'\bform-control\b', 'form-select', m.group(3)), s)
    return s

if __name__ == '__main__':
    src, dst = sys.argv[1], sys.argv[2]
    out = convert(open(src, encoding='utf-8').read())
    open(dst, 'w', encoding='utf-8').write(out)
    print(dst, dict(sorted(stats.items())))
