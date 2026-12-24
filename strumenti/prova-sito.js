#!/usr/bin/env node
/*
 * Prova automatica del sito nel browser (Chromium con Playwright), da lanciare su staging o in locale.
 *
 * Uso:   node strumenti/prova-sito.js https://staging.esempio.it/ [--invia]
 *
 * Cosa controlla, su desktop (1440 px) e su telefono (390 px):
 *  - ogni pagina collegata da menu e piè di pagina, più una ricerca e un indirizzo inesistente (404);
 *  - nessun errore JavaScript e nessuna violazione della Content Security Policy;
 *  - nessuno scorrimento orizzontale, un solo titolo h1, nessun id ripetuto, nessuna immagine senza testo alternativo;
 *  - dati strutturati validi e immagine dell'anteprima social raggiungibile;
 *  - accessibilità con axe-core, se installato (npm install --prefix strumenti axe-core);
 *  - home: menu del telefono, test "Quali adempimenti ti riguardano?", controlli del modulo contatti.
 * Con --invia spedisce anche una richiesta vera dal modulo: usarlo solo su staging, dove le email
 * vanno a IGEA_MAIL_STAGING. Il sito accetta al massimo 5 invii l'ora dallo stesso indirizzo.
 *
 * Esce con il numero di errori (0 = tutto bene). Non modifica nulla sul sito, salvo con --invia.
 */
'use strict';
const path = require('path');
const fs = require('fs');

function carica(nome, alternative) {
	for (const p of [nome, ...alternative]) {
		try { return require(p); } catch (e) { /* prova la successiva */ }
	}
	return null;
}
let radiceGlobale = '';
try { radiceGlobale = require('child_process').execFileSync('npm', ['root', '-g'], { stdio: ['ignore', 'pipe', 'ignore'] }).toString().trim(); } catch (e) { /* npm assente */ }
const playwright = carica('playwright', [path.join(__dirname, 'node_modules', 'playwright'), radiceGlobale && path.join(radiceGlobale, 'playwright')].filter(Boolean));
if (!playwright) {
	console.error('Serve Playwright: npm install --prefix strumenti playwright && npx --prefix strumenti playwright install chromium');
	process.exit(2);
}
const fileAxe = [path.join(__dirname, 'node_modules', 'axe-core', 'axe.min.js')].find(f => fs.existsSync(f));

