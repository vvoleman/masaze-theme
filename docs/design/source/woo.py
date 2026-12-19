from common import *
out={}
def steps(active):
    labels=['Košík','Údaje a platba','Hotovo']
    return '<ol style="list-style:none;display:flex;gap:12px;margin:0 0 36px;padding:0;font:600 14px Montserrat,sans-serif">'+''.join(f'<li style="display:flex;align-items:center;gap:10px;color:{"#1E1A1C" if i<=active else "#9A9095"}"><span style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;{"background:"+M+";color:#fff" if i<=active else "border:1px solid #CFC4C9"}">{i+1}</span>{l}{"<span style=\"width:48px;height:1px;background:#CFC4C9;margin-left:6px\"></span>" if i<2 else ""}</li>' for i,l in enumerate(labels))+'</ol>'

# Obchod
prods=[('Tradiční thajská masáž','1 000 – 1 500 Kč','Masáže'),('Thajská olejová masáž','1 000 – 1 500 Kč','Masáže'),('Poukaz na libovolnou masáž','1 000 – 2 000 Kč','Masáže'),('Masáž lávovými kameny','1 500 – 1 800 Kč','Masáže'),('Masáž zad a šíje','600 – 1 000 Kč','Masáže'),('Masáž nohou a chodidel','600 – 1 000 Kč','Masáže'),('Poukaz na párovou masáž','3 000 – 4 000 Kč','Pro dva'),('Permanentka 5× vstup','2 700 – 7 000 Kč','Permanentky'),('Permanentka 10× vstup','5 000 – 13 000 Kč','Permanentky')]
cards=''.join(f'''<a href="#" style="display:flex;flex-direction:column;gap:12px;text-decoration:none;color:#3A3337">
<div data-picture-slot style="position:relative;aspect-ratio:4 / 3;border-radius:8px;background:#F2DCE7">{'<span style="position:absolute;top:14px;left:14px;background:'+M+';color:#fff;font:600 12px Montserrat,sans-serif;padding:4px 10px;border-radius:4px">Nejoblíbenější</span>' if i==1 else ''}</div>
<span class="tag" style="color:#6B6168">{c}</span><span class="mf" style="font-size:20px;line-height:28px;font-weight:600;color:#1E1A1C">{n}</span>
<span style="font-weight:600;color:{M}">{p}</span><span class="btn2" style="min-height:44px;font-size:15px;align-self:flex-start">Vybrat délku</span></a>''' for i,(n,p,c) in enumerate(prods))
how=''.join(f'<div style="display:flex;gap:16px;align-items:flex-start"><span class="mf" style="flex:none;width:44px;height:44px;border-radius:50%;background:#fff;color:{M};font-weight:700;font-size:18px;display:flex;align-items:center;justify-content:center">{i+1}</span><div><b style="color:#1E1A1C;font-family:Montserrat,sans-serif">{t}</b><p style="margin:4px 0 0;font-size:15px">{x}</p></div></div>' for i,(t,x) in enumerate([('Vyberte poukaz','Masáž a délku, případně jméno obdarovaného.'),('Zaplaťte převodem','Platební údaje a QR kód hned uvidíte i dostanete e-mailem.'),('Poukaz přijde e-mailem','Po připsání platby pošleme PDF k vytištění, obvykle do 1 pracovního dne.')]))
b=header('Dárkové poukazy',0)+pagehero('Dárkové <b>poukazy</b>',['Úvod','Dárkové poukazy'],'Darujte hodinu klidu. Poukaz zaplatíte převodem a do e-mailu vám přijde jako PDF.')+f'''
<section style="padding:24px 0 0"><div class="w">
<div class="st" style="display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:32px">
<div style="display:flex;flex-wrap:wrap;gap:10px">{''.join(f'<a href="#" style="border:1px solid #E3D6DC;border-radius:999px;padding:6px 16px;font-size:14px;color:#1E1A1C;text-decoration:none;{"background:"+M+";color:#fff;border-color:"+M if i==0 else ""}">{x}</a>' for i,x in enumerate(['Vše (18)','Masáže','Pro dva','Permanentky']))}</div>
<div class="input" style="height:44px;font-size:14px;gap:24px">Řadit: <b style="color:#1E1A1C">Doporučené</b> ▾</div></div>
<div class="g1" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:48px 32px">{cards}</div>
<nav aria-label="Stránkování" style="display:flex;justify-content:center;gap:8px;margin-top:56px;font-family:Montserrat,sans-serif">{''.join(f'<a href="#" style="width:44px;height:44px;border-radius:6px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-weight:600;{"background:"+M+";color:#fff" if i==0 else "border:1px solid #E3D6DC;color:#1E1A1C"}">{x}</a>' for i,x in enumerate(['1','2','→']))}</nav>
</div></section>
'''+contact()
out['Woo-obchod']=('WooCommerce: Dárkové poukazy (výpis)',b,2760)

