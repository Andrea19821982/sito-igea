# Novità del tema IGEA

## 0.6.1, 28 dicembre 2026

Dopo il controllo di sicurezza in 14 punti del 28 dicembre: l'unico punto esposto era il login senza limite di tentativi.

- **Limite ai tentativi di accesso** (`mu-plugins/igea-sicurezza.php`): 5 accessi sbagliati in 15 minuti dallo stesso IP bloccano quell'IP per 15 minuti, anche con la password giusta; dal quarto blocco nelle 24 ore, per 24 ore. Vale anche per le password per le applicazioni della REST API. Il messaggio non dice più se il nome utente esiste.
- **Content Security Policy**: provata in forma definitiva sul sito locale, su 13 pagine, telefono e desktop, con un invio vero del modulo: nessun blocco. Resta da provare in staging con i plugin attivi prima di definire `IGEA_CSP_ATTIVA`.
- **Guida** (`docs/installazione.md`, passo 7): prova del limite, CDN e proxy, doppia verifica per gli amministratori, registrazione libera spenta.

## 0.6.0, 24 dicembre 2026

Grafica più interattiva, dopo una ricerca sul web (`revisione/ricerca-interattivita-2026-12-24.md` nei file del progetto). Gli elementi rispondono al visitatore e lo portano al modulo con la richiesta già scritta. Nessuna libreria aggiunta.

- **"Accendi la tua azienda"** (nuova sezione della home, `template-parts/home/azienda.php`): un edificio con sette ambienti. Chi li tocca vede cosa va tenuto d'occhio e quali aree servono; può proseguire con il test, che riceve la scelta, o con il preventivo. Testi in `inc/ambienti.php`.
- **"Quando scade il corso?"** (`template-parts/formazione-scadenza.php`, home e pagina Formazione): figura, mese e anno dell'ultimo corso, e si vede entro quando aggiornarlo. Cursore e menu sono allineati, così si usa anche senza trascinare. Per i preposti applica la regola transitoria (maggio 2026 o maggio 2027). Non salva e non invia nulla.
- **Servizi**: quattro foto affiancate che si aprono, in verticale sul telefono. Sostituiscono lo scorrimento orizzontale, che cambiava direzione alla rotella e nascondeva le aree; tolto anche il pannello blu con l'invito.
- **Una sola fonte per la formazione**: tabella e calcolo leggono `inc/formazione.php`.
- **Modulo**: ogni strumento sostituisce solo il proprio testo; quello scritto a mano resta.
- **Pagina sull'Accordo 2025**: aggiunte le scadenze transitorie dei preposti.
- **Accessibilità**: tutto si usa con tocco e tastiera; senza JavaScript i testi restano leggibili; movimenti spenti con "Pausa animazioni" o "riduci movimento".
- **Prove automatiche**: controlli sugli elementi interattivi e sugli id ripetuti.

## 0.5.4, 23 dicembre 2026

Controllo legale del sito (rapporto in `revisione/controllo-legale-2026-12-23.md` nei file del progetto).

- **Dati societari obbligatori (art. 2250 c.c.)**: nuovi campi in Personalizza > Dati aziendali per ufficio e numero del Registro delle imprese e per l'unico socio; il capitale è quello versato. Compaiono nel piè di pagina; in staging un segnaposto se mancano.
- **Salute del sito**: se mancano sede, registro, capitale o unico socio il controllo dei dati aziendali diventa critico.
- **Pagina sull'Accordo 2025**: avvertenza finale con la data di aggiornamento; le informazioni non sostituiscono il testo ufficiale né una consulenza.

## 0.5.3, 23 dicembre 2026

Ritocchi grafici approvati da Andrea dopo l'anteprima prima e dopo, più sei ritocchi di stile e animazione. Palette e caratteri invariati.