const argomenti = process.argv.slice(2);
const base = (argomenti.find(a => /^https?:\/\//.test(a)) || '').replace(/\/+$/, '');
const invia = argomenti.includes('--invia');
if (!base) {
	console.error('Uso: node strumenti/prova-sito.js https://indirizzo-del-sito/ [--invia]');
	process.exit(2);
}

let errori = 0, avvisi = 0;
const ko = (m) => { errori++; console.log('ERRORE  ' + m); };
const avviso = (m) => { avvisi++; console.log('AVVISO  ' + m); };
const ok = (m) => console.log('OK      ' + m);

async function pagineDaProvare(page) {
	await page.goto(base + '/', { waitUntil: 'load' });
	const link = await page.evaluate((origine) => [...document.querySelectorAll('header a[href], footer a[href], nav a[href]')]
		.map(a => a.href).filter(h => h.startsWith(origine) && !/\/wp-(admin|login)|\.(pdf|docx?|xlsx?|zip|jpe?g|png|webp)(\?|$)/i.test(h)), base);
	const visti = new Set(['/']);
	for (const h of link) {
		const u = new URL(h);
		visti.add(u.pathname + u.search);
	}
	const elenco = [...visti].slice(0, 30).map(p => ({ p, stato: 200 }));
	elenco.push({ p: '/?s=sicurezza', stato: 200 });
	elenco.push({ p: '/pagina-inesistente-prova-' + Date.now() + '/', stato: 404 });
	return elenco;
}

async function provaPagina(ctx, voce, schermo) {
	const page = await ctx.newPage();
	const problemi = [];
	let conAxe = false; // axe-core entra come script in linea: le segnalazioni CSP successive sono sue
	page.on('pageerror', e => problemi.push('errore JavaScript: ' + e.message));
	page.on('console', m => {
		const t = m.text();
		if (/Content Security Policy/i.test(t)) { if (!conAxe) problemi.push('CSP: ' + t.slice(0, 160)); }
		else if (m.type() === 'error' && !/Failed to load resource/.test(t)) problemi.push('console: ' + t.slice(0, 160));
	});
	const risposta = await page.goto(base + voce.p, { waitUntil: 'load' });
	const stato = risposta ? risposta.status() : 0;
	if (stato !== voce.stato) problemi.push(`stato HTTP ${stato}, atteso ${voce.stato}`);
	await page.waitForTimeout(150);
	const dati = await page.evaluate(() => ({
		largo: document.documentElement.scrollWidth - window.innerWidth,
		h1: document.querySelectorAll('h1').length,
		idDoppi: [...new Set([...document.querySelectorAll('[id]')].map(e => e.id).filter((x, i, t) => t.indexOf(x) !== i))].slice(0, 5),
		senzaAlt: [...document.images].filter(i => !i.hasAttribute('alt')).map(i => i.currentSrc || i.src).slice(0, 3),
		lingua: document.documentElement.lang,
		// Elementi che escono dal bordo destro: tabelle, schede, percorso e pulsanti del menu.
		fuori: [...document.querySelectorAll('.tabella, .schede, .percorso, .altre-news, #testata .btn-testata, #menu-btn')]
			.filter(e => e.getClientRects().length && e.getBoundingClientRect().right > window.innerWidth + 1).map(e => e.className).slice(0, 3),
		descrizione: (document.querySelector('meta[name="description"]') || {}).content,
	}));
	if (schermo === 'desktop' && voce.stato === 200) {
		// Dati strutturati leggibili e immagine dell'anteprima social raggiungibile.
		const meta = await page.evaluate(() => ({
			ld: [...document.querySelectorAll('script[type="application/ld+json"]')].map(x => { try { JSON.parse(x.textContent); return ''; } catch (e) { return x.textContent.slice(0, 60); } }).filter(Boolean),
			img: (document.querySelector('meta[property="og:image"]') || {}).content || '',
		}));
		meta.ld.forEach(x => problemi.push('dati strutturati non validi: ' + x));
		if (meta.img) {
			const r = await page.request.get(meta.img).catch(() => null);
			if (!r || r.status() !== 200 || !/^image\//.test(r.headers()['content-type'] || '')) problemi.push('immagine di anteprima non raggiungibile: ' + meta.img);
		}
	}
	if (dati.largo > 1) problemi.push(`scorrimento orizzontale di ${dati.largo} px`);
	if (dati.fuori.length) problemi.push('elementi più larghi dello schermo: ' + dati.fuori.join(', '));
	if (dati.descrizione !== undefined && (dati.descrizione.trim() === '' || dati.descrizione.length > 160)) problemi.push(`descrizione per i motori di ricerca vuota o troppo lunga (${dati.descrizione.length} caratteri)`);
	if (dati.h1 !== 1) problemi.push(`titoli h1: ${dati.h1} (deve essercene uno)`);
	if (dati.idDoppi.length) problemi.push('id ripetuti: ' + dati.idDoppi.join(', '));
	if (dati.senzaAlt.length) problemi.push('immagini senza alt: ' + dati.senzaAlt.join(', '));
	if (schermo === 'desktop' && !/^it\b/i.test(dati.lingua)) avviso(`${voce.p}: lingua della pagina "${dati.lingua}" (in produzione deve essere italiano)`);
	if (fileAxe) {
		conAxe = true;
		await page.addScriptTag({ path: fileAxe });
		const r = await page.evaluate(async () => (await window.axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] } })).violations
			.map(v => ({ id: v.id, impatto: v.impact, n: v.nodes.length, dove: v.nodes[0] && v.nodes[0].target.join(' ') })));
		for (const v of r) {
			const testo = `${voce.p} [${schermo}] accessibilità ${v.id} (${v.n}): ${v.dove}`;
			if (v.impatto === 'serious' || v.impatto === 'critical') problemi.push(testo.replace(`${voce.p} [${schermo}] `, ''));
			else avviso(testo);
		}
	}
	await page.close();
	if (problemi.length) problemi.forEach(x => ko(`${voce.p} [${schermo}] ${x}`));
	return problemi.length === 0;
}

