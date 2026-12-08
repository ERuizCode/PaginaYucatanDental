"""
Genera public/assets/img/services.svg: ilustraciones propias (sin derechos de terceros)
de cada servicio, como <symbol id="slug-del-servicio">. Se usan con <svg><use href="...#slug"></svg>.

Uso:  python tools/service-icons.py
Al agregar un servicio en app/Content/*/services.php, agregue aquí su dibujo con el mismo slug.
"""
import math
from pathlib import Path

NAVY, ORANGE, BG, WHITE = '#1e2d78', '#c94219', '#e9edf8', '#ffffff'
METAL, GUM, BONE, LIGHT = '#9aa3b5', '#f0a99c', '#ecdcb9', '#fbdccf'

# Muela (molar) en un lienzo de 64 x 64.
TOOTH = ('M22 12C15 12 11 17 11 24C11 31 14 35 15 41L18 53C18.6 55.5 21.4 55.5 22 53L24.5 43'
         'C25 40.5 28 39 32 39C36 39 39 40.5 39.5 43L42 53C42.6 55.5 45.4 55.5 46 53L49 41'
         'C50 35 53 31 53 24C53 17 49 12 42 12C38 12 36 14 32 14C28 14 26 12 22 12Z')
# Parte visible de la muela (corona), para dibujar coronas y puentes.
CAP = ('M22 12C15 12 11 17 11 24C11 27 11.6 29 12.3 31H51.7C52.4 29 53 27 53 24'
       'C53 17 49 12 42 12C38 12 36 14 32 14C28 14 26 12 22 12Z')
# Diente frontal (incisivo) y su cara visible.
INCISOR = ('M23 10H41C45 10 47 13 47 17V30C47 34 45 36 43 37L37 54C36 57 28 57 27 54L21 37'
           'C19 36 17 34 17 30V17C17 13 19 10 23 10Z')
INCISOR_FACE = 'M23 10H41C45 10 47 13 47 17V30C47 34 45 36 43 37H21C19 36 17 34 17 30V17C17 13 19 10 23 10Z'
GUM_BAND = 'M2 33C10 29 17 29 22 32C26 35 38 35 42 32C47 29 54 29 62 33V43H2Z'


def path(d, fill=WHITE, stroke=NAVY, width=2.5, extra=''):
    s = f' stroke="{stroke}" stroke-width="{width}" stroke-linejoin="round" stroke-linecap="round"' if stroke else ''
    return f'<path d="{d}" fill="{fill}"{s}{extra}/>'


def line(d, color=ORANGE, width=2.5):
    return f'<path d="{d}" fill="none" stroke="{color}" stroke-width="{width}" stroke-linecap="round" stroke-linejoin="round"/>'


def group(content, x=0, y=0, scale=1.0, rotate=0, cx=32, cy=32):
    t = []
    if x or y:
        t.append(f'translate({x} {y})')
    if rotate:
        t.append(f'rotate({rotate} {cx} {cy})')
    if scale != 1:
        t.append(f'scale({scale})')
    return f'<g transform="{" ".join(t)}">{content}</g>' if t else content


def sparkle(x, y, s=5, color=ORANGE):
    return (f'<path d="M{x} {y - s}Q{x} {y} {x + s} {y}Q{x} {y} {x} {y + s}Q{x} {y} {x - s} {y}'
            f'Q{x} {y} {x} {y - s}Z" fill="{color}"/>')


def badge(content, cx=51, cy=51):
    return f'<circle cx="{cx}" cy="{cy}" r="9.5" fill="{WHITE}" stroke="{NAVY}" stroke-width="2"/>' + content


def metal_badge(cx=51, cy=51):
    return badge(f'<rect x="{cx - 5}" y="{cy - 3}" width="10" height="6" rx="1.5" fill="{METAL}" stroke="{NAVY}" stroke-width="1.5"/>', cx, cy)


