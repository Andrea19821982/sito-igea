# Cose da confermare prima della pubblicazione

In staging ciascuna compare come segnaposto giallo; in produzione sparisce, quindi va chiusa prima.

## Dati aziendali (li inserisci in Aspetto > Personalizza > Dati aziendali)

- [ ] Telefono
- [ ] Email per i contatti
- [ ] PEC
- [ ] Ufficio e numero di iscrizione al Registro delle imprese (art. 2250 c.c.)
- [ ] Numero REA
- [ ] Capitale sociale effettivamente versato, dall'ultimo bilancio (art. 2250 c.c.)
- [ ] Società con unico socio: sì o no (art. 2250 c.c.)
- [ ] Tempi di risposta alle richieste ("Ti rispondiamo entro …")

## Testi e contenuti

- [ ] Modelli D.Lgs. 231/2001, SA 8000 e Seveso: IGEA li offre ancora? (riga "Anche:" sotto i servizi)
- [ ] Regole del test "Quali adempimenti ti riguardano?": da validare con un tecnico IGEA (`tema/igea/assets/js/igea.js`, funzione `risultato`).
- [ ] Tabella della formazione (`template-parts/formazione-tabella.php`): ore dei corsi e degli aggiornamenti, da validare sull'Accordo Stato-Regioni n. 59/CSR del 17 aprile 2025; alimentaristi, norma regionale del Lazio. In home compare la versione breve (datore di lavoro, preposti, lavoratori, antincendio, primo soccorso).
- [ ] Pagina "Accordo Stato-Regioni 2025: cosa cambia" (`template-parts/accordo-2025.php`): testo da validare, in particolare la scadenza di maggio 2027 per i datori di lavoro, l'esonero di chi ha il corso da dirigente e le regole su videoconferenza ed e-learning. Va creata in WordPress come sottopagina di Formazione (slug `accordo-stato-regioni-2025`) e collegata in Personalizza > Pagine collegate. Anche la frase sull'Accordo nella sezione Formazione della home (`template-parts/home/formazione.php`).
- [ ] Formazione: modalità (aula, videoconferenza, e-learning) e catalogo attuale da migrare (23 corsi in 6 categorie di LearnPress), con i redirect dei vecchi indirizzi.
- [ ] Pagine servizio: quale pagina esistente corrisponde a ciascuna delle quattro aree (Aspetto > Personalizza > Pagine collegate).

## Legale e privacy

- [ ] Testo dell'informativa privacy e della cookie policy, dal consulente privacy.
- [ ] Base giuridica della casella "Ho letto l'informativa privacy" (art. 6.1.b GDPR): conferma del consulente.
- [ ] Durata di conservazione del registro della presa visione (`IGEA_CF_CONSERVAZIONE`, oggi 24 mesi).
- [ ] Contratti da responsabile del trattamento (art. 28 GDPR) con hosting e servizio email; trasferimenti fuori UE se il servizio email è extra UE.
- [ ] Elenco dei plugin attivi sul sito attuale (LearnPress, WPBakery, statistiche, mappe, video, reCAPTCHA): ognuno può aggiungere cookie o richieste esterne e cambiare la cookie policy.
- [ ] Cifre della sezione Servizi (4 aree, 12 norme e standard, 1 referente unico): verificare che siano vere.
- [ ] D14: licenza delle fotografie di stock usate nei servizi. Senza ricevuta: riacquisto o altre immagini.

## Tecnico

- [ ] Accesso a Plesk per creare lo staging (lo esegui tu, con la guida in `docs/installazione.md`).
- [ ] Nome del nuovo dominio.
- [ ] Indirizzi dei feed di INAIL e Ministero del Lavoro, verificati dallo staging.