async function provaHome(browser) {
	const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, hasTouch: true, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	await page.goto(base + '/', { waitUntil: 'load' });

	// Menu del telefono: si apre, il fuoco va alla prima voce, Esc lo chiude e riporta il fuoco al pulsante.
	const btn = page.locator('#menu-btn');
	if (await btn.isVisible()) {
		await btn.click();
		const aperto = await page.evaluate(() => document.getElementById('menu-btn').getAttribute('aria-expanded') === 'true' && document.getElementById('menu').contains(document.activeElement));
		await page.keyboard.press('Escape');
		const chiuso = await page.evaluate(() => document.getElementById('menu-btn').getAttribute('aria-expanded') === 'false' && document.activeElement.id === 'menu-btn');
		aperto && chiuso ? ok('menu del telefono: apertura, fuoco ed Esc') : ko('menu del telefono: apertura o chiusura non corrette');
	} else {
		avviso('pulsante del menu non visibile a 390 px');
	}

	// Il preventivo resta in testata anche dopo la hero, senza sovrapporsi al pulsante del menu.
	await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight / 2));
	const testata = await page.evaluate(() => {
		const p = document.querySelector('#testata .btn-testata'), m = document.getElementById('menu-btn');
		if (!p || !m) return null;
		const a = p.getBoundingClientRect(), b = m.getBoundingClientRect();
		return { visibile: a.width > 0 && a.top >= 0 && a.bottom <= window.innerHeight, sovrapposti: !(a.right <= b.left || b.right <= a.left), dentro: a.right <= window.innerWidth && b.right <= window.innerWidth };
	});
	testata && testata.visibile && !testata.sovrapposti && testata.dentro ? ok('telefono: pulsante del preventivo in testata a metà pagina') : ko(`telefono: pulsante del preventivo in testata ${JSON.stringify(testata)}`);
	await page.evaluate(() => window.scrollTo(0, 0));

	// Il disegno della dea arriva dal file SVG quando la sezione si avvicina, e deve essere un vero SVG.
	if (await page.locator('.dea').count()) {
		await page.locator('.dea').scrollIntoViewIfNeeded();
		await page.waitForFunction(() => document.getElementById('dea-svg'), null, { timeout: 5000 }).catch(() => {});
		const dea = await page.evaluate(() => { const s = document.getElementById('dea-svg'); return s ? (s instanceof SVGSVGElement && s.getBoundingClientRect().height > 100) : false; });
		dea ? ok('disegno della dea caricato dal file') : ko('disegno della dea non caricato o non visibile');
		await page.evaluate(() => window.scrollTo(0, 0));
	}

	// Test degli adempimenti: lavoratori sì, da 1 a 15, alimenti, nessun adempimento già presente.
	if (await page.locator('#test').count()) {
		const scegli = async (sel) => { await page.locator(sel).check(); await page.locator('#test-avanti').click(); };
		await page.locator('#test-avanti').click();
		const erroreVuoto = (await page.locator('#test-errore').textContent() || '').trim();
		await scegli('input[name="lavoratori"][value="si"]');
		await scegli('input[name="quante"][value="1-15"]');
		await scegli('input[name="attivita"][value="alimenti"]');
		await page.locator('#test-avanti').click();
		const voci = await page.locator('#esiti li').count();
		erroreVuoto && voci >= 6 ? ok(`test degli adempimenti: ${voci} voci nel risultato`) : ko(`test degli adempimenti: errore senza risposta "${erroreVuoto}", voci ${voci}`);
		if (await page.locator('#modulo').count()) {
			await page.locator('#test-invia').click();
			await page.waitForTimeout(200);
			const pre = await page.evaluate(() => ({ area: document.getElementById('area').value, msg: document.getElementById('messaggio').value, fuoco: document.activeElement.id, nota: (document.getElementById('nota-test') || {}).textContent || '', nome: document.getElementById('nome').getBoundingClientRect().top }));
			pre.area === 'sicurezza' && pre.msg.includes('HACCP') ? ok('il risultato del test precompila il modulo') : ko(`precompilazione del modulo: area "${pre.area}"`);
			pre.fuoco === 'nome' && pre.nota.trim() && pre.nome > 0 && pre.nome < 844 ? ok('dopo il test: modulo in vista, nota di stato e fuoco sul nome') : ko(`dopo il test: fuoco "${pre.fuoco}", nota "${pre.nota}", campo nome a ${Math.round(pre.nome)} px`);
		}
	}
	// Domanda 4 con la prima casella nascosta (senza lavoratori, solo alimenti): il fuoco va sulla prima visibile.
	if (await page.locator('#test').count()) {
		await page.locator('#test-rifai').click();
		await page.locator('input[name="lavoratori"][value="no"]').check();
		await page.locator('#test-avanti').click();
		await page.locator('input[name="attivita"][value="alimenti"]').check();
		await page.locator('#test-avanti').click();
		const f4 = await page.evaluate(() => { const a = document.activeElement; return a && a.name === 'gia' ? a.value : (a && (a.id || a.tagName)); });
		f4 === 'haccp' ? ok('test: alla domanda 4 il fuoco va sulla prima risposta visibile') : ko(`test: alla domanda 4 il fuoco è su "${f4}"`);
	}
	await ctx.close();

	// Menu aperto su schermo basso (telefono in orizzontale): l'ultima voce si raggiunge scorrendo il menu.
	const ctx2 = await browser.newContext({ viewport: { width: 740, height: 360 }, hasTouch: true, reducedMotion: 'reduce' });
	const p2 = await ctx2.newPage();
	await p2.goto(base + '/', { waitUntil: 'load' });
	if (await p2.locator('#menu-btn').isVisible()) {
		await p2.locator('#menu-btn').click();
		const ultima = p2.locator('#menu a').last();
		await ultima.scrollIntoViewIfNeeded();
		const r = await ultima.evaluate(e => { const b = e.getBoundingClientRect(); return { top: b.top, bottom: b.bottom, h: window.innerHeight }; });
		r.top >= 0 && r.bottom <= r.h ? ok('menu su schermo basso: l\'ultima voce si raggiunge') : ko(`menu su schermo basso: ultima voce fuori schermo (${Math.round(r.bottom)} px su ${r.h})`);
	}
	await ctx2.close();
}