# Voucher preview mini
def voucher(scale=1, name='Jana Nováková', prod='Thajská olejová masáž', dur='60 minut', w=520):
    pad=int(w*0.06); fs=max(9,int(w*0.021))
    return f'''<div style="width:{w}px;aspect-ratio:1.414 / 1;background:#fff;border-radius:10px;box-shadow:0 24px 60px rgba(30,26,28,.18);position:relative;overflow:hidden;display:flex;flex-direction:column;font-family:Montserrat,sans-serif">
<div style="flex:1;display:flex;flex-direction:column;justify-content:space-between;padding:{pad}px {pad}px {int(pad*0.4)}px">
<div style="display:flex;justify-content:space-between;align-items:flex-start"><img src="{LOGO}" alt="" style="height:{int(w*0.09)}px"><span style="font-size:{fs}px;font-weight:600;letter-spacing:.1em;color:#6B6168;text-transform:uppercase">Dárkový poukaz</span></div>
<div style="display:flex;flex-direction:column;gap:{int(w*0.01)}px"><span style="font-size:{int(w*0.026)}px;color:#6B6168">Poukaz na</span><span style="font-size:{int(w*0.052)}px;line-height:1.15;font-weight:300;color:#1E1A1C">{prod} <b style="font-weight:700">{dur}</b></span><span style="font-size:{int(w*0.028)}px;color:#1E1A1C;margin-top:{int(w*0.01)}px">pro <b>{name}</b></span></div></div>
<svg viewBox="0 0 600 60" preserveAspectRatio="none" style="display:block;width:100%;height:{int(w*0.07)}px;margin-bottom:-1px"><path d="M0,50 C120,10 220,0 320,8 C430,18 520,52 600,34 L600,60 L0,60 Z" fill="{M}"/><path d="M0,40 C120,2 220,-6 320,2 C430,12 520,44 600,24" fill="none" stroke="#F38BC0" stroke-width="2" vector-effect="non-scaling-stroke"/></svg>
<div style="background:{M};color:#fff;display:flex;justify-content:space-between;align-items:flex-end;padding:{int(pad*0.2)}px {pad}px {int(pad*0.8)}px;font-size:{fs}px;line-height:1.45"><span>Kód poukazu<br><b style="font-size:{int(w*0.032)}px;letter-spacing:.06em">AL-7K3P-9QXM</b><br>Platí do 19. 6. 2027</span><span style="text-align:right">Rezervace: 725 281 398<br>Mírové náměstí 33, Ústí n. L.<br>masazeusti.cz</span></div></div>'''

