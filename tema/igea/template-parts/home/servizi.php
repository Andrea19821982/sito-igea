<?php
defined( 'ABSPATH' ) || exit;

$igea_servizi = igea_servizi();
$igea_tutti   = igea_url_pagina( 'servizi' );
?>
<section class="blocco" id="servizi" aria-labelledby="t-servizi">
	<div class="wrap">
		<div class="intesta rivela">
			<div><h2 id="t-servizi">Quattro aree. Una sola regia sugli adempimenti.</h2></div>
			<?php if ( $igea_tutti ) : ?><a class="link-fr" href="<?php echo esc_url( $igea_tutti ); ?>">Tutti i servizi →</a><?php endif; ?>
		</div>
		<div class="cifre rivela">
			<div class="cifra"><strong data-conta="4">4</strong><span>aree di intervento, dalla sicurezza agli alimenti</span></div>
			<div class="cifra"><strong data-conta="12">12</strong><span>norme e standard citati nei nostri servizi</span></div>
			<div class="cifra"><strong data-conta="1">1</strong><span>referente unico per la tua azienda</span></div>
		</div>
	</div>
	<div class="wrap">
		<?php /* Fisarmonica: con JavaScript resta aperta una sola area e le altre si vedono comunque; senza, sono tutte aperte. */ ?>
		<div class="fis" id="fis">
			<?php foreach ( $igea_servizi as $igea_chiave => $igea_s ) : ?>
				<?php
				$igea_url = igea_url_pagina( $igea_chiave );
				[ $igea_foto, $igea_alt, $igea_l, $igea_h ] = $igea_s['foto'];
				?>
				<article class="fis-voce">
					<?php igea_foto( $igea_foto, $igea_alt, $igea_l, $igea_h ); ?>
					<h3><span><?php echo esc_html( $igea_s['titolo'] ); ?></span></h3>
					<div class="fis-corpo" id="fis-<?php echo esc_attr( $igea_chiave ); ?>">
						<span class="eyebrow"><?php echo esc_html( $igea_s['norma'] ); ?></span>
						<p class="fis-titolo" aria-hidden="true"><?php echo esc_html( $igea_s['titolo'] ); ?></p>
						<p><?php echo esc_html( $igea_s['testo'] ); ?></p>
						<ul class="etichette">
							<?php foreach ( $igea_s['etichette'] as $igea_e ) : ?><li><?php echo esc_html( $igea_e ); ?></li><?php endforeach; ?>
						</ul>
						<?php if ( $igea_url ) : ?>
							<a class="link-fr" href="<?php echo esc_url( $igea_url ); ?>">Scopri il servizio<span class="vh">: <?php echo esc_html( $igea_s['titolo'] ); ?></span> <span class="fr" aria-hidden="true">→</span></a>
						<?php else : ?>
							<a class="link-fr" href="#contatti" data-area="<?php echo esc_attr( $igea_chiave ); ?>">Chiedi informazioni<span class="vh">: <?php echo esc_html( $igea_s['titolo'] ); ?></span> <span class="fr" aria-hidden="true">→</span></a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="wrap"><p class="anche rivela"><strong>Anche:</strong> sistemi di gestione · organizzazione · servizi tecnico-amministrativi · addestramento <?php echo igea_dc( 'DA CONFERMARE: modelli D.Lgs. 231/2001, SA 8000, Seveso' ); // phpcs:ignore ?></p></div>
</section>