// Formazione: tabella breve in home, tabella completa e pagina sull'Accordo 2025 se esiste.
async function provaFormazione(browser) {
	const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 }, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	await page.goto(base + '/', { waitUntil: 'load' });
	const home = await page.evaluate(() => ({ righe: document.querySelectorAll('#formazione .tabella tbody tr').length, colonne: document.querySelectorAll('#formazione .tabella thead th').length, accordo: (document.querySelector('#formazione a[href*="accordo"]') || {}).href || '' }));
	if (home.righe) home.colonne === 4 && home.righe <= 6 ? ok(`home: tabella della formazione breve (${home.righe} righe, 4 colonne)`) : ko(`home: tabella della formazione ${home.righe} righe, ${home.colonne} colonne`);
	if (home.accordo) {
		await page.goto(home.accordo, { waitUntil: 'load' });
		const a = await page.evaluate(() => ({ h1: (document.querySelector('h1') || {}).textContent || '', righe: document.querySelectorAll('.accordo .tabella tbody tr').length, btn: (() => { const b = document.querySelector('.accordo a.btn-pieno'); if (!b) return ''; const s = getComputedStyle(b); return s.color + '|' + s.backgroundColor; })() }));
		/Accordo/.test(a.h1) && a.righe >= 10 && a.btn && a.btn.split('|')[0] !== a.btn.split('|')[1] ? ok(`pagina sull'Accordo 2025: testo, tabella completa (${a.righe} righe) e pulsante leggibile`) : ko(`pagina sull'Accordo 2025: ${JSON.stringify(a)}`);
	} else {
		avviso('pagina "Accordo Stato-Regioni 2025" non collegata: link non mostrato in home');
	}
	await ctx.close();
}