def hex_badge(cx=51, cy=51):
    pts = ' '.join(f'{cx + 5.5 * math.cos(math.radians(a)):.2f},{cy + 5.5 * math.sin(math.radians(a)):.2f}' for a in range(30, 390, 60))
    return badge(f'<polygon points="{pts}" fill="{ORANGE}"/>', cx, cy)


def sparkle_badge(cx=51, cy=51):
    return badge(sparkle(cx, cy, 6), cx, cy)


def tooth(fill=WHITE):
    return path(TOOTH, fill)


def crown(fill=ORANGE, stroke=NAVY):
    return path(CAP, fill, stroke)


def bridge(badge_fn):
    s = 0.42
    out = ''
    for i, cx in enumerate((14, 32, 50)):
        if i == 1:  # póntico: solo la corona, sin raíz
            out += group(crown(), cx - 32 * s, 16, s)
        else:
            out += group(tooth() + crown(), cx - 32 * s, 16, s)
    out += line('M14 22H50', NAVY, 2)
    return out + badge_fn(32, 46)


def lower(top, wavy=True):
    """Parte del círculo de fondo por debajo de `top` (encía o hueso), sin salirse del círculo."""
    dx = math.sqrt(32 ** 2 - (top - 32) ** 2)
    x1, x2 = 32 - dx, 32 + dx
    edge = (f'C{x1 + 12:.2f} {top - 4} 24 {top - 4} 32 {top}C40 {top + 4} {x2 - 12:.2f} {top + 4} {x2:.2f} {top}'
            if wavy else f'H{x2:.2f}')
    return f'M{x1:.2f} {top}{edge}A32 32 0 {1 if top < 32 else 0} 1 {x1:.2f} {top}Z'


def bone_and_gum(top=30):
    return path(lower(top), GUM, NAVY, 2) + path(lower(top + 6, False), BONE, NAVY, 2)


def screw(top, bottom):
    out = path(f'M27 {top}H37L35 {bottom - 3}C34 {bottom} 30 {bottom} 29 {bottom - 3}Z', METAL, NAVY, 2)
    y = top + 5
    while y < bottom - 4:
        out += line(f'M26.5 {y}H37.5', ORANGE, 2)
        y += 5
    return out