# Detail
opts=''.join(f'<label style="flex:1;border:{"2px solid "+M if i==0 else "1px solid #CFC4C9"};border-radius:8px;padding:14px 16px;display:flex;flex-direction:column;gap:2px;cursor:pointer;{"background:#FDF3F8" if i==0 else ""}"><span style="font:600 16px Montserrat,sans-serif;color:#1E1A1C">{d}</span><span style="color:{M};font-weight:600">{p}</span></label>' for i,(d,p) in enumerate([('60 minut','1 000 Kč'),('90 minut','1 500 Kč')]))
rel=''.join(f'<a href="#" style="display:flex;flex-direction:column;gap:10px;text-decoration:none"><div data-picture-slot style="aspect-ratio:4 / 3;border-radius:8px;background:#F2DCE7"></div><span class="mf" style="font-weight:600;color:#1E1A1C;font-size:18px">{n}</span><span style="font-weight:600;color:{M}">{p}</span></a>' for n,p,_c in prods[2:6])
b=header('Dárkové poukazy',0)+f'''
<section style="padding:28px 0 0"><div class="w"><div style="font-size:13px" class="muted"><a href="#" style="color:#6B6168;text-decoration:none">Úvod</a> / <a href="#" style="color:#6B6168;text-decoration:none">Dárkové poukazy</a> / Thajská olejová masáž</div></div></section>
<section style="padding:28px 0 0"><div class="w g1" style="display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:64px;align-items:start">
<div style="display:flex;flex-direction:column;gap:20px">
<div style="background:linear-gradient(160deg,#FAF6F8,#F2DCE7);border-radius:10px;padding:56px 40px;display:flex;justify-content:center">{voucher(w=500)}</div>
<p class="muted" style="margin:0;font-size:14px;text-align:center">Takhle bude poukaz vypadat. Jméno a kód se doplní automaticky.</p>
<div class="g1" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px"><div data-picture-slot style="aspect-ratio:1;border-radius:8px;background:#F2DCE7"></div><div data-picture-slot style="aspect-ratio:1;border-radius:8px;background:#F2DCE7"></div><div data-picture-slot style="aspect-ratio:1;border-radius:8px;background:#F2DCE7"></div></div>
</div>
<div style="display:flex;flex-direction:column;gap:22px">
<span class="tag">Dárkový poukaz · nejoblíbenější</span>
<h1 class="t" style="font-size:42px;line-height:50px">Thajská <b>olejová masáž</b></h1>
<p style="margin:0;font-size:18px;line-height:29px">Thajská technika spojená s masáží celého těla teplým olejem. Uvolní napětí, únavu i ztuhlé svaly.</p>
<div class="field">Délka masáže<div style="display:flex;gap:12px">{opts}</div></div>
<div class="field">Pro koho je poukaz <span class="muted" style="font-weight:400">(nepovinné, vytiskneme na poukaz)</span><div class="input"><span class="ph">např. Jana Nováková</span></div></div>
<div style="display:flex;gap:12px;align-items:stretch"><div class="input" style="width:120px;justify-content:space-between;font-weight:600"><span style="color:{M}">−</span>1<span style="color:{M}">+</span></div><a href="#" class="btn" style="flex:1">Přidat do košíku · 1 000 Kč</a></div>
<p class="muted" style="margin:0;font-size:15px">Platba převodem. Poukaz pošleme jako PDF e-mailem po připsání platby.</p></div></div></section>
<section style="padding:80px 0 0"><div class="w g1" style="display:grid;grid-template-columns:340px minmax(0,1fr);gap:56px;align-items:start"><div><h2 class="t" style="font-size:32px;line-height:40px">Časté <b>dotazy</b></h2><p class="muted" style="margin:12px 0 0">Nenašli jste odpověď? Zavolejte na <a href="tel:+420725281398">725 281 398</a>.</p></div><div style="border-top:1px solid #EFE6EA"><details open style="border-bottom:1px solid #EFE6EA;padding:20px 0"><summary class="mf" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;font-weight:600;font-size:18px;color:#1E1A1C">Jak a kdy poukaz dostanu?<span style="color:#C2187A;font-size:22px;line-height:22px">−</span></summary><p style="margin:12px 0 0;max-width:640px">Po objednávce vám pošleme platební údaje a QR kód. Jakmile platba dorazí na účet, pošleme poukaz jako PDF e-mailem, obvykle do 1 pracovního dne.</p></details><details  style="border-bottom:1px solid #EFE6EA;padding:20px 0"><summary class="mf" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;font-weight:600;font-size:18px;color:#1E1A1C">Jak dlouho poukaz platí?<span style="color:#C2187A;font-size:22px;line-height:22px">+</span></summary><p style="margin:12px 0 0;max-width:640px">[12 měsíců] od zaplacení. Po vypršení lze platnost prodloužit za 100 Kč.</p></details><details  style="border-bottom:1px solid #EFE6EA;padding:20px 0"><summary class="mf" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;font-weight:600;font-size:18px;color:#1E1A1C">Jak si obdarovaný objedná termín?<span style="color:#C2187A;font-size:22px;line-height:22px">+</span></summary><p style="margin:12px 0 0;max-width:640px">Online přes rezervační systém, nebo telefonicky po–pá 8–9 h na 725 281 398. Při rezervaci uvede kód poukazu. Objednejte se ideálně 7 dní předem a nejpozději 14 dní před koncem platnosti.</p></details><details  style="border-bottom:1px solid #EFE6EA;padding:20px 0"><summary class="mf" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;font-weight:600;font-size:18px;color:#1E1A1C">Můžu termín zrušit nebo přesunout?<span style="color:#C2187A;font-size:22px;line-height:22px">+</span></summary><p style="margin:12px 0 0;max-width:640px">Ano, nejpozději 1 den před masáží. V den masáže už to nejde a poukaz propadá.</p></details><details  style="border-bottom:1px solid #EFE6EA;padding:20px 0"><summary class="mf" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;font-weight:600;font-size:18px;color:#1E1A1C">Musí se poukaz tisknout?<span style="color:#C2187A;font-size:22px;line-height:22px">+</span></summary><p style="margin:12px 0 0;max-width:640px">Ano, vytištěný poukaz se odevzdává při masáži. Nelze ho vyměnit za hotovost.</p></details></div></div></section><section style="padding:80px 0 0"><div class="w"><h2 class="t" style="font-size:32px;line-height:40px;margin-bottom:28px">Mohlo by se <b>hodit</b></h2><div class="g1" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:28px">{rel}</div></div></section>'''+contact()
out['Woo-detail']=('WooCommerce: Detail poukazu',b,2440)

