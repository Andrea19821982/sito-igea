<?php
/**
 * Figure della formazione obbligatoria: fonte unica della tabella (template-parts/formazione-tabella.php)
 * e del calcolo della scadenza (template-parts/formazione-scadenza.php).
 * Durate dall'Accordo Stato-Regioni n. 59/CSR del 17 aprile 2025 (in vigore dal 24 maggio 2025), dal D.Lgs. 81/08
 * e dai decreti su antincendio e primo soccorso.
 * [DA VALIDARE] da un tecnico IGEA sul testo ufficiale prima della pubblicazione.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ogni figura: 'figura', 'corso', 'agg' (aggiornamento), 'rif' (riferimento), 'breve' (presente nella tabella della home).
 * Con 'anni' la figura compare anche nel calcolo della scadenza. Facoltativi:
 * - 'transizione': ultimo corso fino al mese (compreso) => aggiornamento entro il mese, in ordine di data;
 * - 'nota': frase sotto il risultato.
 */
function igea_figure_formazione(): array {
	$asr = 'Accordo Stato-Regioni 2025';
	return [
		[
			'figura'      => 'Datore di lavoro',
			'corso'       => '16 ore (nuovo obbligo); 6 in più per i cantieri',
			'agg'         => '6 ore ogni 5 anni',
			'rif'         => $asr,
			'breve'       => true,
			'anni'        => 5,
			'nota'        => 'Non hai ancora fatto il corso di 16 ore? Va completato entro maggio 2027.',
			// L'obbligo è nuovo: un corso precedente all'Accordo non può risultare scaduto, vale il termine per il corso di 16 ore.
			'transizione' => [ '2025-05' => '2027-05' ],
		],
		[
			'figura' => 'Datore di lavoro che fa da RSPP',
			'corso'  => '8 ore, più un modulo di settore da 12 a 16 ore se previsto',
			'agg'    => '8 ore ogni 5 anni',
			'rif'    => $asr,
			'breve'  => false,
		],
		[
			'figura' => 'Dirigenti',
			'corso'  => '12 ore',
			'agg'    => '6 ore ogni 5 anni',
			'rif'    => $asr,
			'breve'  => false,
			'anni'   => 5,
		],
		[
			'figura'      => 'Preposti',
			'corso'       => '12 ore, in aula o in videoconferenza',
			'agg'         => '6 ore ogni 2 anni',
			'rif'         => $asr . ' e D.Lgs. 81/08, art. 37, c. 7-ter',
			'breve'       => true,
			'anni'        => 2,
			// Corsi fatti prima dell'Accordo: oltre 2 anni prima, 12 mesi di tempo; negli ultimi 2 anni, 2 anni dall'entrata in vigore.
			'transizione' => [
				'2023-05' => '2026-05',
				'2025-05' => '2027-05',
			],
		],
		[
			'figura' => 'Lavoratori',
			'corso'  => '8, 12 o 16 ore secondo il rischio',
			'agg'    => '6 ore ogni 5 anni',
			'rif'    => $asr,
			'breve'  => true,
			'anni'   => 5,
		],
		[
			'figura' => 'RSPP',
			'corso'  => '100 ore (moduli A, B e C), più i moduli di settore',
			'agg'    => '40 ore ogni 5 anni',
			'rif'    => $asr,
			'breve'  => false,
		],
		[
			'figura' => 'ASPP',
			'corso'  => '76 ore (moduli A e B), più i moduli di settore',
			'agg'    => '20 ore ogni 5 anni',
			'rif'    => $asr,
			'breve'  => false,
		],
		[
			'figura' => 'RLS',
			'corso'  => '32 ore',
			'agg'    => 'Ogni anno: 4 ore da 15 a 50 lavoratori, 8 ore oltre 50',
			'rif'    => 'D.Lgs. 81/08, art. 37, c. 11',
			'breve'  => false,
		],
		[
			'figura' => 'Addetti antincendio',
			'corso'  => '4, 8 o 16 ore secondo il livello di rischio',
			'agg'    => '2, 5 o 8 ore ogni 5 anni',
			'rif'    => 'DM 2 settembre 2021',
			'breve'  => true,
			'anni'   => 5,
		],
		[
			'figura' => 'Addetti al primo soccorso',
			'corso'  => '12 o 16 ore secondo il gruppo dell’azienda',
			'agg'    => '4 o 6 ore ogni 3 anni',
			'rif'    => 'DM 388/2003',
			'breve'  => true,
			'anni'   => 3,
		],
	];
}
