"""Genera las ilustraciones (SVG + PNG) del sitio demo de Ferretería Vimas.

Las imágenes son ilustraciones vectoriales propias (sin fotos de terceros):
- assets/img/cat-*.svg   -> íconos de categorías para la portada
- assets/img/hero.svg    -> ilustración principal
- assets/demo/*.png      -> imágenes de producto para WooCommerce
"""
import os
import subprocess

BASE = os.path.join(os.path.dirname(__file__), "..", "vimas", "assets")
INK, STEEL, IRON, CONC, PAPER, Y, RUST = "#15181c", "#262b31", "#59616b", "#e7e4dd", "#f5f3ee", "#ffc21a", "#b8430f"
LIGHT = "#8b939c"


def hexagon(cx, cy, r, fill, extra=""):
    import math
    pts = " ".join(f"{cx + r * math.cos(math.radians(a)):.1f},{cy + r * math.sin(math.radians(a)):.1f}" for a in range(0, 360, 60))
    return f'<polygon points="{pts}" fill="{fill}" {extra}/>'


# Cada ícono se dibuja en un lienzo de 400x400.
ICONS = {
    "bulon": f"""
      <g transform="rotate(-35 200 200)">
        <rect x="185" y="95" width="30" height="230" rx="4" fill="{IRON}"/>
        {''.join(f'<rect x="183" y="{y}" width="34" height="5" fill="{STEEL}"/>' for y in range(170, 320, 13))}
        <rect x="140" y="70" width="120" height="38" rx="5" fill="{STEEL}"/>
        <rect x="150" y="74" width="100" height="10" rx="3" fill="{LIGHT}"/>
      </g>
      {hexagon(285, 285, 46, Y)}<circle cx="285" cy="285" r="20" fill="{PAPER}"/>""",
    "tornillo": f"""
      <g transform="rotate(-30 200 200)">
        <path d="M188 120 L212 120 L212 300 L200 340 L188 300 Z" fill="{IRON}"/>
        {''.join(f'<path d="M184 {y} L216 {y-10} L216 {y-4} L184 {y+6} Z" fill="{STEEL}"/>' for y in range(150, 305, 16))}
        <rect x="160" y="92" width="80" height="30" rx="8" fill="{STEEL}"/>
        <rect x="178" y="80" width="44" height="14" rx="4" fill="{Y}"/>
      </g>""",
    "tarugo": f"""
      <g transform="rotate(-20 200 200)">
        <path d="M170 110 h60 v170 l-30 40 l-30 -40 z" fill="{Y}"/>
        {''.join(f'<rect x="166" y="{y}" width="68" height="8" rx="2" fill="#e0a800"/>' for y in range(140, 280, 24))}
        <rect x="160" y="100" width="80" height="16" rx="4" fill="#e0a800"/>
        <rect x="195" y="120" width="10" height="170" fill="#c99700"/>
      </g>""",
    "amoladora": f"""
      <rect x="95" y="170" width="200" height="64" rx="30" fill="{STEEL}"/>
      <rect x="250" y="176" width="70" height="52" rx="18" fill="{INK}"/>
      <rect x="120" y="180" width="90" height="10" rx="5" fill="{Y}"/>
      {''.join(f'<rect x="{x}" y="196" width="5" height="22" rx="2" fill="{IRON}"/>' for x in range(225, 250, 9))}
      <rect x="80" y="150" width="40" height="80" rx="8" fill="{IRON}"/>
      <circle cx="98" cy="262" r="62" fill="{LIGHT}" opacity=".35"/>
      <path d="M98 200 A62 62 0 0 1 160 262 L98 262 Z" fill="{Y}"/>
      <circle cx="98" cy="262" r="12" fill="{INK}"/>""",
    "taladro": f"""
      <path d="M110 130 h170 a30 30 0 0 1 30 30 v20 a30 30 0 0 1 -30 30 h-170 z" fill="{STEEL}"/>
      <rect x="70" y="148" width="42" height="44" rx="6" fill="{IRON}"/>
      <rect x="30" y="164" width="44" height="12" rx="3" fill="{LIGHT}"/>
      <path d="M190 210 h60 l-12 110 h-46 z" fill="{INK}"/>
      <rect x="180" y="300" width="90" height="40" rx="8" fill="{Y}"/>
      <rect x="140" y="142" width="80" height="10" rx="5" fill="{Y}"/>
      <rect x="176" y="212" width="18" height="34" rx="6" fill="{Y}"/>""",
    "llave": f"""
      <g transform="rotate(-40 200 200)">
        <rect x="185" y="110" width="30" height="190" rx="10" fill="{IRON}"/>
        <rect x="193" y="140" width="14" height="130" rx="6" fill="{LIGHT}"/>
        <circle cx="200" cy="95" r="42" fill="{IRON}"/>
        <rect x="186" y="44" width="28" height="48" fill="{PAPER}"/>
        <circle cx="200" cy="318" r="36" fill="{IRON}"/>
        {hexagon(200, 318, 18, PAPER)}
      </g>""",
    "pinza": f"""
      <g transform="rotate(10 200 200)">
        <path d="M150 210 L120 340 L148 344 L184 216 Z" fill="{RUST}"/>
        <path d="M250 210 L280 340 L252 344 L216 216 Z" fill="{Y}"/>
        <circle cx="200" cy="200" r="26" fill="{IRON}"/>
        <circle cx="200" cy="200" r="9" fill="{PAPER}"/>
        <path d="M184 190 L170 70 L196 66 L206 186 Z" fill="{STEEL}"/>
        <path d="M216 190 L230 70 L204 66 L194 186 Z" fill="{IRON}"/>
      </g>""",
    "disco": f"""
      <circle cx="200" cy="200" r="140" fill="{STEEL}"/>
      <circle cx="200" cy="200" r="128" fill="none" stroke="{IRON}" stroke-width="6"/>
      <path d="M200 72 A128 128 0 0 1 328 200 L200 200 Z" fill="{Y}" opacity=".9"/>
      <circle cx="200" cy="200" r="46" fill="{IRON}"/>
      <circle cx="200" cy="200" r="22" fill="{PAPER}"/>
      <text x="200" y="300" text-anchor="middle" font-family="Arial Narrow, Arial" font-weight="700" font-size="22" fill="{CONC}">115 x 1 mm</text>""",
    "flap": f"""
      <circle cx="200" cy="200" r="135" fill="{INK}"/>
      {''.join(f'<path d="M200 200 L{200 + 132 * __import__("math").cos(__import__("math").radians(a)):.1f} {200 + 132 * __import__("math").sin(__import__("math").radians(a)):.1f} A132 132 0 0 1 {200 + 132 * __import__("math").cos(__import__("math").radians(a + 16)):.1f} {200 + 132 * __import__("math").sin(__import__("math").radians(a + 16)):.1f} Z" fill="{RUST if i % 2 else "#d4581b"}"/>' for i, a in enumerate(range(0, 360, 18)))}
      <circle cx="200" cy="200" r="58" fill="{STEEL}"/>
      <circle cx="200" cy="200" r="22" fill="{PAPER}"/>""",
    "casco": f"""
      <path d="M90 250 a110 110 0 0 1 220 0 z" fill="{Y}"/>
      <rect x="60" y="246" width="280" height="30" rx="14" fill="#e0a800"/>
      <rect x="185" y="140" width="30" height="110" rx="10" fill="#f2b500"/>
      <path d="M120 250 a80 80 0 0 1 50 -74" stroke="#fff3c2" stroke-width="10" fill="none" stroke-linecap="round" opacity=".7"/>""",
    "guantes": f"""
      <g transform="rotate(-8 200 200)">
        <rect x="140" y="88" width="30" height="130" rx="15" fill="{Y}"/>
        <rect x="174" y="70" width="30" height="150" rx="15" fill="{Y}"/>
        <rect x="208" y="76" width="30" height="144" rx="15" fill="{Y}"/>
        <rect x="242" y="100" width="28" height="120" rx="14" fill="{Y}"/>
        <rect x="112" y="168" width="34" height="100" rx="17" fill="{Y}" transform="rotate(-32 129 250)"/>
        <rect x="136" y="180" width="136" height="130" rx="30" fill="{Y}"/>
        <path d="M150 200 h108" stroke="#e0a800" stroke-width="6" stroke-linecap="round"/>
        <rect x="132" y="296" width="144" height="46" rx="8" fill="{STEEL}"/>
        <path d="M140 310 h128 M140 326 h128" stroke="{IRON}" stroke-width="4"/>
      </g>""",
    "anteojos": f"""
      <path d="M70 180 h260 q12 0 10 14 l-14 66 q-6 26 -40 26 h-50 q-24 0 -30 -26 l-6 -18 l-6 18 q-6 26 -30 26 h-50 q-34 0 -40 -26 l-14 -66 q-2 -14 10 -14 z" fill="#8fd3f4" opacity=".75"/>
      <path d="M70 180 h260" stroke="{STEEL}" stroke-width="14" stroke-linecap="round"/>
      <path d="M64 186 L30 214 M336 186 L370 214" stroke="{STEEL}" stroke-width="12" stroke-linecap="round"/>
      <path d="M110 205 l40 40" stroke="#ffffff" stroke-width="8" stroke-linecap="round" opacity=".7"/>""",
    "cinta": f"""
      <rect x="90" y="110" width="190" height="190" rx="40" fill="{Y}"/>
      <circle cx="185" cy="205" r="58" fill="#e0a800"/>
      <circle cx="185" cy="205" r="22" fill="{STEEL}"/>
      <rect x="250" y="270" width="110" height="34" fill="#f3f0e6"/>
      {''.join(f'<rect x="{x}" y="270" width="3" height="{14 if (x - 258) % 20 == 0 else 8}" fill="{INK}"/>' for x in range(258, 358, 10))}
      <rect x="352" y="262" width="12" height="50" fill="{IRON}"/>
      <rect x="110" y="140" width="40" height="16" rx="6" fill="{STEEL}"/>""",
    "nivel": f"""
      <rect x="50" y="170" width="300" height="60" rx="8" fill="{Y}"/>
      <rect x="50" y="170" width="300" height="12" rx="6" fill="#e0a800"/>
      <rect x="165" y="184" width="70" height="32" rx="14" fill="#b9e57a" stroke="{STEEL}" stroke-width="5"/>
      <circle cx="200" cy="200" r="8" fill="#ffffff"/>
      <path d="M186 184 v32 M214 184 v32" stroke="{STEEL}" stroke-width="4"/>
      <rect x="70" y="188" width="40" height="24" rx="10" fill="{STEEL}" opacity=".85"/>
      <rect x="290" y="188" width="40" height="24" rx="10" fill="{STEEL}" opacity=".85"/>""",
    "sierra": f"""
      <path d="M90 230 L300 230 L300 262 L90 262 Z" fill="{LIGHT}"/>
      {''.join(f'<path d="M{x} 262 l8 14 l8 -14 z" fill="{IRON}"/>' for x in range(92, 300, 16))}
      <path d="M80 140 h40 v130 h-40 z" fill="{STEEL}"/>
      <path d="M80 140 h230 v18 h-230 z" fill="{STEEL}"/>
      <path d="M300 140 h40 v100 q0 30 -30 30 h-10 z" fill="{RUST}"/>""",
}

