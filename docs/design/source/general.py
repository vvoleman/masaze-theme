from common import *
out={}
# 1 Masáže
mas=[('Tradiční thajská masáž','Suchá masáž bez oleje, v pohodlném oblečení, které vám půjčíme. Tlak, protažení a uvolnění celého těla podle 2500 let staré tradice.','60 min 1 000 Kč · 90 min 1 500 Kč'),
('Thajská olejová masáž','Thajská technika spojená s masáží celého těla teplým olejem. Uvolní napětí i ztuhlé svaly. U nás nejoblíbenější.','60 min 1 000 Kč · 90 min 1 500 Kč'),
('Masáž zad a šíje','Intenzivní, ale šetrná masáž krku, šíje, ramen a paží. Pomáhá při bolestech hlavy a ztuhlých zádech.','30 min 600 Kč · 60 min 1 000 Kč'),
('Reflexní masáž nohou','Tlak na reflexní body chodidel a lýtek. Uleví po dni na nohou a uvolní celé tělo.','30 min 600 Kč · 60 min 1 000 Kč'),
('Indická masáž hlavy','Antistresová masáž hlavy, šíje a ramen. Často ji vyhledávají lidé s migrénou.','30 min 600 Kč · 60 min 1 000 Kč'),
('Masáž lávovými kameny','Nahřáté lávové kameny a olej prohřejí a uvolní svaly do hloubky.','60 min 1 500 Kč · 90 min 1 800 Kč'),
('Masáž těhotných','Šetrná masáž vleže na boku na polštářích, aby bylo těhotenství o něco příjemnější.','60 min 1 000 Kč · 90 min 1 500 Kč'),
('Manuální lymfodrenáž','Jemné rytmické tahy podporují odtok lymfy a pomáhají při otocích.','60 min 1 000 Kč · 90 min 1 500 Kč')]
rows=''.join(f'''<div style="display:grid;grid-template-columns:200px minmax(0,1fr) auto;gap:40px;align-items:center;padding:36px 0;border-bottom:1px solid #EFE6EA">
<div data-picture-slot style="width:200px;height:200px;border-radius:50%;background:#F2DCE7"></div>
<div style="display:flex;flex-direction:column;gap:10px"><h2 class="mf" style="margin:0;font-size:24px;line-height:32px;font-weight:600;color:{M}">{n}</h2><p style="margin:0;max-width:560px">{d}</p><span style="font-weight:600;color:#1E1A1C;font-size:15px">{p}</span></div>
<div style="display:flex;flex-direction:column;gap:10px;min-width:220px"><a href="#" class="btn">Rezervovat</a><a href="#" class="btn2">Darovat jako poukaz</a></div></div>''' for n,d,p in mas)
b=header('Masáže')+pagehero('Naše <b>masáže</b>',['Úvod','Masáže'],'Poprvé na masáži? Přijďte osprchovaní a s dobrou náladou, o zbytek se postaráme.')+f'''
<section style="padding:40px 0 0"><div class="w">
<div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px">{''.join(f'<a href="#" style="border:1px solid #E3D6DC;border-radius:999px;padding:6px 16px;font-size:14px;color:#1E1A1C;text-decoration:none;{"background:"+M+";color:#fff;border-color:"+M if i==0 else ""}">{x}</a>' for i,x in enumerate(['Všechny','Thajské','Relaxační','Pro těhotné','Párové a víkendové']))}</div>
{rows}
<div style="padding:40px 0 0">{note('<b>Párová a víkendová masáž</b>: párová pro 2 osoby současně 60 min 3 000 Kč, 90 min 4 000 Kč. Víkendová (so–ne) 60 min 1 500 Kč, 90 min 2 000 Kč. Zákazníci nad 60 let mají thajské masáže od 500 Kč.')}</div>
</div></section>'''+contact()
out['Sablona-masaze']=('Šablona: Masáže (stránka se seznamem)',b,3520)

