from common import *
W=760; H=int(W/1.414)
def frame(inner, bg='#fff'):
    return f'<div style="width:{W}px;height:{H}px;background:{bg};border-radius:10px;box-shadow:0 24px 60px rgba(30,26,28,.18);position:relative;overflow:hidden;font-family:Montserrat,sans-serif;flex:none">{inner}</div>'
def photo(pos='50% 25%',style=''):
    return f'<img src="{IMG}" alt="" style="position:absolute;width:100%;height:100%;object-fit:cover;object-position:{pos};{style}">'
code='AL-7K3P-9QXM'; prod='Thajská olejová masáž'; dur='60 minut'; name='Jana Nováková'
def info(color='#1E1A1C',muted='#6B6168'):
    return f'<div style="display:flex;gap:32px;font-size:12px;line-height:18px;color:{muted}"><span>Kód poukazu<br><b style="color:{color};font-size:17px;letter-spacing:.06em">{code}</b></span><span>Platí do<br><b style="color:{color};font-size:17px">19. 6. 2027</b></span></div>'
V={}
# A bílá s vlnou
V['A']=('Bílá s obloukem','Čistá, dobře se tiskne i na domácí tiskárně.',frame(f'''<div style="position:absolute;inset:0;display:flex;flex-direction:column">
<div style="flex:1;padding:44px 48px 0;display:flex;flex-direction:column;justify-content:space-between">
<div style="display:flex;justify-content:space-between"><img src="{LOGO}" style="height:64px"><span style="font-size:12px;font-weight:600;letter-spacing:.14em;color:#6B6168">DÁRKOVÝ POUKAZ</span></div>
<div><span style="font-size:16px;color:#6B6168">Poukaz na</span><div style="font-size:38px;line-height:44px;font-weight:300;color:#1E1A1C">{prod} <b>{dur}</b></div><div style="font-size:18px;margin-top:8px;color:#1E1A1C">pro <b>{name}</b></div></div>
<div style="height:24px"></div></div>
<svg viewBox="0 0 600 60" preserveAspectRatio="none" style="display:block;width:100%;height:50px;margin-bottom:-1px"><path d="M0,50 C120,10 220,0 320,8 C430,18 520,52 600,34 L600,60 L0,60 Z" fill="{M}"/></svg>
<div style="background:{M};color:#fff;padding:6px 48px 30px;display:flex;justify-content:space-between;align-items:flex-end">{info('#fff','rgba(255,255,255,.8)')}<span style="font-size:12px;line-height:18px;text-align:right;color:rgba(255,255,255,.9)">Rezervace 725 281 398<br>Mírové náměstí 33, Ústí n. L.</span></div></div>'''))
# B fotka vlevo
V['B']=('Fotka vlevo','Nejblíž současnému poukazu: fotka ze salonu, vedle text.',frame(f'''<div style="position:absolute;left:0;top:0;bottom:0;width:44%">{photo('38% 30%')}<div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0) 70%,rgba(255,255,255,.0))"></div></div>
<svg viewBox="0 0 40 400" preserveAspectRatio="none" style="position:absolute;left:calc(44% - 39px);top:0;height:100%;width:40px"><path d="M40,0 L14,0 C34,120 4,260 26,400 L40,400 Z" fill="#fff"/><path d="M10,0 C30,120 0,260 22,400" fill="none" stroke="{M}" stroke-width="2" vector-effect="non-scaling-stroke"/></svg>
<div style="position:absolute;left:44%;right:0;top:0;bottom:0;padding:40px 44px 36px 32px;display:flex;flex-direction:column;justify-content:space-between">
<div style="display:flex;justify-content:space-between;align-items:flex-start"><img src="{LOGO}" style="height:56px"><span style="font-size:11px;font-weight:600;letter-spacing:.14em;color:{M}">DÁRKOVÝ POUKAZ</span></div>
<div><span style="font-size:15px;color:#6B6168">Poukaz na</span><div style="font-size:32px;line-height:38px;font-weight:300;color:#1E1A1C">{prod} <b>{dur}</b></div><div style="font-size:17px;margin-top:10px;color:#1E1A1C">pro <b>{name}</b></div></div>
<div style="display:flex;flex-direction:column;gap:14px;border-top:2px solid {M};padding-top:16px">{info()}<span style="font-size:12px;color:#6B6168">Rezervace 725 281 398 · Mírové náměstí 33, Ústí n. L.</span></div></div>'''))
# C fotka přes celou plochu
V['C']=('Celá fotka s přechodem','Nejvíc „dárková“, ale spotřebuje hodně barvy při tisku.',frame(f'''{photo('50% 22%')}<div style="position:absolute;inset:0;background:linear-gradient(0deg,rgba(20,14,18,.92) 0%,rgba(20,14,18,.55) 45%,rgba(20,14,18,.1) 75%)"></div>
<div style="position:absolute;inset:0;padding:40px 48px 36px;display:flex;flex-direction:column;justify-content:space-between;color:#fff">
<div style="display:flex;justify-content:space-between;align-items:flex-start"><img src="{LOGOW}" style="height:56px"><span style="font-size:12px;font-weight:600;letter-spacing:.14em;background:{M};padding:6px 12px;border-radius:4px">DÁRKOVÝ POUKAZ</span></div>
<div><span style="font-size:15px;color:rgba(255,255,255,.8)">Poukaz na</span><div style="font-size:36px;line-height:42px;font-weight:300">{prod} <b>{dur}</b></div><div style="font-size:18px;margin:8px 0 22px">pro <b style="color:#F38BC0">{name}</b></div>
<div style="display:flex;justify-content:space-between;align-items:flex-end;border-top:1px solid rgba(255,255,255,.3);padding-top:16px">{info('#fff','rgba(255,255,255,.75)')}<span style="font-size:12px;line-height:18px;text-align:right;color:rgba(255,255,255,.85)">Rezervace 725 281 398<br>Mírové náměstí 33, Ústí n. L.</span></div></div></div>'''))
# D tmavý gradient s kulatou fotkou
V['D']=('Tmavý gradient a kulatá fotka','Ladí se záhlavím webu a kulatými fotkami z homepage.',frame(f'''<div style="position:absolute;inset:0;background:linear-gradient(115deg,#1E1A1C 0%,#3B2230 55%,#6B2A4E 100%)"></div>
<div style="position:absolute;right:-60px;top:50%;transform:translateY(-50%);width:400px;height:400px;border-radius:50%;overflow:hidden;border:6px solid {M}">{photo('40% 25%')}</div>
<div style="position:absolute;inset:0;padding:40px 48px 36px;display:flex;flex-direction:column;justify-content:space-between;color:#fff;max-width:440px">
<div style="display:flex;flex-direction:column;gap:14px"><img src="{LOGOW}" style="height:56px;align-self:flex-start"><span style="font-size:12px;font-weight:600;letter-spacing:.14em;color:#F38BC0">DÁRKOVÝ POUKAZ</span></div>
<div><span style="font-size:15px;color:rgba(255,255,255,.75)">Poukaz na</span><div style="font-size:34px;line-height:40px;font-weight:300">{prod} <b>{dur}</b></div><div style="font-size:18px;margin-top:8px">pro <b>{name}</b></div></div>
<div style="display:flex;flex-direction:column;gap:12px">{info('#fff','rgba(255,255,255,.7)')}<span style="font-size:12px;color:rgba(255,255,255,.75)">Rezervace 725 281 398 · Mírové náměstí 33, Ústí n. L.</span></div></div>'''))
# E fotka nahoře s obloukem
V['E']=('Fotka nahoře s obloukem','Kombinace: fotka jako pás, pod ní bílá plocha na text.',frame(f'''<div style="position:absolute;left:0;right:0;top:0;height:48%">{photo('50% 28%')}<div style="position:absolute;inset:0;background:linear-gradient(0deg,rgba(20,14,18,.35),rgba(20,14,18,0) 60%)"></div>
<svg viewBox="0 0 600 60" preserveAspectRatio="none" style="position:absolute;left:0;right:0;bottom:-1px;width:100%;height:46px"><path d="M0,30 C120,0 240,0 340,14 C450,30 520,50 600,26" fill="none" stroke="#F38BC0" stroke-width="2" vector-effect="non-scaling-stroke"/><path d="M0,44 C120,14 240,12 340,26 C450,42 520,62 600,38 L600,60 L0,60 Z" fill="#fff"/></svg>
<img src="{LOGOW}" style="position:absolute;left:44px;top:28px;height:52px"></div>
<div style="position:absolute;left:0;right:0;bottom:0;height:52%;padding:8px 48px 32px;box-sizing:border-box;display:flex;flex-direction:column;justify-content:space-between">
<div><span style="font-size:11px;font-weight:600;letter-spacing:.14em;color:{M}">DÁRKOVÝ POUKAZ NA</span><div style="font-size:32px;line-height:38px;font-weight:300;color:#1E1A1C">{prod} <b>{dur}</b></div><div style="font-size:17px;margin-top:6px;color:#1E1A1C">pro <b>{name}</b></div></div>
<div style="display:flex;justify-content:space-between;align-items:flex-end">{info()}<span style="font-size:12px;line-height:18px;text-align:right;color:#6B6168">Rezervace 725 281 398<br>Mírové náměstí 33, Ústí n. L.</span></div></div>'''))
back=frame(f'''<div style="position:absolute;inset:0;padding:40px 48px;display:grid;grid-template-columns:1fr 1fr;gap:40px;font-family:'Open Sans',sans-serif;font-size:13px;line-height:20px;color:#3A3337">
<div style="display:flex;flex-direction:column;gap:14px"><span style="font:600 12px Montserrat,sans-serif;letter-spacing:.14em;color:{M}">JAK POUKAZ UPLATNIT</span>
<ol style="margin:0;padding-left:18px;display:flex;flex-direction:column;gap:10px"><li>Objednejte se online na <b>masazeusti.cz</b> nebo telefonicky po–pá 8–9 h na <b>725 281 398</b>.</li><li>Při objednání uveďte kód poukazu.</li><li>Vytištěný poukaz odevzdejte při masáži.</li></ol>
<div style="margin-top:auto;display:flex;gap:14px;align-items:center"><div style="width:84px;height:84px;background:repeating-conic-gradient(#1E1A1C 0 25%,#fff 0 50%) 0 0/12px 12px;border:5px solid #fff;outline:1px solid #EFE6EA"></div><span style="font-size:12px;color:#6B6168">Naskenujte pro<br>online rezervaci</span></div></div>
<div style="display:flex;flex-direction:column;gap:12px;border-left:1px solid #EFE6EA;padding-left:32px"><span style="font:600 12px Montserrat,sans-serif;letter-spacing:.14em;color:{M}">PODMÍNKY</span>
<p style="margin:0">Objednejte se ideálně 7 dní předem a nejpozději 14 dní před koncem platnosti.</p><p style="margin:0">Zrušit nebo přesunout termín lze nejpozději 1 den před masáží. V den masáže to nejde a poukaz propadá.</p><p style="margin:0">Poukaz nelze vyměnit za hotovost. Platnost lze po vypršení prodloužit za 100 Kč.</p>
<p style="margin:auto 0 0;font-size:12px;color:#6B6168">Anna Lou – thajské masáže · Mírové náměstí 33, Ústí nad Labem · [1. / 2.] patro nad McDonald's</p></div></div>''')
cards=''.join(f'<div style="display:flex;flex-direction:column;gap:14px"><div style="font-family:Montserrat,sans-serif"><b style="color:{M};font-size:22px">{k}</b> <b style="font-size:20px;color:#1E1A1C">{t}</b><div class="muted" style="font-size:15px">{d}</div></div>{f}</div>' for k,(t,d,f) in V.items())
b=f'''<section style="background:#F4F1F3;padding:56px 0 72px"><div style="max-width:1640px;margin:0 auto;padding:0 32px">
<h1 class="t" style="font-size:36px;margin-bottom:8px">PDF poukaz: <b>varianty</b></h1><p class="muted" style="margin:0 0 40px">A5 na šířku, přední strana. Jméno, masáž, kód a platnost doplní plugin. Podmínky jsou na zadní straně (poslední ukázka), aby přední strana zůstala čistá.</p>
<div style="display:grid;grid-template-columns:repeat(2,{W}px);gap:56px 64px;justify-content:center">{cards}<div style="display:flex;flex-direction:column;gap:14px"><div style="font-family:Montserrat,sans-serif"><b style="font-size:20px;color:#1E1A1C">Zadní strana (společná)</b><div class="muted" style="font-size:15px">Jak uplatnit, podmínky z dnešního poukazu, QR na rezervaci.</div></div>{back}</div></div></div></section>'''
import os
os.chdir('/home/user/design/project')
from common import page
open('Woo-poukaz-varianty.dc.html','w').write(page('WooCommerce: PDF poukaz – varianty',b.replace('max-width:1640px','max-width:1700px'),2160))
print(H)