// Elementi interattivi della home: servizi, azienda da accendere, scadenza dei corsi. Con il tocco e con la tastiera.
async function provaInterattivi(browser) {
	const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	await page.goto(base + '/', { waitUntil: 'load' });
	if (!(await page.locator('#fis').count())) { avviso('elementi interattivi non presenti in home'); await ctx.close(); return; }

	// Servizi: quattro titoli sempre visibili, una sola area aperta, link raggiungibile.
	const terza = page.locator('.fis-voce').nth(2);
	await terza.scrollIntoViewIfNeeded();
	await terza.tap({ position: { x: 24, y: 24 } });
	await page.locator('.fis-voce h3 button').nth(3).focus();
	const dopoTocco = await page.evaluate(() => [...document.querySelectorAll('.fis-voce')].map(v => v.classList.contains('on')).join());
	await page.keyboard.press('Enter');
	const fis = await page.evaluate(() => ({ stati: [...document.querySelectorAll('.fis-voce h3 button')].map(b => b.getAttribute('aria-expanded')).join(), link: [...document.querySelectorAll('.fis-corpo a')].filter(a => a.getClientRects().length).length }));
	dopoTocco === 'false,false,true,false' && fis.stati === 'false,false,false,true' && fis.link === 1 ? ok('servizi: una sola area aperta, con il tocco e con la tastiera') : ko(`servizi: ${dopoTocco} poi ${JSON.stringify(fis)}`);

	// Azienda: gli ambienti si accendono e si spengono, il test e il modulo ricevono la scelta.
	await page.locator('.stanza[data-ambiente="cucina"] text').tap();
	await page.locator('.stanza[data-ambiente="ufficio"] text').tap();
	await page.locator('.stanza[data-ambiente="ufficio"] text').tap();
	await page.locator('.stanza[data-ambiente="officina"]').focus();
	await page.keyboard.press('Space');
	const az = await page.evaluate(() => ({ accese: [...document.querySelectorAll('.stanza[aria-pressed="true"]')].map(s => s.dataset.ambiente).join(), aree: [...document.querySelectorAll('.az-aree li.on')].map(l => l.dataset.areaAz).join(), voce: [...document.querySelectorAll('.az-voce')].filter(v => v.getClientRects().length).map(v => v.dataset.voce).join() }));
	az.accese === 'cucina,officina' && az.aree === 'sicurezza,ambiente,alimenti' && az.voce === 'officina' ? ok('azienda: ambienti accesi e aree corrette, con il tocco e con la tastiera') : ko(`azienda: ${JSON.stringify(az)}`);
	await page.locator('#az-test').click();
	const test = await page.evaluate(() => [...document.querySelectorAll('#test input[name="attivita"]:checked')].map(i => i.value).join());
	test === 'alimenti,agenti' ? ok('azienda: il test riceve gli ambienti accesi') : ko(`azienda: risposte del test "${test}"`);

	// Scadenza: periodicità semplice, regola transitoria dei preposti, menu e cursore allineati.
	const oggi = new Date();
	const mese = (a, m) => new Date(a, m, 1).toLocaleDateString('it-IT', { month: 'long', year: 'numeric' });
	const data = () => page.locator('#scad-data').textContent();
	const figura = f => page.locator(`input[name="scad-figura"][value="${f}"]`).check({ force: true });
	const anno = oggi.getFullYear() - 1;
	await figura('Addetti al primo soccorso');
	await page.selectOption('#scad-anno', String(anno));
	await page.selectOption('#scad-mese', '2');
	const semplice = await data();
	await page.locator('#scad-cursore').focus();
	await page.keyboard.press('ArrowRight');
	const conCursore = await data();
	const menu = await page.locator('#scad-mese').inputValue();
	semplice === mese(anno + 3, 2) && conCursore === mese(anno + 3, 3) && menu === '3' ? ok('scadenza: tre anni per il primo soccorso, menu e cursore allineati') : ko(`scadenza: ${semplice}, ${conCursore}, mese ${menu}`);
	const anni = await page.evaluate(() => [...document.querySelectorAll('#scad-anno option')].map(o => o.value));
	if (anni.includes('2022') && anni.includes('2024')) {
		await figura('Preposti');
		await page.selectOption('#scad-anno', '2022');
		const prima = await data();
		await page.selectOption('#scad-anno', '2024');
		const dopo = await data();
		await figura('Datore di lavoro');
		const datore = await data();
		prima === 'maggio 2026' && dopo === 'maggio 2027' && datore === 'maggio 2027' ? ok('scadenza: regole transitorie di preposti e datori di lavoro') : ko(`scadenza, regole transitorie: ${prima}, ${dopo}, ${datore}`);
	}

	// Nel modulo ogni strumento aggiunge il suo testo senza cancellare quello scritto a mano.
	if (await page.locator('#messaggio').count()) {
		await page.fill('#messaggio', 'Scritto a mano.');
		await page.locator('#scad-invia').click();
		await page.locator('#az-invia').click();
		await page.locator('#az-invia').click();
		const m = await page.evaluate(() => ({ testo: document.getElementById('messaggio').value, area: document.getElementById('area').value, fuoco: document.activeElement.id }));
		/^Scritto a mano\./.test(m.testo) && m.testo.split('Nella mia azienda').length === 2 && /Scadenza calcolata/.test(m.testo) && m.area === 'sicurezza' && m.fuoco === 'nome' ? ok('azienda e scadenza: scelte nel modulo, testo scritto a mano conservato') : ko(`modulo precompilato: ${JSON.stringify(m)}`);
	}
	await ctx.close();
}

