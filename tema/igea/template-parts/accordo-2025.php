<?php
/**
 * Pagina "Accordo Stato-Regioni 2025: cosa cambia": spiegazione per il datore di lavoro, dopo il testo della pagina.
 * Si collega in Aspetto > Personalizza > Pagine collegate (oppure con lo slug accordo-stato-regioni-2025).
 * Testo normativo generale, nessun dato aziendale. [DA VALIDARE] da un tecnico IGEA sul testo ufficiale
 * dell'Accordo n. 59/CSR del 17 aprile 2025 prima della pubblicazione.
 */

defined( 'ABSPATH' ) || exit;

$igea_contatti = igea_url_contatti( 'formazione' );
?>
<div class="accordo">
	<?php if ( igea_mostra_segnaposto() ) : ?>
		<p><?php echo igea_dc( "DA VALIDARE: tutta la pagina, sul testo dell'Accordo n. 59/CSR del 17 aprile 2025" ); // phpcs:ignore ?></p>
	<?php endif; ?>

	<div class="in-breve" role="note" aria-labelledby="t-breve">
		<h2 id="t-breve">In breve</h2>
		<ul>
			<li>L'Accordo è in vigore dal <strong>24 maggio 2025</strong> e sostituisce gli accordi del 2011 e del 2016.</li>
			<li>Il <strong>datore di lavoro</strong> deve fare un corso di almeno 16 ore, anche se non svolge i compiti di RSPP.</li>
			<li>I <strong>preposti</strong> passano a 12 ore, con aggiornamento ogni 2 anni e senza e-learning.</li>
			<li>Per tutti diventa obbligatorio verificare che la formazione funzioni, non solo che sia stata fatta.</li>
		</ul>
	</div>

	<h2>Cosa cambia per il datore di lavoro</h2>
	<p>Prima il datore di lavoro doveva formarsi solo se svolgeva lui stesso i compiti del servizio di prevenzione e protezione. Ora il corso è obbligatorio per tutti: almeno <strong>16 ore</strong> in due moduli (norme e responsabilità; organizzazione e gestione della sicurezza), più <strong>6 ore</strong> per le imprese che lavorano nei cantieri.</p>
	<p>Chi non è già formato ha <strong>24 mesi</strong> dall'entrata in vigore per completarlo, quindi fino a maggio 2027. Chi ha già frequentato il corso da dirigente secondo l'Accordo del 2011 non deve rifarlo. L'aggiornamento è di 6 ore ogni 5 anni.</p>

	<h2>Preposti e dirigenti</h2>
	<p>Il corso dei <strong>preposti</strong> sale da 8 a <strong>12 ore</strong> e si svolge solo in aula o in videoconferenza in diretta. L'aggiornamento è di 6 ore ogni 2 anni (prima ogni 5), come già previsto dall'art. 37, c. 7-ter del D.Lgs. 81/08.</p>
	<p>Per i preposti già formati conta la data dell'ultimo corso o aggiornamento. Se è precedente al 24 maggio 2023, l'aggiornamento andava fatto entro 12 mesi dall'entrata in vigore, quindi <strong>entro maggio 2026</strong>. Se è compreso tra quella data e l'entrata in vigore, la scadenza è <strong>maggio 2027</strong>.</p>
	<p>Il corso dei <strong>dirigenti</strong> scende da 16 a <strong>12 ore</strong>; l'aggiornamento resta di 6 ore ogni 5 anni.</p>

	<h2>Come si possono fare i corsi</h2>
	<ul>
		<li><strong>In aula</strong>: sempre ammessa.</li>
		<li><strong>Videoconferenza in diretta</strong>: equiparata all'aula, con docente e partecipanti collegati e presenze registrate.</li>
		<li><strong>E-learning</strong>: solo per alcune parti teoriche e per alcune figure; mai per i preposti.</li>
	</ul>

	<h2>Verifica dell'efficacia</h2>
	<p>Oltre al test finale, l'azienda deve controllare nel tempo che la formazione abbia cambiato i comportamenti: con osservazioni sul lavoro, questionari e l'andamento di infortuni e quasi infortuni. È bene tenerne traccia scritta.</p>

	<h2>Cosa fare adesso</h2>
	<ol class="passi-accordo">
		<li>Controlla se tu, come datore di lavoro, hai già un attestato valido (da dirigente o da RSPP).</li>
		<li>Fai l'elenco di preposti e dirigenti, con le date dell'ultimo corso.</li>
		<li>Segna le nuove scadenze: preposti ogni 2 anni, gli altri ogni 5.</li>
		<li>Decidi come documentare la verifica dell'efficacia.</li>
	</ol>
	<p><a class="btn btn-pieno" href="<?php echo esc_url( $igea_contatti ); ?>">Chiedi un controllo delle scadenze <span class="fr" aria-hidden="true">→</span></a></p>

	<h2>Durata dei corsi e degli aggiornamenti</h2>
	<?php get_template_part( 'template-parts/formazione-tabella' ); ?>
	<p class="nota-legale">Informazioni di carattere generale, aggiornate al 23 dicembre 2026. Non sostituiscono il testo ufficiale dell'Accordo né una consulenza sul caso specifico: le regole possono cambiare con nuove norme o con le indicazioni delle Regioni.</p>
</div>
