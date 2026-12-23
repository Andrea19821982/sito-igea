<?php
/**
 * Tabella della formazione obbligatoria (durata del corso e aggiornamento): in home e nella pagina Formazione.
 * Sul telefono ogni riga diventa un blocco (figura, corso, aggiornamento, riferimento): i ruoli ARIA tengono la tabella
 * leggibile dagli screen reader anche così.
 * Durate dall'Accordo Stato-Regioni n. 59/CSR del 17 aprile 2025 (in vigore dal 24 maggio 2025), dal D.Lgs. 81/08
 * e dai decreti su antincendio e primo soccorso.
 * [DA VALIDARE] da un tecnico IGEA sul testo ufficiale prima della pubblicazione.
 *
 * Argomenti: 'breve' (bool): in home solo le figure che riguardano quasi ogni azienda.
 */

defined( 'ABSPATH' ) || exit;

$igea_breve = ! empty( $args['breve'] );
$igea_asr   = 'Accordo Stato-Regioni 2025';

// Figura, corso iniziale, aggiornamento, riferimento, presente anche nella versione breve.
$igea_righe = [
	[ 'Datore di lavoro', '16 ore (nuovo obbligo); 6 in più per i cantieri', '6 ore ogni 5 anni', $igea_asr, true ],
	[ 'Datore di lavoro che fa da RSPP', '8 ore, più un modulo di settore da 12 a 16 ore se previsto', '8 ore ogni 5 anni', $igea_asr, false ],
	[ 'Dirigenti', '12 ore', '6 ore ogni 5 anni', $igea_asr, false ],
	[ 'Preposti', '12 ore, in aula o in videoconferenza', '6 ore ogni 2 anni', $igea_asr . ' e D.Lgs. 81/08, art. 37, c. 7-ter', true ],
	[ 'Lavoratori', '8, 12 o 16 ore secondo il rischio', '6 ore ogni 5 anni', $igea_asr, true ],
	[ 'RSPP', '100 ore (moduli A, B e C), più i moduli di settore', '40 ore ogni 5 anni', $igea_asr, false ],
	[ 'ASPP', '76 ore (moduli A e B), più i moduli di settore', '20 ore ogni 5 anni', $igea_asr, false ],
	[ 'RLS', '32 ore', 'Ogni anno: 4 ore da 15 a 50 lavoratori, 8 ore oltre 50', 'D.Lgs. 81/08, art. 37, c. 11', false ],
	[ 'Addetti antincendio', '4, 8 o 16 ore secondo il livello di rischio', '2, 5 o 8 ore ogni 5 anni', 'DM 2 settembre 2021', true ],
	[ 'Addetti al primo soccorso', '12 o 16 ore secondo il gruppo dell’azienda', '4 o 6 ore ogni 3 anni', 'DM 388/2003', true ],
];
?>
<div class="tabella rivela" role="region" aria-labelledby="cap-scadenze" tabindex="0">
	<table role="table">
		<caption id="cap-scadenze">Durata dei corsi obbligatori e aggiornamenti <?php echo igea_dc( "DA VALIDARE sull'Accordo Stato-Regioni del 17 aprile 2025" ); // phpcs:ignore ?></caption>
		<thead role="rowgroup"><tr role="row"><th scope="col" role="columnheader">Figura</th><th scope="col" role="columnheader">Corso</th><th scope="col" role="columnheader">Aggiornamento</th><th scope="col" role="columnheader">Riferimento</th></tr></thead>
		<tbody role="rowgroup">
			<?php foreach ( $igea_righe as [ $igea_figura, $igea_corso, $igea_agg, $igea_rif, $igea_in_breve ] ) : ?>
				<?php
				if ( $igea_breve && ! $igea_in_breve ) {
					continue;
				}
				?>
				<tr role="row"><th scope="row" role="rowheader"><?php echo esc_html( $igea_figura ); ?></th><td role="cell"><span class="etichetta" aria-hidden="true">Corso: </span><?php echo esc_html( $igea_corso ); ?></td><td role="cell"><span class="etichetta" aria-hidden="true">Aggiornamento: </span><?php echo esc_html( $igea_agg ); ?></td><td role="cell"><?php echo esc_html( $igea_rif ); ?></td></tr>
			<?php endforeach; ?>
			<?php if ( ! $igea_breve && igea_mostra_segnaposto() ) : ?>
				<tr role="row"><th scope="row" role="rowheader">Alimentaristi</th><td role="cell"><?php echo igea_dc( 'DA CONFERMARE' ); // phpcs:ignore ?></td><td role="cell"><?php echo igea_dc( 'DA CONFERMARE' ); // phpcs:ignore ?></td><td role="cell"><?php echo igea_dc( 'DA CONFERMARE: norma regionale del Lazio' ); // phpcs:ignore ?></td></tr>
			<?php endif; ?>
		</tbody>
	</table>
</div>