ICONS = {
    'composites-fillings': tooth() + '<ellipse cx="32" cy="21" rx="8" ry="4" fill="#c94219"/>' + sparkle(48, 10, 4),
    'inlays-onlays': tooth() + path('M24 17H40L37.5 26H26.5Z', ORANGE, NAVY, 1.8),
    'crowns-porcelain-fused-to-metal': tooth() + crown() + line('M15 29C15 22 21 18 32 18C43 18 49 22 49 29', METAL, 2.5) + metal_badge(),
    'crowns-e-max-full-ceramic-jacket': tooth() + crown(LIGHT, ORANGE) + sparkle_badge(),
    'crowns-zirconia-cad-cam': tooth() + crown() + hex_badge(),
    'laminated-veneers': path(INCISOR) + path(INCISOR_FACE, LIGHT, ORANGE) + line('M24 16V30', ORANGE, 2) + sparkle(52, 10, 5),
    'bridges-porcelain-fused-to-metal-fixed': bridge(metal_badge),
    'bridges-full-zirconia-fixed': bridge(hex_badge),
    'root-canal': tooth() + path('M25 23C25 19 39 19 39 23C39 27 25 27 25 23Z', ORANGE, None) + line('M28 26L21.5 50M36 26L42.5 50', ORANGE, 3),
    'post-and-buildup-core': tooth() + path('M27 25L30.5 25L23.5 50.5L21 49.5Z', METAL, NAVY, 1.5) + path('M23 15H41V27C41 28 40 29 39 29H25C24 29 23 28 23 27Z', ORANGE, NAVY, 2),
    'cleaning': tooth() + sparkle(50, 11, 6) + sparkle(14, 9, 4) + sparkle(56, 26, 3.5),
    'deep-scaling': tooth() + path(GUM_BAND, GUM, NAVY, 2, ' fill-opacity=".75"') + line('M60 4L49 24', NAVY, 3) + line('M49 24C47 29 42 29 42 25', ORANGE, 2.5),
    'periodontal-surgery': tooth() + path(GUM_BAND, GUM, NAVY, 2, ' fill-opacity=".75"') + badge(f'<path d="M51 45.5V56.5M45.5 51H56.5" stroke="{ORANGE}" stroke-width="3" stroke-linecap="round"/>'),
    'tooth-extraction': path(lower(40), GUM, NAVY, 2) + group(tooth(), 6.4, -3, 0.8) + line('M9 42V24M4 29L9 24L14 29', ORANGE, 3),
    'wisdom-teeth-extraction': path(lower(40), GUM, NAVY, 2) + group(group(tooth(), 6.4, 4, 0.8), 0, 0, 1, -22) + line('M46 18L54 9M48 9H54V15', ORANGE, 3),
    'bone-graft': bone_and_gum() + ''.join(f'<circle cx="{x}" cy="{y}" r="2.4" fill="{ORANGE}"/>' for x, y in ((26, 44), (32, 42), (38, 44), (29, 49), (35, 49), (32, 54), (24, 50), (40, 50))) + sparkle(50, 14, 5),
    'implant-osteointegrated-titanium-implant-surgical-step': bone_and_gum(24) + screw(18, 58),
    'implant-post-abutment-and-crown-for-osteointegrated-titanium-implant-prosthetic-step': bone_and_gum(36) + screw(38, 62) + path('M28.5 28H35.5V39H28.5Z', METAL, NAVY, 2) + group(crown(), 14.4, 11, 0.55),
    'partial-dentures': path('M8 42C8 30 19 25 32 25C45 25 56 30 56 42V47C56 51 52 53 48 51C42 47 22 47 16 51C12 53 8 51 8 47Z', GUM, NAVY, 2)
        + group(path(INCISOR_FACE), 17.5, 18, 0.45) + group(path(INCISOR_FACE), 32.5, 18, 0.45) + line('M14 34C9 27 13 20 20 22M50 34C55 27 51 20 44 22', ORANGE, 2.5),
    'bleaching': tooth() + line('M32 2V7M14 6L17 10M50 6L47 10M6 20H10M58 20H54', ORANGE, 2.5) + sparkle(25, 24, 4) + sparkle(40, 22, 3),
}


def full_denture():
    out = line('M13 44A19 19 0 0 1 51 44', GUM, 16)
    for i in range(8):
        a = math.radians(180 + 180 * (i + 0.5) / 8)
        x, y = 32 + 19 * math.cos(a), 44 + 19 * math.sin(a)
        out += f'<circle cx="{x:.1f}" cy="{y:.1f}" r="4.6" fill="{WHITE}" stroke="{NAVY}" stroke-width="1.8"/>'
    return out + sparkle(54, 12, 4)


ICONS['full-dentures'] = full_denture()


def main():
    symbols = '\n'.join(
        f'  <symbol id="{slug}" viewBox="0 0 64 64"><circle cx="32" cy="32" r="32" fill="{BG}"/>{body}</symbol>'
        for slug, body in ICONS.items()
    )
    svg = ('<svg xmlns="http://www.w3.org/2000/svg">\n'
           '  <!-- Ilustraciones de los servicios de Yucatan Dental. Generado por tools/service-icons.py -->\n'
           f'{symbols}\n</svg>\n')
    out = Path(__file__).resolve().parent.parent / 'public/assets/img/services.svg'
    out.write_text(svg, encoding='utf-8')
    print(f'{len(ICONS)} ilustraciones -> {out} ({out.stat().st_size} bytes)')


if __name__ == '__main__':
    main()
