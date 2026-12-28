<?php
/**
 * Plugin Name: IGEA – Sicurezza
 * Description: Intestazioni HTTP di sicurezza, Content Security Policy, limite ai tentativi di accesso, XML-RPC spento, nomi utente non esposti, commenti chiusi.
 * Requires PHP: 8.2
 *
 * Costanti facoltative in wp-config.php:
 * - IGEA_CSP_ATTIVA (true): la CSP passa da sola segnalazione (Report-Only) a definitiva.
 *   Prima va provata in staging guardando la console del browser su tutte le pagine.
 * - IGEA_HSTS_MAX_AGE (secondi): HSTS a passi, per esempio 300, poi 86400, poi 31536000.
 * - IGEA_COMMENTI (true): riapre commenti e ping, chiusi per impostazione.
 * - IGEA_ACCESSO_TENTATIVI (predefinito 5), IGEA_ACCESSO_FINESTRA (secondi, 900),
 *   IGEA_ACCESSO_BLOCCO (secondi, 900): accessi sbagliati ammessi per indirizzo IP e durata del blocco.
 */

defined( 'ABSPATH' ) || exit;

const IGEA_SICUREZZA_CARICATO = true; // lo legge il controllo in Strumenti > Salute del sito.

/** Intestazioni sulle pagine del sito (non su wp-admin). */
add_action( 'send_headers', static function (): void {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()' );

	if ( is_ssl() && defined( 'IGEA_HSTS_MAX_AGE' ) && (int) IGEA_HSTS_MAX_AGE > 0 ) {
		header( 'Strict-Transport-Security: max-age=' . (int) IGEA_HSTS_MAX_AGE );
	}

	// Chi è collegato ha la barra di amministrazione, che usa script in linea: niente CSP per lui.
	if ( is_user_logged_in() ) {
		return;
	}
	$csp = implode( '; ', [
		"default-src 'self'",
		"script-src 'self' 'inline-speculation-rules'",
		"style-src 'self' 'unsafe-inline'", // stili in linea del core (global-styles) e variabili CSS dei tracciati.
		"img-src 'self' data:",
		"font-src 'self'",
		"connect-src 'self'",
		"frame-src 'self'",
		"object-src 'none'",
		"base-uri 'self'",
		"form-action 'self'",
		"frame-ancestors 'self'",
	] );
	$nome = defined( 'IGEA_CSP_ATTIVA' ) && IGEA_CSP_ATTIVA ? 'Content-Security-Policy' : 'Content-Security-Policy-Report-Only';
	header( "{$nome}: {$csp}" );
} );

// XML-RPC spento: non serve al sito ed è un bersaglio per i tentativi di accesso.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', static function ( array $h ): array {
	unset( $h['X-Pingback'] );
	return $h;
} );
remove_action( 'wp_head', 'rsd_link' );

// Versione di WordPress non dichiarata nelle pagine.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/** Elenco utenti della REST API solo per chi scrive sul sito (l'editor lo usa per scegliere l'autore). */
add_filter( 'rest_endpoints', static function ( array $e ): array {
	if ( ! current_user_can( 'edit_posts' ) ) {
		foreach ( array_keys( $e ) as $rotta ) {
			if ( str_starts_with( $rotta, '/wp/v2/users' ) ) {
				unset( $e[ $rotta ] );
			}
		}
	}
	return $e;
} );

/**
 * Archivi per autore e ?author=N: 404 prima che il reindirizzamento canonico riveli il nome utente.
 */
