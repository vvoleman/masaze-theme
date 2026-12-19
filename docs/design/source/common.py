IMG='/_blob/b8551dfc432e6b09e77f393bf774706c'
LOGO='/_blob/3b228ee26c4cd48ae2bc02c9a6777e6e'
LOGOW='/_blob/f13cf9f749322d26de4c631d8f0d0046'
M='#C2187A'
CSS='''body{margin:0}
a{color:#C2187A}a:hover{color:#9E1263}
.w{max-width:1160px;margin:0 auto;padding:0 32px;box-sizing:border-box}
.wn{max-width:800px;margin:0 auto;padding:0 32px;box-sizing:border-box}
h1,h2,h3,h4,nav,.t,.btn,.btn2,.lbl,.mf{font-family:'Montserrat',system-ui,sans-serif}
.t{font-weight:300;letter-spacing:-0.02em;margin:0;color:#1E1A1C}
.t b{font-weight:700}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:0 28px;border-radius:6px;background:#C2187A;color:#FFFFFF;font-weight:600;font-size:16px;text-decoration:none;border:0;box-sizing:border-box}
.btn:hover{background:#9E1263;color:#FFFFFF}
.btn2{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:0 26px;border-radius:6px;background:#FFFFFF;color:#C2187A;font-weight:600;font-size:16px;text-decoration:none;border:2px solid #C2187A;box-sizing:border-box}
.lbl{font-weight:600;color:#C2187A}
.dot{flex:none;width:64px;height:64px;border-radius:50%;background:#F2DCE7;overflow:hidden}
.muted{color:#6B6168}
.card{background:#FFFFFF;border:1px solid #EFE6EA;border-radius:8px}
.field{display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:600;color:#1E1A1C}
.input{height:50px;border:1px solid #CFC4C9;border-radius:6px;background:#fff;padding:0 14px;font:400 16px 'Open Sans',sans-serif;color:#1E1A1C;display:flex;align-items:center;box-sizing:border-box}
.ph{color:#9A9095}
.tag{display:inline-block;font:600 12px Montserrat,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:#C2187A}
.prose p{margin:0 0 18px}.prose h2{font:300 30px/38px Montserrat,sans-serif;letter-spacing:-.02em;color:#1E1A1C;margin:40px 0 14px}.prose h2 b{font-weight:700}.prose ul{margin:0 0 18px;padding-left:22px}.prose li{margin-bottom:6px}
table.tb{width:100%;border-collapse:collapse;font-size:16px}
table.tb th{font:600 13px Montserrat,sans-serif;letter-spacing:.05em;text-transform:uppercase;color:#6B6168;text-align:left;padding:14px 16px;border-bottom:2px solid #1E1A1C}
table.tb td{padding:16px;border-bottom:1px solid #EFE6EA;vertical-align:top}
table.tb td.n,table.tb th.n{text-align:right;white-space:nowrap}
@media (max-width:760px){.w,.wn{padding:0 20px}.g1{grid-template-columns:minmax(0,1fr)!important}.st{flex-direction:column!important;align-items:flex-start!important}}'''

def page(title, body, h):
    return f'''<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<title>{title}</title>
<script src="./support.js"></script>
</head>
<body>
<x-dc>
<helmet>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&amp;family=Open+Sans:wght@300;400;600;700&amp;display=swap" rel="stylesheet">
<style>
{CSS}
</style>
</helmet>
<div style="font-family:'Open Sans',system-ui,sans-serif;color:#3A3337;background:#FFFFFF;font-size:16px;line-height:26px">
{body}
</div>
</x-dc>
<script type="text/x-dc" data-dc-script data-props='{{"$preview":{{"width":1440,"height":{h}}}}}'>
class Component extends DCLogic {{
renderVals() {{ return {{}}; }}
}}
</script>
</body>
</html>'''

CART_ICON='<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>'

def header(active='', cart=0):
    items=['Masáže','Ceník','Dárkové poukazy','Masáž až k vám','Kurzy','Kontakt']
    nav=''.join(f'<a href="#" style="color:{M if a==active else "#1E1A1C"};text-decoration:none;{"box-shadow:inset 0 -2px 0 "+M+";padding-bottom:4px" if a==active else ""}">{a}</a>' for a in items)
    badge=f'<span style="position:absolute;top:-6px;right:-10px;min-width:18px;height:18px;border-radius:9px;background:{M};color:#fff;font:700 11px/18px Montserrat,sans-serif;text-align:center;padding:0 4px;box-sizing:border-box">{cart}</span>' if cart else ''
    return f'''<div style="background:#1E1A1C;color:rgba(255,255,255,.75);font-size:13px">
<div class="w st" style="display:flex;justify-content:space-between;gap:12px;padding-top:8px;padding-bottom:8px">
<span>Mírové náměstí 33, Ústí nad Labem · po–pá 9–19</span>
<span><a href="tel:+420725281398" style="color:#FFFFFF;text-decoration:none;font-weight:600">725 281 398</a> · <span style="color:#F38BC0;font-weight:600">Objednávejte se ideálně týden předem</span></span>
</div></div>
<header style="background:#FFFFFF;border-bottom:1px solid #EFE6EA">
<div class="w st" style="display:flex;align-items:center;justify-content:space-between;gap:24px;padding-top:16px;padding-bottom:16px">
<img src="{LOGO}" alt="Anna Lou – thajské relaxační masáže" style="height:64px;width:auto;display:block">
<nav aria-label="Hlavní menu" style="display:flex;flex-wrap:wrap;align-items:center;gap:6px 28px;font-size:13px;font-weight:700;letter-spacing:.04em;text-transform:uppercase">
{nav}
<a href="#" aria-label="Košík" style="position:relative;color:#1E1A1C;display:inline-flex">{CART_ICON}{badge}</a>
<a href="#" class="btn" style="min-height:42px;padding:0 20px;font-size:13px;letter-spacing:.04em">Rezervace</a>
</nav></div></header>'''