# 2 Ceník
data=[('Tradiční thajská masáž','suchá, bez oleje','—','1 000','1 500'),('Thajská olejová masáž','nejoblíbenější','—','1 000','1 500'),('Reflexní masáž nohou','','600','1 000','—'),('Indická masáž hlavy','','600','1 000','—'),('Masáž zad a šíje','','600','1 000','—'),('Sportovní masáž','','—','1 000','1 500'),('Havajská masáž','','—','1 000','1 500'),('Manuální lymfodrenáž','','—','1 000','1 500'),('Masáž těhotných','','—','1 000','1 500'),('Masáž lávovými kameny','','—','1 500','1 800'),('Baňkování','','1 000','—','—'),('Medová masáž zad','','1 000','—','—'),('Kraniosakrální terapie','','1 500','—','—'),('Párová masáž dle výběru','2 osoby současně','—','3 000','4 000'),('Víkendová masáž','so–ne','—','1 500','2 000'),('Zákazníci nad 60 let','thajské masáže dle výběru','500','900','1 300')]
tr=''.join(f'<tr><td><span style="font-weight:600;color:#1E1A1C">{a}</span>{"<br><span class=muted style=font-size:14px>"+s+"</span>" if s else ""}</td><td class="n">{x}</td><td class="n">{y}</td><td class="n">{z}</td></tr>' for a,s,x,y,z in data)
b=header('Ceník')+pagehero('Ceník <b>masáží</b>',['Úvod','Ceník'],'Platný od října 2023. Ceny jsou v Kč za jednu masáž.')+f'''
<section style="padding:32px 0 0"><div class="w g1" style="display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:56px;align-items:start">
<div><table class="tb"><thead><tr><th>Masáž</th><th class="n">30 min</th><th class="n">60 min</th><th class="n">90 min</th></tr></thead><tbody>{tr}</tbody></table></div>
<aside style="display:flex;flex-direction:column;gap:20px;position:sticky;top:24px">
<div class="card" style="padding:28px;display:flex;flex-direction:column;gap:14px"><h3 style="margin:0;font-weight:300;font-size:24px">Storno <b style="font-weight:700">podmínky</b></h3><p style="margin:0;font-size:15px">Objednávky jsou závazné. Zrušit nebo přesunout termín můžete nejpozději <b>24 hodin předem</b>. V den masáže už to nejde a záloha nebo vstup propadá.</p></div>
<div style="background:{M};color:#fff;border-radius:8px;padding:28px;display:flex;flex-direction:column;gap:14px"><h3 style="margin:0;font-weight:300;font-size:24px">Darujte <b style="font-weight:700">masáž</b></h3><p style="margin:0;font-size:15px">Každou masáž z ceníku koupíte i jako dárkový poukaz.</p><a href="#" class="btn" style="background:#fff;color:{M}">Koupit poukaz</a></div>
<div class="card" style="padding:28px;display:flex;flex-direction:column;gap:10px"><h3 style="margin:0;font-weight:300;font-size:24px"><b style="font-weight:700">Permanentky</b></h3><p style="margin:0;font-size:15px">5 nebo 10 vstupů, přenosné, platnost 6 měsíců.</p><a href="#" style="font-weight:600">Ceník permanentek</a></div>
</aside></div></section>'''+contact()
out['Sablona-cenik']=('Šablona: Ceník',b,2126)

# 3 Obecná stránka (Kurzy)
b=header('Kurzy')+pagehero('Kurzy <b>masáže</b>',['Úvod','Kurzy masáže'],'Rekvalifikační kurz s akreditací MŠMT: Masér pro sportovní a rekondiční masáže.')+f'''
<section style="padding:32px 0 0"><div class="wn prose">
<p style="font-size:20px;line-height:32px;color:#1E1A1C">Pokud chcete získat profesionální dovednosti v oblasti masáží, přihlaste se k nám. Po kurzu a zkoušce si můžete otevřít vlastní masážní podnikání.</p>
<h2>Jak kurz <b>probíhá</b></h2>
<p>Intenzivní kurz trvá 3 týdny, minimálně 150 hodin: 70 hodin teorie a 80 hodin praxe. Učíme se od pondělí do pátku, vždy 9:00–19:00, víkendy jsou volné.</p>
<div data-picture-slot style="width:100%;aspect-ratio:16 / 9;border-radius:8px;background:#F2DCE7;margin:8px 0 26px"></div>
<h2>Podmínky <b>přijetí</b></h2>
<ul><li>Věk minimálně 18 let</li><li>Dokončené základní vzdělání</li><li>Potvrzení o zdravotní způsobilosti od lékaře</li></ul>
{note('Přihlaste se s někým a oba získáte <b>10% slevu</b> na cenu kurzu.')}
<div style="display:flex;gap:14px;margin-top:32px"><a href="#" class="btn">Zeptat se na termín</a><a href="tel:+420725281398" class="btn2">725 281 398</a></div>
</div></section>'''+contact()
out['Sablona-stranka']=('Šablona: Obecná stránka (Kurzy, Masáž až k vám, Obchodní podmínky…)',b,1983)