# Košík
items=[('Thajská olejová masáž','60 minut · pro Jana Nováková',1,'1 000 Kč'),('Permanentka 5× vstup','60 minut',1,'4 700 Kč')]
rows=''.join(f'''<div style="display:grid;grid-template-columns:96px minmax(0,1fr) 120px 110px;gap:24px;align-items:center;padding:24px 0;border-bottom:1px solid #EFE6EA">
<div data-picture-slot style="width:96px;height:68px;border-radius:6px;background:#F2DCE7"></div>
<div style="display:flex;flex-direction:column;gap:2px"><a href="#" class="mf" style="font-weight:600;color:#1E1A1C;text-decoration:none;font-size:18px">{n}</a><span class="muted" style="font-size:14px">{v}</span><a href="#" style="font-size:14px;color:#6B6168">Odebrat</a></div>
<div class="input" style="height:44px;justify-content:space-between;font-weight:600"><span style="color:{M}">−</span>{q}<span style="color:{M}">+</span></div>
<span style="text-align:right;font-weight:600;color:#1E1A1C">{p}</span></div>''' for n,v,q,p in items)
summary=lambda btn: f'''<aside class="card" style="padding:28px;display:flex;flex-direction:column;gap:16px;background:#FAF6F8;border-color:#F2DCE7">
<h2 style="margin:0;font-weight:300;font-size:24px">Souhrn <b style="font-weight:700">objednávky</b></h2>
<div style="display:flex;justify-content:space-between"><span>Mezisoučet</span><span>5 700 Kč</span></div>
<div style="display:flex;justify-content:space-between"><span>Doručení</span><span>e-mailem, zdarma</span></div>
<details style="font-size:15px"><summary style="cursor:pointer;color:{M};font-weight:600">Máte slevový kód?</summary></details>
<div style="display:flex;justify-content:space-between;border-top:1px solid #E3D6DC;padding-top:16px;font:700 22px Montserrat,sans-serif;color:#1E1A1C"><span>Celkem</span><span>5 700 Kč</span></div>
<span class="muted" style="font-size:13px;margin-top:-10px">Nejsme plátci DPH.</span>{btn}</aside>'''
mini=f'''<div style="position:absolute;top:0;right:0;bottom:0;width:420px;background:#fff;box-shadow:-20px 0 60px rgba(30,26,28,.2);padding:28px;box-sizing:border-box;display:flex;flex-direction:column;gap:18px">
<div style="display:flex;justify-content:space-between;align-items:center"><h3 style="margin:0;font-weight:300;font-size:24px">Košík <b style="font-weight:700">(2)</b></h3><span style="font-size:24px;color:#6B6168">×</span></div>
{''.join(f'<div style="display:flex;gap:14px;padding-bottom:16px;border-bottom:1px solid #EFE6EA"><div style="width:72px;height:52px;border-radius:6px;background:#F2DCE7;flex:none"></div><div style="flex:1;display:flex;flex-direction:column"><b class="mf" style="color:#1E1A1C;font-size:15px">{n}</b><span class="muted" style="font-size:13px">{v}</span></div><b style="color:#1E1A1C;font-size:15px">{p}</b></div>' for n,v,q,p in items)}
<div style="margin-top:auto;display:flex;justify-content:space-between;font:700 20px Montserrat,sans-serif;color:#1E1A1C"><span>Celkem</span><span>5 700 Kč</span></div>
<a href="#" class="btn">K pokladně</a><a href="#" class="btn2">Zobrazit košík</a></div>'''
b=header('Dárkové poukazy',2)+f'''
<section style="padding:56px 0 0"><div class="w">{steps(0)}
<h1 class="t" style="font-size:42px;line-height:50px;margin-bottom:24px">Váš <b>košík</b></h1>
<div class="g1" style="display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:56px;align-items:start">
<div><div style="display:grid;grid-template-columns:96px minmax(0,1fr) 120px 110px;gap:24px;font:600 13px Montserrat,sans-serif;letter-spacing:.05em;text-transform:uppercase;color:#6B6168;padding-bottom:12px;border-bottom:2px solid #1E1A1C"><span></span><span>Poukaz</span><span>Počet</span><span style="text-align:right">Cena</span></div>{rows}
<a href="#" style="display:inline-block;margin-top:24px;font-weight:600">← Pokračovat ve výběru</a></div>
{summary('<a href="#" class="btn">Pokračovat k pokladně</a>')}</div></div></section>
<div style="background:#F4F1F3;padding:14px 0;text-align:center;font:600 14px Montserrat,sans-serif;color:#6B6168;margin-top:80px">Mini košík: vyjede zprava po přidání poukazu</div>
<section style="position:relative;height:620px;background:linear-gradient(rgba(30,26,28,.35),rgba(30,26,28,.35)),#FAF6F8;overflow:hidden">{mini}</section>
<div style="background:#F4F1F3;padding:14px 0;text-align:center;font:600 14px Montserrat,sans-serif;color:#6B6168">Prázdný košík</div>
<section style="padding:80px 0;text-align:center"><div class="wn" style="display:flex;flex-direction:column;align-items:center;gap:16px"><span style="color:#F2DCE7">{CART_ICON.replace('width="22" height="22"','width="72" height="72"')}</span><h2 class="t" style="font-size:32px">Košík je zatím <b>prázdný</b></h2><p class="muted" style="margin:0">Vyberte poukaz na masáž, který někoho potěší.</p><a href="#" class="btn">Vybrat poukaz</a></div></section>'''+footer()
out['Woo-kosik']=('WooCommerce: Košík, mini košík, prázdný košík',b,2120)

