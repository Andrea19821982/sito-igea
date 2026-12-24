<?php
/**
 * Pagine: servizi, formazione, contatti, privacy, cookie e ogni altra pagina.
 * La pagina con tutti i servizi mostra da sola le quattro schede; quella della formazione il calcolo della scadenza e la tabella;
 * quella sull'Accordo Stato-Regioni 2025 la spiegazione per il datore di lavoro (template-parts/accordo-2025.php).
 * Il ruolo della pagina si sceglie in Aspetto > Personalizza > Pagine collegate:
 * gli indirizzi delle pagine esistenti non cambiano.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$igea_tipo     = igea_tipo_pagina( get_the_ID() );
	$igea_servizio = igea_servizi()[ $igea_tipo ] ?? null;
	$igea_legale   = 'cookie' === $igea_tipo || (int) get_option( 'wp_page_for_privacy_policy' ) === get_the_ID();
	$igea_schede   = 'servizi' === $igea_tipo && igea_schede_servizi_utili( (int) get_the_ID() );

	get_template_part( 'template-parts/testata-pagina', null, [
		'titolo'  => get_the_title(),
		'eyebrow' => $igea_servizio ? $igea_servizio['norma'] : ( 'accordo' === $igea_tipo ? 'Formazione' : '' ),
		'lead'    => has_excerpt() ? get_the_excerpt() : ( 'accordo' === $igea_tipo ? 'Nuovi corsi obbligatori per i datori di lavoro, più ore per i preposti, verifica dell’efficacia: cosa fare in azienda.' : '' ),
	] );

	if ( 'contatti' === $igea_tipo ) :
		if ( '' !== trim( (string) get_the_content() ) ) :
			?>
			<div class="corpo senza-lato"><div class="wrap"><div class="prosa"><?php the_content(); ?></div></div></div>
			<?php
		endif;
		get_template_part( 'template-parts/contatti' );
	else :
		?>
		<article class="corpo<?php echo $igea_legale || $igea_schede ? ' senza-lato' : ''; ?>">
			<div class="wrap">
				<?php if ( ! $igea_schede || '' !== trim( (string) get_the_content() ) ) : ?>
					<div class="prosa">
						<?php
						the_content();
						wp_link_pages();
						if ( 'formazione' === $igea_tipo ) {
							get_template_part( 'template-parts/formazione-scadenza', null, [ 'livello' => 2 ] );
							get_template_part( 'template-parts/formazione-tabella' );
							$igea_accordo = igea_url_pagina( 'accordo' );
							if ( $igea_accordo ) {
								echo '<p><a class="link-fr" href="' . esc_url( $igea_accordo ) . '">Cosa cambia con l’Accordo Stato-Regioni 2025 <span aria-hidden="true">→</span></a></p>';
							}
						} elseif ( 'accordo' === $igea_tipo ) {
							get_template_part( 'template-parts/accordo-2025' );
						}
						?>
					</div>
				<?php endif; ?>
				<?php
				if ( $igea_schede ) {
					get_template_part( 'template-parts/servizi-schede' );
				} elseif ( ! $igea_legale ) {
					get_template_part( 'template-parts/lato', null, [
						'area'    => $igea_servizio || 'formazione' === $igea_tipo ? $igea_tipo : ( 'accordo' === $igea_tipo ? 'formazione' : '' ),
						'servizi' => $igea_servizio || 'servizi' === $igea_tipo,
					] );
				}
				?>
			</div>
		</article>
		<?php
	endif;
endwhile;

get_footer();