add_action( 'template_redirect', static function (): void {
	if ( is_author() && ! current_user_can( 'edit_posts' ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
		remove_action( 'template_redirect', 'redirect_canonical' );
	}
}, 1 );

/** Gli embed degli articoli non riportano nome e pagina dell'autore. */
add_filter( 'oembed_response_data', static function ( array $d ): array {
	unset( $d['author_name'], $d['author_url'] );
	return $d;
} );

// Sitemap del core senza utenti e senza tag.
add_filter( 'wp_sitemaps_add_provider', static fn( $provider, string $nome ) => 'users' === $nome ? false : $provider, 10, 2 );
add_filter( 'wp_sitemaps_taxonomies', static function ( array $t ): array {
	unset( $t['post_tag'] );
	return $t;
} );

// Commenti e ping chiusi, salvo IGEA_COMMENTI.
if ( ! defined( 'IGEA_COMMENTI' ) || ! IGEA_COMMENTI ) {
	add_filter( 'comments_open', '__return_false', 20 );
	add_filter( 'pings_open', '__return_false', 20 );
}

/*
 * Limite ai tentativi di accesso sbagliati, per indirizzo IP (WordPress da solo non ne ha).
 * Dopo IGEA_ACCESSO_TENTATIVI errori in IGEA_ACCESSO_FINESTRA secondi l'IP è bloccato per
 * IGEA_ACCESSO_BLOCCO secondi; dal quarto blocco nelle 24 ore, per 24 ore. Vale per wp-login.php
 * e per le password per le applicazioni della REST API (XML-RPC è già spento).
 * L'IP si salva solo come hash; si usa REMOTE_ADDR, perché X-Forwarded-For lo scrive il client.
 */
const IGEA_ACCESSO_BLOCCHI_MAX = 4;

function igea_accesso_param( string $nome, int $predefinito ): int {
	$costante = 'IGEA_ACCESSO_' . $nome;
	return defined( $costante ) && (int) constant( $costante ) > 0 ? (int) constant( $costante ) : $predefinito;
}

function igea_accesso_chiave( string $tipo ): string {
	$ip = (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- usato solo dentro un hash, mai salvato né stampato.
	return 'igea_acc_' . $tipo . '_' . substr( hash_hmac( 'sha256', $ip, wp_salt() ), 0, 32 );
}

/** Secondi che mancano alla fine del blocco dell'IP attuale, 0 se non è bloccato. */
function igea_accesso_blocco_restante(): int {
	$fine = (int) get_transient( igea_accesso_chiave( 'b' ) );
	return max( 0, $fine - time() );
}

/** Un accesso sbagliato in più per l'IP attuale; al limite scatta il blocco. */
function igea_accesso_errore(): void {
	if ( igea_accesso_blocco_restante() > 0 ) {
		return; // durante il blocco i tentativi non contano: il blocco non si allunga.
	}
	$finestra = igea_accesso_param( 'FINESTRA', 15 * MINUTE_IN_SECONDS );
	$chiave   = igea_accesso_chiave( 'n' );
	$n        = (int) get_transient( $chiave ) + 1;
	if ( $n < igea_accesso_param( 'TENTATIVI', 5 ) ) {
		set_transient( $chiave, $n, $finestra );
		return;
	}
	delete_transient( $chiave );
	$chiave_blocchi = igea_accesso_chiave( 'c' );
	$blocchi        = (int) get_transient( $chiave_blocchi ) + 1;
	set_transient( $chiave_blocchi, $blocchi, DAY_IN_SECONDS );
	$durata = $blocchi >= IGEA_ACCESSO_BLOCCHI_MAX ? DAY_IN_SECONDS : igea_accesso_param( 'BLOCCO', 15 * MINUTE_IN_SECONDS );
	set_transient( igea_accesso_chiave( 'b' ), time() + $durata, $durata );
}
add_action( 'wp_login_failed', 'igea_accesso_errore' );
add_action( 'application_password_failed_authentication', 'igea_accesso_errore' );

/**
 * Dopo i controlli del core (priorità 20) e l'antispam (99): un IP bloccato non entra nemmeno con la
 * password giusta. Il messaggio non dice se il nome utente o l'email esistono.
 */
add_filter( 'authenticate', static function ( $utente ) {
	$restante = igea_accesso_blocco_restante();
	if ( $restante > 0 ) {
		$minuti = (int) ceil( $restante / MINUTE_IN_SECONDS );
		return new WP_Error( 'igea_troppi_tentativi', sprintf( '<strong>Errore:</strong> troppi tentativi sbagliati. Riprova fra %s.', 1 === $minuti ? '1 minuto' : $minuti . ' minuti' ) );
	}
	if ( is_wp_error( $utente ) && in_array( $utente->get_error_code(), [ 'invalid_username', 'invalid_email', 'incorrect_password' ], true ) ) {
		return new WP_Error( 'igea_accesso_errato', '<strong>Errore:</strong> nome utente, email o password non corretti.' );
	}
	return $utente;
}, 100 );

// Durante il blocco le password per le applicazioni non si possono usare.
add_filter( 'wp_is_application_passwords_available', static fn( $disponibili ) => $disponibili && 0 === igea_accesso_blocco_restante() );

// Un accesso riuscito azzera gli errori di quell'IP (non i blocchi già scattati).
add_action( 'wp_login', static function (): void {
	delete_transient( igea_accesso_chiave( 'n' ) );
} );