# 4 Kontakt
b=header('Kontakt')+pagehero('<b>Kontakt</b>',['Úvod','Kontakt'],'Najdete nás přímo na Mírovém náměstí, v 1. patře nad McDonald\'s.')+f'''
<section style="padding:32px 0 96px"><div class="w g1" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:56px;align-items:start">
<div style="display:flex;flex-direction:column;gap:28px">
<div><span class="tag">Adresa</span><p style="margin:6px 0 0;font-size:20px;line-height:30px;color:#1E1A1C">Mírové náměstí 33<br>400 01 Ústí nad Labem</p><p class="muted" style="margin:6px 0 0">1. patro nad McDonald's, zvonek „Anna Lou“</p></div>
<div><span class="tag">Telefon a e-mail</span><p style="margin:6px 0 0"><a href="tel:+420725281398" style="font:600 26px Montserrat,sans-serif;color:#1E1A1C;text-decoration:none">725 281 398</a><br><a href="mailto:info@masazeusti.cz">info@masazeusti.cz</a></p><p class="muted" style="margin:6px 0 0;font-size:14px">Objednávky telefonem ideálně ráno 8–9 h.</p></div>
<div><span class="tag">Otevírací doba</span><table style="margin-top:8px;border-collapse:collapse;font-size:16px">{''.join(f'<tr><td style="padding:4px 32px 4px 0">{d}</td><td style="font-weight:600;color:#1E1A1C">{t}</td></tr>' for d,t in [('Pondělí–pátek','9:00–19:00'),('Sobota–neděle','víkendová masáž po domluvě')])}</table></div>
<div style="display:flex;gap:14px"><a href="#" class="btn">Rezervovat online</a><a href="#" class="btn2">Navigovat</a></div>
<div class="muted" style="font-size:14px;border-top:1px solid #EFE6EA;padding-top:18px">Provozovatel: [jméno], IČO [číslo], [sídlo]</div>
</div>
<div style="display:flex;flex-direction:column;gap:16px"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:8px;background:#F2DCE7;display:flex;align-items:center;justify-content:center;color:#9A9095;font-size:14px">Mapa (statický obrázek, po kliknutí Google Mapy)</div>
<div class="g1" style="display:grid;grid-template-columns:1fr 1fr;gap:16px"><div data-picture-slot style="aspect-ratio:4 / 3;border-radius:8px;background:#F2DCE7"></div><div data-picture-slot style="aspect-ratio:4 / 3;border-radius:8px;background:#F2DCE7"></div></div></div>
</div></section>'''+footer()
out['Sablona-kontakt']=('Šablona: Kontakt',b,1340)

# 5 Novinky archiv
posts=[('Kraniosakrální terapie','6. března 2022','Tato terapie je nyní dostupná i u nás. Je jemná a přesto velmi účinná.'),('Vánoční poukazy','1. prosince 2026','Poukaz pod stromeček stihnete objednat do [datum]. Přijde e-mailem jako PDF.'),('Konečně otevřeno!','3. května 2021','Po dlouhé pauze vás srdečně vítáme zpět v salonu.'),('Vánoční soutěž','6. prosince 2020','Vyhrajte dárkový poukaz v celkové hodnotě 3 500 Kč.'),('Nová masérka v týmu','[datum]','Představujeme [jméno], která se specializuje na [masáž].'),('Masáž lávovými kameny','[datum]','Proč je masáž kameny v zimě nejlepší volbou.')]
cards=''.join(f'''<a href="#" style="display:flex;flex-direction:column;gap:12px;text-decoration:none;color:#3A3337"><div data-picture-slot style="aspect-ratio:3 / 2;border-radius:8px;background:#F2DCE7"></div><span style="font-size:13px;font-weight:700" class="muted">{d}</span><span class="mf" style="font-size:22px;line-height:30px;font-weight:600;color:{M}">{t}</span><span class="muted" style="font-size:15px;line-height:24px">{x}</span></a>''' for t,d,x in posts)
b=header()+pagehero('Nejnovější <b>příspěvky</b>',['Úvod','Novinky'])+f'''
<section style="padding:32px 0 0"><div class="w"><div class="g1" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:48px 40px">{cards}</div>
<nav aria-label="Stránkování" style="display:flex;justify-content:center;gap:8px;margin-top:56px;font-family:Montserrat,sans-serif">{''.join(f'<a href="#" style="width:44px;height:44px;border-radius:6px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-weight:600;{"background:"+M+";color:#fff" if i==0 else "border:1px solid #E3D6DC;color:#1E1A1C"}">{x}</a>' for i,x in enumerate(['1','2','→']))}</nav>
</div></section>'''+contact()
out['Sablona-novinky']=('Šablona: Novinky (archiv příspěvků)',b,1950)

