<?php
/**
 * "Quando scade il corso?": si sceglie la figura e il mese dell'ultimo corso, si legge la data dell'aggiornamento.
 * Tutto nel browser (assets/js/igea.js), nessun dato inviato. Compare solo con JavaScript attivo: senza, resta la tabella.
 * Il mese si sceglie con i menu oppure trascinando il cursore: le due strade danno lo stesso risultato (WCAG 2.5.7).
 * Dati in inc/formazione.php.
 *
 * Argomenti: 'livello' (int): livello del titolo, 3 in home e 2 nella pagina Formazione.
 */

defined( 'ABSPATH' ) || exit;

$igea_h      = 2 === (int) ( $args['livello'] ?? 3 ) ? 'h2' : 'h3';
$igea_figure = array_values( array_filter( igea_figure_formazione(), static fn( array $f ): bool => ! empty( $f['anni'] ) ) );
?>
<div class="scadenza" id="scadenza" role="group" aria-labelledby="t-scadenza" hidden>
	<<?php echo $igea_h; // phpcs:ignore WordPress.Security.EscapeOutput -- h2 o h3, deciso sopra. ?> id="t-scadenza" class="scad-titolo">Quando scade il corso?</<?php echo $igea_h; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<fieldset class="scad-figure">
		<legend>Chi ha fatto il corso?</legend>
		<?php foreach ( $igea_figure as $igea_i => $igea_f ) : ?>
			<?php
			$igea_trans = [];
			foreach ( $igea_f['transizione'] ?? [] as $igea_fino => $igea_entro ) {
				$igea_trans[] = $igea_fino . ':' . $igea_entro;
			}
			?>
			<label><input type="radio" name="scad-figura" value="<?php echo esc_attr( $igea_f['figura'] ); ?>" data-anni="<?php echo (int) $igea_f['anni']; ?>" data-ore="<?php echo esc_attr( $igea_f['agg'] ); ?>" data-nota="<?php echo esc_attr( $igea_f['nota'] ?? '' ); ?>" data-transizione="<?php echo esc_attr( implode( ',', $igea_trans ) ); ?>"<?php checked( 0, $igea_i ); ?>><span><?php echo esc_html( $igea_f['figura'] ); ?></span></label>
		<?php endforeach; ?>
	</fieldset>
	<div class="scad-quando" role="group" aria-labelledby="scad-quando">
		<span id="scad-quando">Ultimo corso o aggiornamento</span>
		<label class="vh" for="scad-mese">Mese</label><select id="scad-mese"></select>
		<label class="vh" for="scad-anno">Anno</label><select id="scad-anno"></select>
	</div>
	<div class="scad-asse" id="scad-asse">
		<div class="base"></div><div class="coperto" id="scad-coperto"></div><div class="oggi" aria-hidden="true"><b>Oggi</b></div><div class="fine" id="scad-fine"></div>
		<input type="range" id="scad-cursore" min="-72" max="0" step="1" value="-18" aria-label="Mese dell'ultimo corso">
	</div>
	<div class="scad-esito">
		<div><p id="scad-frase">Prossimo aggiornamento entro</p><p class="scad-data" id="scad-data"></p></div>
		<div><p class="scad-stato" id="scad-stato"></p><p id="scad-ore"></p><p id="scad-nota"></p></div>
	</div>
	<p class="vh" id="scad-voce" role="status"></p>
	<div class="scad-azioni">
		<a class="btn btn-bianco" id="scad-invia" href="<?php echo esc_url( is_front_page() ? '#contatti' : igea_url_contatti( 'formazione' ) ); ?>" data-area="formazione">Chiedi le date del corso <span class="fr" aria-hidden="true">→</span></a>
		<p>Calcolo indicativo, sulla periodicità di legge. Non salva e non invia nulla. <?php echo igea_dc( 'DA VALIDARE: regole del calcolo' ); // phpcs:ignore ?></p>
	</div>
</div>