# Pokladna
def inp(label,ph,opt=False,val=None): return f'<div class="field">{label}{" <span class=muted style=font-weight:400>(nepovinné)</span>" if opt else ""}<div class="input">{val if val else "<span class=ph>"+ph+"</span>"}</div></div>'
b=header('Dárkové poukazy',2)+f'''
<section style="padding:56px 0 0"><div class="w">{steps(1)}
<h1 class="t" style="font-size:42px;line-height:50px;margin-bottom:28px"><b>Pokladna</b></h1>
<div class="g1" style="display:grid;grid-template-columns:minmax(0,1fr) 400px;gap:56px;align-items:start">
<div style="display:flex;flex-direction:column;gap:40px">
<div style="display:flex;flex-direction:column;gap:18px"><h2 style="margin:0;font-weight:300;font-size:26px">1. Kam pošleme <b style="font-weight:700">poukaz</b></h2>
{inp('E-mail','vas@email.cz',val='jana.novakova@email.cz')}<span class="muted" style="font-size:14px;margin-top:-10px">Sem přijdou platební údaje a pak PDF poukaz.</span>
<div class="g1" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">{inp('Jméno','Jana')}{inp('Příjmení','Nováková')}</div>
{inp('Telefon','+420 …',opt=True)}
<label style="display:flex;gap:12px;align-items:center;font-size:15px"><span style="width:22px;height:22px;border:1px solid #CFC4C9;border-radius:4px;flex:none"></span>Chci fakturu na firmu (doplním IČO a adresu)</label></div>
<div style="display:flex;flex-direction:column;gap:18px"><h2 style="margin:0;font-weight:300;font-size:26px">2. <b style="font-weight:700">Platba</b></h2>
<div style="border:2px solid {M};background:#FDF3F8;border-radius:8px;padding:20px 22px;display:flex;gap:14px"><span style="width:22px;height:22px;border-radius:50%;border:6px solid {M};box-sizing:border-box;flex:none;margin-top:2px;background:#fff"></span><div><b class="mf" style="color:#1E1A1C">Bankovní převod</b><p style="margin:4px 0 0;font-size:15px">Po odeslání objednávky uvidíte číslo účtu, variabilní symbol a QR kód. Stejné údaje vám pošleme e-mailem. Poukaz odešleme po připsání platby.</p></div></div></div>
<div style="display:flex;flex-direction:column;gap:18px"><h2 style="margin:0;font-weight:300;font-size:26px">3. Poznámka <span class="muted" style="font-size:16px">(nepovinné)</span></h2><div class="input" style="height:96px;align-items:flex-start;padding-top:12px"><span class="ph">Např. potřebuji poukaz do pátku</span></div></div>
<label style="display:flex;gap:12px;align-items:flex-start;font-size:15px"><span style="width:22px;height:22px;border:1px solid #CFC4C9;border-radius:4px;flex:none;margin-top:2px"></span><span>Souhlasím s <a href="#">obchodními podmínkami</a> a beru na vědomí <a href="#">zpracování osobních údajů</a>.</span></label>
<a href="#" class="btn" style="min-height:56px;font-size:17px">Objednat a zaplatit převodem · 5 700 Kč</a>
</div>
<div style="display:flex;flex-direction:column;gap:16px"><div class="card" style="padding:24px;display:flex;flex-direction:column;gap:14px">{''.join(f'<div style="display:flex;gap:14px"><div style="width:72px;height:52px;border-radius:6px;background:#F2DCE7;flex:none"></div><div style="flex:1;display:flex;flex-direction:column"><b class="mf" style="color:#1E1A1C;font-size:15px">{n}</b><span class="muted" style="font-size:13px">{v}</span></div><b style="color:#1E1A1C;font-size:15px">{p}</b></div>' for n,v,q,p in items)}</div>
{summary('<span class="muted" style="font-size:13px;display:flex;gap:8px;align-items:center">🔒 Údaje odesíláme šifrovaně. Kartu po vás nikdy nechceme.</span>')}</div>
</div></div></section><div style="height:96px"></div>'''+footer()
out['Woo-pokladna']=('WooCommerce: Pokladna (jen převod)',b,1620)

