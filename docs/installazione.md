# Installazione in staging

Guida passo passo per Andrea. Ogni passo con un accesso (Plesk, FTP, wp-admin) lo esegui tu; le password non vanno mai scritte qui, nei commit o in chat.

## 0. Prima di tutto

1. **Backup completo** di file e database del sito attuale, scaricato su un altro computer.
2. **Prova di ripristino** del backup in un sottodominio vuoto: il backup vale solo se si ripristina.
3. **Staging** su un sottodominio separato, mai sulla produzione.

## 1. Server di staging

- PHP **8.3** (minimo 8.2). La produzione oggi è su PHP 7.1.33: il tema lì non funziona.
- WordPress aggiornato alla **7.1.x** prima di attivare il tema.
- In `wp-config.php` dello staging:

```php
define( 'WP_ENVIRONMENT_TYPE', 'staging' ); // segnaposto gialli visibili, sito non indicizzato
define( 'DISALLOW_FILE_EDIT', true );       // niente modifica dei file da wp-admin
```

### Compressione e cache

Senza compressione e cache il sito perde velocità su ogni pagina: è il primo controllo da fare sul server. Molti pannelli (Plesk, cPanel) hanno le due voci già pronte; altrimenti, con Apache, queste righe vanno in testa al file `.htaccess` della cartella del sito, sopra il blocco di WordPress:

```apache
# Compressione dei file di testo (brotli se c'è, altrimenti gzip)
<IfModule mod_brotli.c>
  AddOutputFilterByType BROTLI_COMPRESS text/html text/css text/plain application/javascript application/json image/svg+xml application/xml
</IfModule>
<IfModule !mod_brotli.c>
  <IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css text/plain application/javascript application/json image/svg+xml application/xml
  </IfModule>
</IfModule>

# Cache lunga per CSS, JS, font e immagini: il tema aggiunge ?ver= con la data
# di modifica, quindi dopo un aggiornamento il browser scarica comunque i file nuovi.
<IfModule mod_headers.c>
  <FilesMatch "\.(css|js|woff2|svg|webp|jpg|jpeg|png|ico)$">
    Header set Cache-Control "public, max-age=31536000, immutable"
  </FilesMatch>
</IfModule>
```

Con nginx le stesse regole sono `brotli on;` o `gzip on;` con `gzip_types`, e `expires 1y; add_header Cache-Control "public, immutable";` sulle stesse estensioni: le imposta chi gestisce il server.

**Verifica:** F12 > Rete > ricarica la pagina > clic su `igea.css`. Nelle intestazioni della risposta devono esserci `Content-Encoding: br` (o `gzip`) e `Cache-Control: public, max-age=31536000, immutable`. La pagina HTML invece non deve avere la cache lunga.

## 2. Caricare i file

| Dal repository | Sul server |
|---|---|
| `tema/igea/` | `wp-content/themes/igea/` |
| `mu-plugins/igea-contatti.php` | `wp-content/mu-plugins/igea-contatti.php` |
| `mu-plugins/igea-fonti.php` | `wp-content/mu-plugins/igea-fonti.php` |
| `mu-plugins/igea-sicurezza.php` | `wp-content/mu-plugins/igea-sicurezza.php` |
| `mu-plugins/igea-controlli.php` | `wp-content/mu-plugins/igea-controlli.php` |

La cartella `mu-plugins` va creata se non c'è. I file lì dentro sono sempre attivi e non compaiono fra i plugin da attivare.

## 3. Costanti in `wp-config.php`

Le scrivi tu, sopra la riga `/* That's all, stop editing! */`. Qui ci sono solo i nomi.