# 6 Příspěvek
b=header()+pagehero('Kraniosakrální <b>terapie</b>',['Úvod','Novinky','Kraniosakrální terapie'],'6. března 2022')+f'''
<section style="padding:32px 0 0"><div class="wn prose">
<p style="font-size:20px;line-height:32px;color:#1E1A1C">Tato terapie je nyní dostupná i u nás. Kraniosakrální terapie je jemná a přesto velmi účinná metoda práce s tělem.</p>
<div data-picture-slot style="width:100%;aspect-ratio:16 / 9;border-radius:8px;background:#F2DCE7;margin:8px 0 26px"></div>
<h2>Pro koho je <b>vhodná</b></h2><p>[Text příspěvku. Odstavce, nadpisy, obrázky a seznamy z editoru se zobrazí v tomto úzkém sloupci, aby se dobře četly.]</p>
<p>Cena 30 minut je <b>1 500 Kč</b>. Termín si rezervujte online nebo telefonem.</p>
<div style="display:flex;gap:14px;margin:28px 0 0"><a href="#" class="btn">Rezervovat termín</a><a href="#" class="btn2">Darovat jako poukaz</a></div>
<div style="display:flex;justify-content:space-between;gap:20px;border-top:1px solid #EFE6EA;margin-top:48px;padding-top:24px;font-family:Montserrat,sans-serif;font-size:15px"><a href="#" style="text-decoration:none">← Konečně otevřeno!</a><a href="#" style="text-decoration:none">Vánoční poukazy →</a></div>
</div></section>'''+contact()
out['Sablona-prispevek']=('Šablona: Příspěvek',b,1985)

# 7 404
links=[('Masáže','Co u nás nabízíme a pro koho je která masáž.'),('Ceník','Ceny za 30, 60 a 90 minut a storno podmínky.'),('Dárkové poukazy','Masáž jako dárek, poukaz přijde e-mailem.'),('Kontakt','Mírové náměstí 33, 725 281 398.')]
cards=''.join(f'''<a href="#" class="card" style="padding:24px;display:flex;flex-direction:column;gap:6px;text-decoration:none;color:#3A3337"><span class="mf" style="font-size:20px;font-weight:600;color:#1E1A1C;display:flex;justify-content:space-between">{t}<span style="color:{M}">→</span></span><span class="muted" style="font-size:15px;line-height:23px">{x}</span></a>''' for t,x in links)
b=header()+f'''<section style="position:relative;background:linear-gradient(115deg,#1E1A1C 0%,#3B2230 55%,#6B2A4E 100%);color:#fff;overflow:hidden">
<div style="position:absolute;right:-120px;top:-160px;width:620px;height:620px;border-radius:50%;background:radial-gradient(circle,rgba(222,37,136,.35),rgba(222,37,136,0) 70%)"></div>
<div class="w" style="position:relative;padding-top:96px;padding-bottom:150px;display:flex;flex-direction:column;gap:16px;max-width:1160px">
<span class="tag" style="color:#F38BC0">Chyba 404</span>
<h1 style="margin:0;font-weight:300;font-size:56px;line-height:64px;letter-spacing:-0.02em;max-width:760px">Tahle stránka si dala <b style="font-weight:700">pauzu</b></h1>
<p style="margin:0;font-size:18px;line-height:29px;color:rgba(255,255,255,.8);max-width:560px">Stránku, kterou hledáte, jsme nenašli. Možná se přesunula při úpravě webu. Zkuste některý z odkazů níže, nebo nám zavolejte.</p>
<div style="display:flex;gap:14px;margin-top:12px"><a href="#" class="btn">Zpět na úvod</a><a href="tel:+420725281398" class="btn2" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.6)">725 281 398</a></div>
</div>{ARC.replace('height:90px','height:70px')}</section>
<section style="padding:40px 0 0"><div class="w"><h2 class="t" style="font-size:28px;line-height:36px;margin-bottom:24px">Kam <b>dál</b></h2>
<div class="g1" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px">{cards}</div></div></section>'''+contact()
out['Sablona-404']=('Šablona: 404',b,1480)

import json,os
os.chdir('/home/user/design/project')
for k,(t,b,h) in out.items():
    open(k+'.dc.html','w').write(page(t,b,h))
json.dump({k:(t,h) for k,(t,b,h) in out.items()},open('/home/user/design/gen/general.json','w'),ensure_ascii=False)
print(list(out))