# Děkujeme
pay=[('Číslo účtu','[123456789/0100]'),('Částka','5 700 Kč'),('Variabilní symbol','20261219'),('Zpráva pro příjemce','Poukaz 20261219')]
b=header('Dárkové poukazy',0)+f'''
<section style="padding:56px 0 0"><div class="w">{steps(2)}
<div class="g1" style="display:grid;grid-template-columns:minmax(0,1fr) 400px;gap:56px;align-items:start">
<div style="display:flex;flex-direction:column;gap:28px">
<div><span class="tag">Objednávka č. 20261219 je přijata</span><h1 class="t" style="font-size:42px;line-height:50px;margin-top:8px">Děkujeme! Teď už jen <b>zaplatit</b></h1>
<p style="margin:12px 0 0;font-size:18px;line-height:29px">Stejné údaje jsme poslali na <b>jana.novakova@email.cz</b>. Poukaz vám pošleme jako PDF, jakmile platba dorazí, obvykle do 1 pracovního dne.</p></div>
<div style="border:2px solid {M};border-radius:10px;padding:28px;display:grid;grid-template-columns:minmax(0,1fr) 180px;gap:28px;align-items:center">
<div style="display:flex;flex-direction:column;gap:12px">{''.join(f'<div style="display:flex;justify-content:space-between;gap:12px;border-bottom:1px solid #EFE6EA;padding-bottom:10px"><span class="muted">{k}</span><span style="display:flex;gap:10px;align-items:center"><b style="color:#1E1A1C;font-family:Montserrat,sans-serif">{v}</b><a href="#" style="font-size:13px">Kopírovat</a></span></div>' for k,v in pay)}</div>
<div style="display:flex;flex-direction:column;align-items:center;gap:8px"><div style="width:180px;height:180px;background:repeating-conic-gradient(#1E1A1C 0 25%,#fff 0 50%) 0 0/22px 22px;border:10px solid #fff;outline:1px solid #EFE6EA;box-sizing:border-box"></div><span class="muted" style="font-size:13px;text-align:center">QR platba<br>naskenujte v bance</span></div></div>
<ol style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:0">{''.join(f'<li style="display:flex;gap:16px;padding-bottom:20px"><span style="flex:none;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font:700 14px Montserrat,sans-serif;{"background:"+M+";color:#fff" if i==0 else "border:1px solid #CFC4C9;color:#6B6168"}">{"✓" if i==0 else i+1}</span><div><b class="mf" style="color:#1E1A1C">{t}</b><p class="muted" style="margin:2px 0 0;font-size:15px">{x}</p></div></li>' for i,(t,x) in enumerate([('Objednávka přijata','Právě teď.'),('Zaplaťte převodem','Údaje výše nebo QR kód. Platbu spárujeme podle variabilního symbolu.'),('Přijde PDF poukaz','Na váš e-mail, obvykle do 1 pracovního dne od připsání platby.')]))}</ol>
<div style="display:flex;gap:14px"><a href="#" class="btn2">Zpět na úvod</a></div>
</div>
<aside class="card" style="padding:28px;display:flex;flex-direction:column;gap:14px;background:#FAF6F8;border-color:#F2DCE7"><h2 style="margin:0;font-weight:300;font-size:24px">Vaše <b style="font-weight:700">objednávka</b></h2>
{''.join(f'<div style="display:flex;justify-content:space-between;gap:12px"><span>{n}<br><span class="muted" style="font-size:13px">{v}</span></span><b style="color:#1E1A1C">{p}</b></div>' for n,v,q,p in items)}
<div style="display:flex;justify-content:space-between;border-top:1px solid #E3D6DC;padding-top:14px;font:700 20px Montserrat,sans-serif;color:#1E1A1C"><span>Celkem</span><span>5 700 Kč</span></div>
<span class="muted" style="font-size:14px">Stav: čeká na platbu</span></aside>
</div></div></section><div style="height:96px"></div>'''+footer()
out['Woo-dekujeme']=('WooCommerce: Objednávka přijata (platební údaje)',b,1350)