CATEGORY_ICON = {
    "fijaciones": "bulon",
    "herramientas-electricas": "amoladora",
    "herramientas-manuales": "llave",
    "abrasivos-y-corte": "disco",
    "seguridad-industrial": "casco",
    "medicion": "cinta",
}


def svg_doc(body, size=400, bg=None, pad_scale=1.0):
    bg_rect = f'<rect width="400" height="400" fill="{bg}"/>' if bg else ""
    inner = f'<g transform="translate({200 - 200 * pad_scale} {200 - 200 * pad_scale}) scale({pad_scale})">{body}</g>'
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="{size}" height="{size}">{bg_rect}{inner}</svg>'


def product_svg(icon):
    # Tarjeta de producto: fondo claro, grilla técnica sutil y sombra al piso.
    grid = "".join(f'<path d="M{i} 0 V400 M0 {i} H400" stroke="#e3e0d8" stroke-width="1"/>' for i in range(20, 400, 20))
    shadow = '<ellipse cx="200" cy="352" rx="120" ry="12" fill="#000" opacity=".08"/>'
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="800" height="800">'
            f'<rect width="400" height="400" fill="#f3f1ec"/>{grid}{shadow}'
            f'<g transform="translate(30 24) scale(0.85)">{ICONS[icon]}</g>'
            f'<rect x="0" y="392" width="400" height="8" fill="{Y}"/></svg>')