- **Grafica**
  - Tolti gli occhielli che ripetevano il titolo (Servizi, Formazione, Contatti); titoli di sezione a peso 700 invece di 800.
  - Formazione a tutta larghezza: testo su due colonne, tabella sotto.
  - Telefono, prima schermata: scritta in alto su una riga, niente sfera di punti, niente "Pausa animazioni" (resta nel piè di pagina), altezza naturale.
  - Metodo: i titoli dei passi non partono più grigi.
  - Piè di pagina senza la grande scritta "IGEA" a contorno.
  - Menu del telefono con fondo pieno, velo sulla pagina e dissolvenza.
- **Animazioni** (tutte spente con "Pausa animazioni" o con "riduci movimento" del sistema)
  - Passaggio tra le pagine in dissolvenza, con il titolo che si sposta al suo posto (View Transitions; chi non le supporta apre la pagina normalmente).
  - Testata che si riduce scorrendo; sul telefono si nasconde scendendo e torna risalendo.
  - Schede dei servizi: al passaggio del mouse la foto si avvicina e la freccia avanza.
  - Un solo ritmo: stessa curva e due durate (`--curva`, `--veloce`, `--lento`) per comparse, pulsanti, link e campi.
  - Modulo: etichetta del campo attivo evidenziata, conferma d'invio che compare con la spunta.
  - Metodo: dove il browser lo supporta, linea e passi seguono lo scorrimento in CSS (`animation-timeline`), senza JavaScript.
- Logo in SVG rinviato: serve il file vettoriale del logo (IGEA_LOGOTYPE.eps), non presente nel progetto.

## 0.5.2, 23 dicembre 2026

Formazione aggiornata all'Accordo Stato-Regioni n. 59/CSR del 17 aprile 2025, dopo una ricerca sul web (`revisione/ricerca-web-2026-12-23.md` nei file del progetto). Tutte le cifre restano marcate DA VALIDARE fino al controllo di un tecnico IGEA.

- **Tabella della formazione**: quattro colonne (figura, corso, aggiornamento, riferimento) con le ore. Nuove righe: datore di lavoro (16 ore, nuovo obbligo), datore di lavoro che fa da RSPP, RSPP, ASPP. Preposti a 12 ore e dirigenti a 12. In home la versione breve con le cinque figure presenti in quasi ogni azienda; sul telefono ogni dato ha la sua etichetta.
- **Nuova pagina "Accordo Stato-Regioni 2025: cosa cambia"**: in breve, datore di lavoro (scadenza maggio 2027), preposti e dirigenti, modalità dei corsi, verifica dell'efficacia, cosa fare adesso, tabella completa. Il testo è nel tema (`template-parts/accordo-2025.php`): basta creare in WordPress la sottopagina di Formazione con slug `accordo-stato-regioni-2025`, oppure collegarla in Personalizza > Pagine collegate.
- **Home e pagina Formazione**: una frase sulla novità per i datori di lavoro e il link alla nuova pagina, solo se esiste.
- **Pagine collegate**: il ripiego per slug trova anche le sottopagine.
- **Pulsanti dentro il testo delle pagine**: scritta bianca (prima prendevano il colore dei link e sparivano).
- **Prove automatiche**: tabella breve in home, pagina sull'Accordo con tabella completa e pulsante leggibile.

## 0.5.1, 3 dicembre 2026

Correzioni di priorità alta dalla revisione con cinque agenti (elenco completo nei file del progetto, `revisione/revisione-agenti-2026-12-03.md`).

- **Sicurezza**
  - Il filtro che toglie i codici WPBakery quando il plugin è spento lavora solo sul testo fra i tag. Prima la regex poteva attraversare attributi e tag e riattivare un gestore di eventi (per esempio `onmouseover`) già neutralizzato da WordPress: un autore o collaboratore poteva far partire uno script nell'anteprima dell'amministratore (XSS salvato).