# E-maily + PDF
def email(title, body):
    return f'''<div style="width:600px;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 10px 30px rgba(30,26,28,.1)">
<div style="background:#1E1A1C;padding:24px 32px"><img src="{LOGOW}" alt="Anna Lou" style="height:40px"></div>
<div style="height:6px;background:{M}"></div>
<div style="padding:32px;display:flex;flex-direction:column;gap:16px;font-size:15px;line-height:24px">
<h2 style="margin:0;font:300 26px/34px Montserrat,sans-serif;color:#1E1A1C">{title}</h2>{body}</div>
<div style="background:#FAF6F8;padding:20px 32px;font-size:12px;line-height:19px;color:#6B6168">Anna Lou – thajské masáže · Mírové náměstí 33, Ústí nad Labem · 725 281 398 · info@masazeusti.cz</div></div>'''
e1=email('Děkujeme za objednávku, <b style="font-weight:700">zbývá zaplatit</b>','<p style="margin:0">Dobrý den, Jano, objednávku č. 20261219 jsme přijali. Poukaz vám pošleme, jakmile dorazí platba.</p>'+'<div style="background:#FAF6F8;border-radius:6px;padding:18px 20px;display:flex;gap:20px"><div style="flex:1;display:flex;flex-direction:column;gap:6px">'+''.join(f'<div style="display:flex;justify-content:space-between"><span class="muted">{k}</span><b style="color:#1E1A1C">{v}</b></div>' for k,v in pay)+'</div><div style="width:110px;height:110px;background:repeating-conic-gradient(#1E1A1C 0 25%,#fff 0 50%) 0 0/14px 14px;border:6px solid #fff;box-sizing:border-box"></div></div>'+'<table style="width:100%;border-collapse:collapse;font-size:14px">'+''.join(f'<tr><td style="padding:8px 0;border-bottom:1px solid #EFE6EA">{n} · {v}</td><td style="padding:8px 0;border-bottom:1px solid #EFE6EA;text-align:right">{p}</td></tr>' for n,v,q,p in items)+'<tr><td style="padding:10px 0;font-weight:700">Celkem</td><td style="padding:10px 0;text-align:right;font-weight:700">5 700 Kč</td></tr></table>')
e2=email('Váš poukaz <b style="font-weight:700">je tady</b>',f'<p style="margin:0">Dobrý den, Jano, platba dorazila, děkujeme. Poukaz najdete v příloze jako PDF, připravený k vytištění nebo přeposlání.</p><div style="display:flex;gap:14px;align-items:center;border:1px solid #EFE6EA;border-radius:6px;padding:14px 16px"><span style="width:40px;height:48px;background:{M};color:#fff;border-radius:4px;display:flex;align-items:center;justify-content:center;font:700 11px Montserrat,sans-serif">PDF</span><span><b style="color:#1E1A1C">poukaz-AL-7K3P-9QXM.pdf</b><br><span class="muted" style="font-size:13px">Thajská olejová masáž 60 min · platí do 19. 6. 2027</span></span></div><p style="margin:0"><b>Jak poukaz uplatnit:</b> obdarovaný si zarezervuje termín online nebo na 725 281 398 a uvede kód poukazu.</p><a href="#" class="btn" style="align-self:flex-start">Rezervovat termín</a>')
b=f'''<section style="background:#F4F1F3;padding:56px 0 64px"><div class="w"><h1 class="t" style="font-size:36px;margin-bottom:8px">E-maily <b>obchodu</b></h1><p class="muted" style="margin:0 0 32px">Šablona WooCommerce e-mailů v barvách webu. Vlevo e-mail po objednávce (čeká na platbu), vpravo e-mail s poukazem z pluginu.</p>
<div class="g1" style="display:grid;grid-template-columns:1fr 1fr;gap:40px;justify-items:center">{e1}{e2}</div></div></section>
'''
out['Woo-emaily-pdf']=('WooCommerce: E-maily',b,900)

import json,os
os.chdir('/home/user/design/project')
for k,(t,b,h) in out.items():
    open(k+'.dc.html','w').write(page(t,b,h))
json.dump({k:(t,h) for k,(t,b,h) in out.items()},open('/home/user/design/gen/woo.json','w'),ensure_ascii=False)
print(list(out))