| Costante | Cosa contiene | Obbligatoria |
|---|---|---|
| `IGEA_MAIL_TO` | casella che riceve le richieste del modulo | sì |
| `IGEA_MAIL_FROM` | mittente sul dominio del sito (per SPF e DKIM) | sì |
| `IGEA_MAIL_STAGING` | casella di prova: fuori dalla produzione tutte le email vanno qui | in staging sì |
| `IGEA_SMTP_HOST`, `IGEA_SMTP_PORT`, `IGEA_SMTP_USER`, `IGEA_SMTP_PASS` | server SMTP autenticato | sì |
| `IGEA_CF_CONSERVAZIONE` | quanto tenere il registro della presa visione, es. `'24 months ago'` | no, [DA CONFERMARE] con il titolare |
| `IGEA_CSP_ATTIVA` | `true` rende definitiva la Content Security Policy | no, solo dopo la prova del passo 7 |
| `IGEA_HSTS_MAX_AGE` | secondi di HSTS: 300, poi 86400, poi 31536000 | no, solo in produzione con HTTPS valido |
| `IGEA_ACCESSO_TENTATIVI`, `IGEA_ACCESSO_FINESTRA`, `IGEA_ACCESSO_BLOCCO` | accessi sbagliati ammessi per IP (5), in quanti secondi (900), durata del blocco in secondi (900) | no, i valori predefiniti vanno bene |
| `IGEA_COMMENTI` | `true` riapre commenti e ping, chiusi per impostazione | no |

Fuori dalla produzione, se `IGEA_MAIL_STAGING` manca, le email non partono affatto: nessun messaggio di prova arriva a indirizzi veri.

## 4. Attivare e impostare il tema

1. **Aspetto > Temi**: attiva "IGEA".
2. **Aspetto > Personalizza > Dati aziendali**: ragione sociale, indirizzo e partita IVA sono già compilati con i dati del sito attuale. Telefono, email, PEC, REA, capitale sociale e tempi di risposta restano vuoti finché non li confermi.
3. **Aspetto > Personalizza > Pagine collegate**: scegli le pagine **esistenti** per Contatti, servizi, Formazione e Cookie policy. Gli indirizzi non cambiano. Contatti, Formazione e Cookie policy si collegano da soli se hanno lo slug `contatti`, `formazione` e `cookie-policy`.
4. **Impostazioni > Lettura**: home "Una pagina statica", con una pagina qualsiasi come home e la pagina News come "Pagina articoli". Così l'archivio delle news ha il suo indirizzo.
5. **Impostazioni > Privacy**: scegli la pagina dell'informativa. Il link compare nel modulo e nel piè di pagina.
   La pagina collegata come **Servizi** mostra da sola le schede dei quattro servizi, con il link alla pagina di ciascuno. Se nel testo della pagina ci sono già i link ad almeno due pagine dei servizi, il tema non aggiunge le schede.
6. **Aspetto > Menu**: facoltativo. Senza menu assegnati il tema mostra Servizi, Formazione, Chi siamo, News e Contatti.
7. **Aspetto > Personalizza > Identità del sito > Icona del sito**: controlla che ci sia l'icona di IGEA. Se manca, la scheda del browser mostra quella di WordPress. Di solito è già impostata dal sito attuale e resta anche cambiando tema.
8. **Impostazioni > Lingua del sito**: Italiano. Serve alla lettura vocale delle pagine e all'anteprima dei link condivisi.

Anteprima dei link condivisi (LinkedIn, WhatsApp, email): il tema la prepara da solo con titolo, riassunto della pagina e immagine. Usa l'immagine in evidenza, la foto del servizio o il logo. Se è attivo un plugin SEO come Yoast, se ne occupa il plugin e il tema non aggiunge nulla. Il riassunto si scrive nel campo "Riassunto" della pagina; senza riassunto il tema usa un testo già presente sul sito: la frase di apertura in home, il testo del servizio nelle pagine dei servizi, l'inizio del testo nelle altre pagine e nelle news.

## 5. Notizie dalle fonti ufficiali

Il primo aggiornamento parte da solo cinque minuti dopo l'attivazione. Per provarlo subito, da WP-CLI:

```bash
wp cron event run igea_aggiorna_fonti
```

Consigliato un cron reale da Plesk ogni 15 minuti al posto di quello di WordPress: `define( 'DISABLE_WP_CRON', true );` in `wp-config.php` e in Plesk un'operazione pianificata `wp cron event run --due-now`.

## 6. Pagine con WPBakery

Le pagine servizio attuali sono costruite con WPBakery. Finché il plugin resta attivo, il loro contenuto si vede dentro il nuovo tema; la conversione in blocchi è un passo separato, da fare pagina per pagina e confrontando i testi prima e dopo.

Se il plugin viene disattivato, il tema mostra comunque titoli, testi, immagini e pulsanti di quelle pagine in forma semplice, senza i codici `[vc_row]` a vista (`tema/igea/inc/wpbakery.php`). È una rete di sicurezza, non un'impaginazione: colonne, schede e fisarmoniche diventano testo uno sotto l'altro, e il JavaScript inserito con WPBakery non viene mai eseguito. Prima di disattivare il plugin in produzione, controllare ogni pagina servizio in staging.

## 7. Controlli in staging

- **Strumenti > Salute del sito**: le voci con l'etichetta IGEA dicono cosa manca, in ordine di importanza (email del modulo, pagine collegate, dati aziendali, lingua, icona, fonti ufficiali, protezioni, pagine WPBakery). In rosso c'è ciò che blocca il modulo; in arancione il resto. Non mostrano mai password o valori delle costanti.

- Ogni pagina servizio, Contatti, Formazione, News, un articolo, la ricerca e un indirizzo inesistente (404).
- Il modulo: un invio corretto, uno con l'email sbagliata, uno senza la casella privacy. L'email arriva a `IGEA_MAIL_STAGING`.
- Su un telefono vero: menu, test in quattro domande, modulo.
- Console del browser (F12) su tutte le pagine senza essere collegati: nessun messaggio "Content Security Policy". Se non ce ne sono, si può definire `IGEA_CSP_ATTIVA`. Sul sito locale, con il tema e i mu-plugin da soli, la CSP definitiva non blocca niente (prova del 28 dicembre 2026, modulo compreso); in staging vanno guardati soprattutto i plugin attivi (WPBakery, banner dei cookie, statistiche), che possono aggiungere script in linea. Dopo averla definita, ripetere `prova-sito.js` con `--invia`.
- **Limite ai tentativi di accesso**: da una finestra anonima, 5 accessi con una password sbagliata; al sesto, anche con quella giusta, compare "troppi tentativi sbagliati". Si sblocca da solo dopo 15 minuti; per sbloccare subito: `wp transient delete --all`. Se il sito è dietro un CDN o un proxy (Cloudflare, il proxy di Plesk), tutti i visitatori possono arrivare con lo stesso IP: in quel caso va chiesto al fornitore di passare a PHP l'IP vero del visitatore in `REMOTE_ADDR`, altrimenti un blocco ferma tutti.
- **Doppia verifica per gli amministratori**: consigliato il plugin "Two Factor" (WordPress.org) con un'app di autenticazione sul telefono, per ogni utente con ruolo Amministratore.
- **Impostazioni > Generale**: "Chiunque può registrarsi" spento e ruolo predefinito "Sottoscrittore".
- I segnaposto gialli rimasti sono l'elenco di ciò che manca: vedi `docs/da-confermare.md`.
- Prova automatica nel browser, da un computer con Node.js: `node strumenti/prova-sito.js https://indirizzo-dello-staging/`. Aggiungendo `--invia` spedisce anche una richiesta vera dal modulo (arriva a `IGEA_MAIL_STAGING`).

## 8. Andata in produzione

Solo dopo l'approvazione dello staging e con i punti di `docs/da-confermare.md` chiusi. In produzione `WP_ENVIRONMENT_TYPE` va tolto o messo a `'production'`: i segnaposto spariscono e il sito torna indicizzabile.
