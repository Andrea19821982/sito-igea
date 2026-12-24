<?php
defined( 'ABSPATH' ) || exit;

$igea_corsi   = igea_url_pagina( 'formazione' );
$igea_accordo = igea_url_pagina( 'accordo' );
?>
<section class="blocco formazione" id="formazione" aria-labelledby="t-formazione">
	<div class="wrap">
		<div class="intesta rivela">
			<div><h2 id="t-formazione">Corsi e scadenze, sotto controllo.</h2></div>
			<?php if ( $igea_corsi ) : ?><a class="link-fr" href="<?php echo esc_url( $igea_corsi ); ?>">Tutti i corsi →</a><?php endif; ?>
		</div>
		<div class="formazione-griglia">
			<div class="formazione-testo rivela">
				<p>Corsi per lavoratori, preposti, dirigenti, datori di lavoro e addetti alle emergenze. Nella tabella, quante ore servono e ogni quanto si aggiorna la formazione delle figure presenti in quasi ogni azienda.</p>
				<p><strong>Dal 24 maggio 2025</strong> anche il datore di lavoro deve fare un corso di almeno 16 ore, da completare entro maggio 2027, e i preposti si aggiornano ogni 2 anni.<?php if ( $igea_accordo ) : ?> <a href="<?php echo esc_url( $igea_accordo ); ?>">Cosa cambia con l’Accordo Stato-Regioni 2025</a>.<?php endif; ?></p>
				<?php if ( igea_mostra_segnaposto() ) : ?><p><?php echo igea_dc( 'DA CONFERMARE: modalità (aula, videoconferenza, e-learning) e catalogo del sito attuale da migrare, 23 corsi in 6 categorie' ); // phpcs:ignore ?></p><?php endif; ?>
				<noscript><a class="btn btn-pieno" href="#contatti">Chiedi le prossime date <span class="fr" aria-hidden="true">→</span></a></noscript>
			</div>
			<?php get_template_part( 'template-parts/formazione-scadenza', null, [ 'livello' => 3 ] ); ?>
			<?php get_template_part( 'template-parts/formazione-tabella', null, [ 'breve' => true ] ); ?>
		</div>
	</div>
</section>