- **Telefono**
  - Il pulsante "Preventivo" resta in testata, accanto a "Menu", per tutta la pagina. Il doppione dentro il menu è stato tolto.
  - Il menu aperto scorre al suo interno quando lo schermo è basso (telefono in orizzontale, zoom): l'ultima voce si raggiunge.
- **Test degli adempimenti**
  - Alla domanda 4 il fuoco va sulla prima risposta visibile: prima finiva su una casella nascosta e lo screen reader non annunciava la domanda.
  - Il link del risultato si chiama "Usa il risultato nel modulo", porta al modulo (non in cima ai Contatti) e una nota di stato dice che il messaggio è già scritto e mancano nome ed email.
- **Velocità** (Lighthouse telefono simulato, home: da 92 a 96-97; HTML della home da 165 a 44 KB)
  - Titolo e frase della hero visibili dal primo disegno: l'animazione li sposta ma non li nasconde. Prima Chrome misurava il logo come elemento più grande.
  - Il disegno della dea si scarica dal file SVG solo quando la sezione si avvicina, con lo spazio già riservato. Senza JavaScript resta l'immagine.
    L'indirizzo del file non si legge dalla pagina ma dallo script del tema: un segnaposto inserito in un articolo non può caricare un SVG diverso (emerso dalla revisione di sicurezza).
- **Guida**
  - `docs/installazione.md`: compressione (brotli o gzip) e cache lunga di CSS, JS, font e immagini, con le righe per Apache e la verifica dal browser.
- **Prove automatiche** (`strumenti/prova-sito.js`): pulsante in testata a metà pagina, dea caricata, nota e fuoco dopo il test, fuoco alla domanda 4, menu su schermo basso.

## 0.5.0, 13 novembre 2026

Revisione completa del sito: pagine, codice, accessibilità, prestazioni e SEO.

- **Telefono**
  - Il pulsante "Richiedi un preventivo" è dentro il menu: prima sul telefono non c'era.
  - La tabella della formazione si legge senza scorrere di lato: ogni corso diventa un blocco.
  - Numeri della home più compatti e niente spazio vuoto nel riquadro blu del test.
  - Il globo animato usa meno punti e 30 fotogrammi al secondo: meno batteria.
- **Navigazione**
  - Percorso in cima alle pagine interne (Home / Servizi) e alle news (Home / News).
  - Il menu evidenzia la sezione anche nelle pagine figlie e negli articoli.
  - Nelle pagine dei servizi, elenco "Tutti i servizi" a lato, con quello aperto in evidenza.
  - La pagina Servizi mostra le schede dei quattro servizi (vedi la guida di installazione).
  - In fondo agli articoli: news precedente e successiva.
- **News e ricerca**
  - Elenchi con un riassunto preso dal testo, anche per le pagine fatte con WPBakery.
  - Categoria vera accanto alla data; "Senza categoria" non si mostra più.
  - Nella ricerca le pagine hanno l'etichetta "Pagina" al posto della data.
  - Archivi di categoria e argomento con l'intestazione giusta.
- **Motori di ricerca** (solo senza plugin SEO)
  - Descrizione anche senza riassunto scritto a mano, da un testo già sul sito, tagliata a fine parola.
  - Dati strutturati `Article` sulle news; percorso anche per archivi e categorie.
- **Altro**
  - Telefono, email e PEC nel piè di pagina, solo se compilati in Personalizza.
  - Modulo contatti: le due tendine sono allineate.
  - Logo con priorità di caricamento: è l'elemento più grande in cima sul telefono.
  - Tabella della formazione con ruoli espliciti per la lettura vocale.
- **Prove automatiche:** `prova-sito.js` controlla anche gli elementi più larghi dello schermo, la descrizione e il pulsante nel menu del telefono.

## 0.4.3, 8 novembre 2026

