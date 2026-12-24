<?php
/**
 * "Accendi la tua azienda": edificio in sezione, ogni ambiente si accende con un tocco e mostra cosa va tenuto d'occhio
 * e quali aree servono. Con JavaScript (assets/js/igea.js) gli ambienti diventano pulsanti e la scelta passa al test e al modulo;
 * senza, restano il disegno e l'elenco completo. Dati in inc/ambienti.php.
 */

defined( 'ABSPATH' ) || exit;

$igea_ambienti = igea_ambienti();
?>
<section class="blocco azienda" id="la-tua-azienda" aria-labelledby="t-azienda">
	<div class="wrap">
		<div class="intesta rivela">
			<div><h2 id="t-azienda">Accendi la tua azienda.</h2><p class="az-guida">Tocca ambienti e attività che hai anche tu: vedi subito cosa va tenuto d'occhio e quali aree ti servono.</p></div>
		</div>
		<div class="az" id="az">
			<svg class="casa" id="casa" viewBox="0 0 760 566" role="img" aria-label="Un'azienda vista in sezione: <?php echo esc_attr( strtolower( implode( ', ', array_column( $igea_ambienti, 'nome' ) ) ) ); ?>">
				<path class="tetto" d="M20 80 320 18 620 80z"/>
				<?php foreach ( $igea_ambienti as $igea_chiave => $igea_a ) : ?>
					<?php
					[ $igea_x, $igea_y, $igea_l, $igea_h ] = $igea_a['box'];
					// Nel riquadro stretto il segno sta sotto il nome.
					$igea_segno = [ $igea_l - 24, $igea_l < 200 ? 66 : 25 ];
					?>
					<g class="stanza" data-ambiente="<?php echo esc_attr( $igea_chiave ); ?>" data-nome="<?php echo esc_attr( $igea_a['nome'] ); ?>" data-aree="<?php echo esc_attr( implode( ' ', $igea_a['aree'] ) ); ?>" data-test="<?php echo esc_attr( $igea_a['test'] ); ?>" transform="translate(<?php echo (int) $igea_x; ?> <?php echo (int) $igea_y; ?>)">
						<rect class="muro" width="<?php echo (int) $igea_l; ?>" height="<?php echo (int) $igea_h; ?>"/>
						<text x="14" y="31"><?php echo esc_html( $igea_a['nome'] ); ?></text>
						<?php echo $igea_a['disegno']; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fisso, scritto in inc/ambienti.php. ?>
						<g class="segno-az" transform="translate(<?php echo (int) $igea_segno[0]; ?> <?php echo (int) $igea_segno[1]; ?>)"><g><circle r="13"/><path class="piu" d="M-6 0H6M0-6V6"/><path class="ok" d="M-6 0l4 4 8-8"/></g></g>
					</g>
				<?php endforeach; ?>
				<path class="terra" d="M0 561h760"/>
			</svg>
			<div class="az-pannello">
				<div class="az-voci" aria-live="polite">
					<div class="az-voce az-invito" hidden><h3>Cosa c'è da te?</h3><p>Tocca una stanza per accenderla, toccala di nuovo per spegnerla.</p></div>
					<?php foreach ( $igea_ambienti as $igea_chiave => $igea_a ) : ?>
						<div class="az-voce" data-voce="<?php echo esc_attr( $igea_chiave ); ?>"><h3><?php echo esc_html( $igea_a['nome'] ); ?></h3><p><?php echo esc_html( $igea_a['testo'] ); ?></p><p class="az-norma"><?php echo esc_html( $igea_a['norma'] ); ?></p></div>
					<?php endforeach; ?>
				</div>
				<ul class="az-aree" aria-label="Aree che ti servono">
					<?php foreach ( igea_servizi() as $igea_chiave => $igea_s ) : ?>
						<?php $igea_url = igea_url_pagina( $igea_chiave ); ?>
						<li data-area-az="<?php echo esc_attr( $igea_chiave ); ?>"><?php if ( $igea_url ) : ?><a href="<?php echo esc_url( $igea_url ); ?>"><?php echo esc_html( $igea_s['titolo'] ); ?></a><?php else : ?><span><?php echo esc_html( $igea_s['titolo'] ); ?></span><?php endif; ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="az-azioni">
					<a class="btn btn-pieno" id="az-invia" href="#contatti">Richiedi un preventivo <span class="fr" aria-hidden="true">→</span></a>
					<a class="link-fr" id="az-test" href="#adempimenti">Continua con il test <span class="fr" aria-hidden="true">→</span></a>
				</div>
				<?php if ( igea_mostra_segnaposto() ) : ?><p><?php echo igea_dc( 'DA VALIDARE: testi degli ambienti' ); // phpcs:ignore ?></p><?php endif; ?>
			</div>
		</div>
	</div>
</section>