async function provaModulo(browser) {
	const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 }, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	await page.goto(base + '/', { waitUntil: 'load' });
	let url = await page.evaluate(() => { const a = [...document.querySelectorAll('a[href*="contatti"]')].find(x => !x.hash || x.pathname !== location.pathname); return a ? a.href.split('#')[0] : ''; });
	if (!url) url = base + '/contatti/';
	await page.goto(url, { waitUntil: 'load' });
	if (!(await page.locator('#modulo').count())) { ko('modulo contatti non trovato in ' + url); await ctx.close(); return; }

	// Invio vuoto: tre errori, fuoco sul primo campo, nessun invio al server.
	await page.locator('#modulo button[type="submit"]').click();
	const vuoto = await page.evaluate(() => ({ errori: document.querySelectorAll('#modulo .errore').length, fuoco: document.activeElement.id, url: location.href }));
	vuoto.errori === 3 && vuoto.fuoco === 'nome' && vuoto.url.split('#')[0] === url.split('#')[0] ? ok('modulo: controlli nel browser') : ko(`modulo: errori ${vuoto.errori}, fuoco su "${vuoto.fuoco}"`);
	await page.fill('#nome', 'Prova automatica');
	await page.fill('#email', 'prova@example.com');
	await page.check('#privacy');
	const rimasti = await page.locator('#modulo .errore').count();
	rimasti === 0 ? ok('modulo: gli errori spariscono quando i campi sono corretti') : ko(`modulo: ${rimasti} errori rimasti dopo la correzione`);

	if (invia) {
		await page.fill('#messaggio', 'Messaggio di prova inviato da strumenti/prova-sito.js. Ignorare.');
		await page.waitForTimeout(4500); // il server scarta gli invii fatti entro 4 secondi dal caricamento
		await Promise.all([page.waitForNavigation({ waitUntil: 'load' }), page.locator('#modulo button[type="submit"]').click()]);
		await page.waitForTimeout(300);
		const esito = await page.evaluate(() => ({ url: location.href, fuoco: document.activeElement && document.activeElement.id, testo: (document.getElementById('esito-modulo') || {}).textContent || '' }));
		/inviato=1/.test(esito.url) && esito.fuoco === 'esito-modulo' ? ok('modulo: invio vero riuscito, conferma con il fuoco') : ko(`modulo: invio non riuscito (${esito.url}) ${esito.testo.trim().slice(0, 120)}`);
	}
	await ctx.close();
}

(async () => {
	const browser = await playwright.chromium.launch();
	console.log(`Prova di ${base}${fileAxe ? '' : ' (axe-core non installato: controllo di accessibilità saltato)'}`);
	const esplora = await browser.newPage();
	const elenco = await pagineDaProvare(esplora);
	await esplora.close();
	await Promise.all([['desktop', { width: 1440, height: 900 }], ['telefono', { width: 390, height: 844 }]].map(async ([schermo, viewport]) => {
		const ctx = await browser.newContext({ viewport, reducedMotion: 'reduce' });
		let buone = 0;
		for (const voce of elenco) if (await provaPagina(ctx, voce, schermo)) buone++;
		ok(`${schermo}: ${buone} pagine su ${elenco.length} senza problemi`);
		await ctx.close();
	}));
	await provaHome(browser);
	await provaFormazione(browser);
	await provaInterattivi(browser);
	await provaModulo(browser);
	await browser.close();
	console.log(errori ? `Errori: ${errori}, avvisi: ${avvisi}` : `Tutto bene (avvisi: ${avvisi}).`);
	process.exit(Math.min(errori, 100));
})().catch(e => { console.error(e); process.exit(2); });
