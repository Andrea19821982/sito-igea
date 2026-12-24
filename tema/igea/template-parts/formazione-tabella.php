<?php
/**
 * Tabella della formazione obbligatoria (durata del corso e aggiornamento): in home e nella pagina Formazione.
 * Sul telefono ogni riga diventa un blocco (figura, corso, aggiornamento, riferimento): i ruoli ARIA tengono la tabella
 * leggibile dagli screen reader anche così. I dati sono in inc/formazione.php.
 *
 * Argomenti: 'breve' (bool): in home solo le figure che riguardano quasi ogni azienda.
 */

defined( 'ABSPATH' ) || exit;

$igea_breve = ! empty( $args['breve'] );
?>
<div class="tabella rivela" role="region" aria-labelledby="cap-scadenze" tabindex="0">
	<table role="table">
		<caption id="cap-scadenze">Durata dei corsi obbligatori e aggiornamenti <?php echo igea_dc( "DA VALIDARE sull'Accordo Stato-Regioni del 17 aprile 2025" ); // phpcs:ignore ?></caption>
		<thead role="rowgroup"><tr role="row"><th scope="col" role="columnheader">Figura</th><th scope="col" role="columnheader">Corso</th><th scope="col" role="columnheader">Aggiornamento</th><th scope="col" role="columnheader">Riferimento</th></tr></thead>
		<tbody role="rowgroup">
			<?php foreach ( igea_figure_formazione() as $igea_f ) : ?>
				<?php
				if ( $igea_breve && ! $igea_f['breve'] ) {
					continue;
				}
				?>
				<tr role="row"><th scope="row" role="rowheader"><?php echo esc_html( $igea_f['figura'] ); ?></th><td role="cell"><span class="etichetta" aria-hidden="true">Corso: </span><?php echo esc_html( $igea_f['corso'] ); ?></td><td role="cell"><span class="etichetta" aria-hidden="true">Aggiornamento: </span><?php echo esc_html( $igea_f['agg'] ); ?></td><td role="cell"><?php echo esc_html( $igea_f['rif'] ); ?></td></tr>
			<?php endforeach; ?>
			<?php if ( ! $igea_breve && igea_mostra_segnaposto() ) : ?>
				<tr role="row"><th scope="row" role="rowheader">Alimentaristi</th><td role="cell"><?php echo igea_dc( 'DA CONFERMARE' ); // phpcs:ignore ?></td><td role="cell"><?php echo igea_dc( 'DA CONFERMARE' ); // phpcs:ignore ?></td><td role="cell"><?php echo igea_dc( 'DA CONFERMARE: norma regionale del Lazio' ); // phpcs:ignore ?></td></tr>
			<?php endif; ?>
		</tbody>
	</table>
</div>