- **Controlli della configurazione** in Strumenti > Salute del sito (nuovo mu-plugin `igea-controlli.php`). Dicono in italiano cosa manca e dove sistemarlo:
  - parti del sito: tema e mu-plugin;
  - email del modulo: destinatario, casella di prova in staging, SMTP e mittente;
  - pagine collegate e dati aziendali vuoti;
  - lingua, icona del sito, pagina privacy, permalink, home e news;
  - aggiornamento delle fonti ufficiali, con l'ultimo errore;
  - protezioni da completare: CSP, HSTS, modifica dei file, errori visibili;
  - pagine che dipendono da WPBakery.
  Solo lettura e solo per gli amministratori; delle costanti dice se ci sono, mai il valore.
- **Fonti ufficiali:** `igea-fonti.php` registra l'ultimo aggiornamento riuscito e l'ultimo errore di ogni fonte.
- Guida di installazione aggiornata: un file in più da caricare e il controllo in Salute del sito.

## 0.4.2, 5 novembre 2026

- **Anteprima dei link condivisi.** Su LinkedIn, WhatsApp e nelle email un link del sito mostra titolo, riassunto e immagine: l'immagine in evidenza, la foto del servizio o il logo su fondo bianco (`assets/img/condivisione.jpg`, 1200×630). Se è attivo un plugin SEO, il tema non aggiunge nulla.
- **Percorso per Google.** Le pagine interne e le news hanno i dati strutturati del percorso (Home > Servizi > Pagina), senza cambiare la grafica.
- **Stampa.** Le pagine si stampano pulite: solo il contenuto, senza menu, moduli, animazioni e decorazioni. Le tabelle non si spezzano a metà riga.
- **Controlli di sicurezza ufficiali di WordPress.** `phpcs.xml.dist` applica le regole di sicurezza di WPCS a tema e mu-plugin; `verifica.sh` le esegue dopo `composer install -d strumenti`. Nessun problema reale trovato: le poche segnalazioni (confronti con valori fissi, nonce già verificato più avanti) sono annotate con il motivo.
- `prova-sito.js` controlla anche che i dati strutturati siano validi e che l'immagine dell'anteprima esista.
- Guida di installazione: icona del sito, lingua italiana, anteprima dei link.

## 0.4.1, 5 novembre 2026

- **Accessibilità.** Controllo automatico WCAG 2.2 AA (axe-core) di tutte le pagine, su desktop e telefono, più contrasto misurato sui pixel, titoli, navigazione da tastiera e riflusso a 320 px. Corretto l'unico difetto trovato: il riquadro "Dalle fonti ufficiali" era un `aside` dentro la sezione News, ora è una `section`.
- **Prestazioni.** Il disegno della dea passa da 175 a 121 KB (da 64 a 44 KB compresso), con le coordinate relative al posto di quelle assolute. Il disegno è identico, verificato confrontando i pixel.
- **WPBakery.** Se il plugin viene disattivato, le pagine costruite con WPBakery mostrano titoli, testi, immagini e pulsanti in forma semplice, invece dei codici `[vc_row]` a vista (`inc/wpbakery.php`). L'HTML grezzo passa dal filtro di WordPress e il JavaScript inserito non viene mai eseguito.
- **mu-plugin.** I cron del modulo contatti e delle fonti non partono durante l'installazione di WordPress, quando le tabelle non esistono ancora.
- **Prove automatiche.**
  - `strumenti/prova-sito.js` prova il sito nel browser, su staging o in locale: pagine, errori JavaScript, Content Security Policy, accessibilità, menu del telefono, test degli adempimenti e modulo contatti. Con `--invia` fa anche un invio vero.
  - `strumenti/sito-locale.sh` crea un WordPress locale con SQLite e pagine di prova, comprese una pagina WPBakery e le email salvate su file.
- `strumenti/verifica.sh` controlla anche la sintassi dei nuovi script. Il controllo delle credenziali ora segnala solo le costanti con un valore.

## 0.4.0, 4 ottobre 2026

Prima versione del tema WordPress, costruita dal prototipo approvato: home, pagine interne, modulo contatti, fonti ufficiali e intestazioni di sicurezza.