def hero_svg():
    tiles = []
    layout = [("disco", 0, 0, 1.0), ("amoladora", 330, 40, 0.95), ("bulon", 40, 330, 0.9),
              ("casco", 360, 360, 0.9), ("llave", 690, 120, 0.8), ("guantes", 640, 430, 0.75)]
    for icon, x, y, s in layout:
        tiles.append(f'<g transform="translate({x} {y}) scale({s})">{ICONS[icon]}</g>')
    stripes = "".join(f'<path d="M{x} 760 l40 -40 h30 l-40 40 z" fill="{Y}"/>' for x in range(-40, 1000, 70))
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 960 760" width="960" height="760">'
            f'<rect width="960" height="760" fill="none"/>{"".join(tiles)}'
            f'<g opacity=".95">{stripes}</g></svg>')


def main():
    img = os.path.join(BASE, "img")
    demo = os.path.join(BASE, "demo")
    os.makedirs(img, exist_ok=True)
    os.makedirs(demo, exist_ok=True)
    for slug, icon in CATEGORY_ICON.items():
        with open(os.path.join(img, f"cat-{slug}.svg"), "w") as f:
            f.write(svg_doc(ICONS[icon], size=400, pad_scale=0.92))
    with open(os.path.join(img, "hero.svg"), "w") as f:
        f.write(hero_svg())
    for icon in ICONS:
        svg_path = f"/tmp/vimas-{icon}.svg"
        with open(svg_path, "w") as f:
            f.write(product_svg(icon))
        out = os.path.join(demo, f"{icon}.png")
        subprocess.run(["rsvg-convert", "-w", "800", "-h", "800", svg_path, "-o", out], check=True)
        subprocess.run(["convert", out, "-quality", "86", out.replace(".png", ".jpg")], check=True)
        os.remove(out)
    print("ok", len(ICONS), "productos")


if __name__ == "__main__":
    main()