ARC='''<svg aria-hidden="true" viewBox="0 0 1440 90" preserveAspectRatio="none" style="position:absolute;left:0;right:0;bottom:-1px;width:100%;height:90px;display:block;pointer-events:none">
<path d="M0,72 C180,30 330,10 470,20 C700,35 980,78 1440,52" fill="none" stroke="#F38BC0" stroke-width="2" vector-effect="non-scaling-stroke" opacity=".9"/>
<path d="M0,90 L0,84 C200,46 350,30 490,39 C720,54 1000,92 1440,66 L1440,90 Z" fill="#FFFFFF"/></svg>'''

def pagehero(title, crumbs, sub=''):
    cr=' <span style="opacity:.5">/</span> '.join(f'<a href="#" style="color:rgba(255,255,255,.75);text-decoration:none">{c}</a>' for c in crumbs[:-1])+f' <span style="opacity:.5">/</span> <span>{crumbs[-1]}</span>'
    s=f'<p style="margin:0;font-size:17px;color:rgba(255,255,255,.8);max-width:640px">{sub}</p>' if sub else ''
    return f'''<section style="position:relative;background:linear-gradient(115deg,#1E1A1C 0%,#3B2230 55%,#6B2A4E 100%);color:#fff;overflow:hidden">
<div style="position:absolute;right:-120px;top:-160px;width:520px;height:520px;border-radius:50%;background:radial-gradient(circle,rgba(222,37,136,.35),rgba(222,37,136,0) 70%)"></div>
<div class="w" style="position:relative;padding-top:36px;padding-bottom:76px;display:flex;flex-direction:column;gap:8px">
<div style="font-size:13px;color:rgba(255,255,255,.75)">{cr}</div>
<h1 style="margin:0;font-weight:300;font-size:40px;line-height:48px;letter-spacing:-0.02em">{title}</h1>{s}
</div>{ARC.replace('height:90px','height:60px')}</section>'''

def contact():
    return f'''<section style="position:relative;background:#1E1A1C;color:rgba(255,255,255,.75);padding:88px 0 72px;margin-top:108px">
<div class="w" style="position:relative">
<span style="position:absolute;top:-108px;left:32px;background:{M};color:#FFFFFF;font-size:20px;padding:10px 22px;border-radius:4px 4px 0 0;font-family:Montserrat,sans-serif">Zůstaňte v kontaktu</span>
<div class="g1" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:48px">
<div style="display:flex;flex-direction:column;gap:12px">
<h3 style="margin:0 0 6px;font-weight:300;font-size:26px;color:#FFFFFF">Kontaktujte <b style="font-weight:700">nás</b></h3>
<span>Mírové náměstí 33, Ústí nad Labem<br>1. patro nad McDonald's, zvonek „Anna Lou“</span>
<a href="tel:+420725281398" style="color:#FFFFFF;font-size:22px;font-weight:600;text-decoration:none">725 281 398</a>
<a href="mailto:info@masazeusti.cz" style="color:#F38BC0">info@masazeusti.cz</a></div>
<div style="display:flex;flex-direction:column;gap:12px">
<h3 style="margin:0 0 6px;font-weight:300;font-size:26px;color:#FFFFFF">Otevírací <b style="font-weight:700">doba</b></h3>
<span>Pondělí až pátek 9:00–19:00</span><span>Objednávejte se ideálně týden předem, online nebo telefonem.</span>
<a href="#" class="btn" style="align-self:flex-start;margin-top:8px">Rezervovat termín</a></div>
<div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:6px;background:#3A3036;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);font-size:14px">Mapa nebo fotka vchodu</div>
</div></div></section>'''+footer()

def footer():
    return f'''<footer style="background:#141113;color:rgba(255,255,255,.6);padding:32px 0;font-size:14px">
<div class="w st" style="display:flex;justify-content:space-between;align-items:center;gap:20px">
<img src="{LOGOW}" alt="Anna Lou" style="height:44px;width:auto">
<nav aria-label="Patička" style="display:flex;flex-wrap:wrap;gap:6px 20px;font-family:'Open Sans',sans-serif">
<a href="#" style="color:#FFFFFF">Ceník</a><a href="#" style="color:#FFFFFF">Permanentky</a><a href="#" style="color:#FFFFFF">Kurzy masáže</a><a href="#" style="color:#FFFFFF">Obchodní podmínky</a><a href="#" style="color:#FFFFFF">Platba a doručení poukazu</a><a href="#" style="color:#FFFFFF">Ochrana osobních údajů</a><a href="#" style="color:#FFFFFF">Facebook</a>
</nav>
<span>© Anna Lou – thajské relaxační masáže</span></div></footer>'''

def note(text):
    return f'<div style="border-left:4px solid {M};background:#FAF6F8;padding:18px 22px;border-radius:0 6px 6px 0;font-size:15px;line-height:24px">{text}</div>'
