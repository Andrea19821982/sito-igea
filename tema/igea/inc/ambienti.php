<?php
/**
 * "Accendi la tua azienda": ambienti e attività del disegno interattivo in home (template-parts/home/azienda.php).
 * I testi riprendono quelli già presenti nel sito (servizi, metodo, test). [DA VALIDARE] da un tecnico IGEA.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chiave => nome, testo, norma, aree (chiavi di igea_servizi()), riquadro nel disegno [x, y, larghezza, altezza],
 * 'test' (risposta della domanda 3 del test che l'ambiente fa selezionare) e disegno SVG (markup fisso, coordinate del riquadro).
 */
function igea_ambienti(): array {
	return [
		'ufficio'   => [
			'nome'    => 'Ufficio',
			'testo'   => 'La valutazione dei rischi serve anche qui: il DVR è obbligatorio dal primo lavoratore.',
			'norma'   => 'D.Lgs. 81/08, artt. 17, 28 e 29',
			'aree'    => [ 'sicurezza' ],
			'box'     => [ 40, 80, 280, 160 ],
			'test'    => '',
			'disegno' => '<path class="p" d="M52 78h62v40H52z"/><path class="t" d="M83 118v12M70 130h26M30 130h150M42 130v28M168 130v28"/><path class="t" d="M130 130v-10h24v10M205 158v-26M190 158h30"/><path class="p" d="M184 108h42v24h-42z"/><path class="t" d="M226 108V84"/><path class="p" d="M240 56h26v34h-26z"/><path class="t" d="M246 66h14M246 74h14"/>',
		],
		'visite'    => [
			'nome'    => 'Visite mediche',
			'testo'   => 'Quando la valutazione dei rischi la rende obbligatoria, il medico competente segue i lavoratori nel tempo, con visite e giudizi di idoneità.',
			'norma'   => 'D.Lgs. 81/08, art. 41',
			'aree'    => [ 'medicina' ],
			'box'     => [ 320, 80, 280, 160 ],
			'test'    => '',
			'disegno' => '<path class="p" d="M26 118h110v14H26z"/><path class="t" d="M36 132v26M126 132v26M26 118l-6-20"/><path class="p" d="M160 52h86v56h-86z"/><path class="t batte" d="M166 82h20l7-16 11 30 8-14h28"/><path class="t" d="M203 108v50M182 158h42"/>',
		],
		'corsi'     => [
			'nome'    => 'Formazione',
			'testo'   => 'Corsi per lavoratori, preposti, dirigenti e datori di lavoro, con gli aggiornamenti sotto controllo.',
			'norma'   => 'D.Lgs. 81/08, art. 37',
			'aree'    => [ 'sicurezza' ],
			'box'     => [ 40, 240, 280, 160 ],
			'test'    => '',
			'disegno' => '<path class="p" d="M130 50h112v56H130z"/><path class="t" d="M144 66h50M144 78h72M144 90h40"/><circle class="t" cx="104" cy="78" r="10"/><path class="t" d="M104 88v36M104 98l24-16M104 124l-10 34M104 124l10 34"/><circle class="p" cx="160" cy="124" r="9"/><circle class="p" cx="196" cy="124" r="9"/><circle class="p" cx="232" cy="124" r="9"/><path class="t" d="M146 158c0-28 28-28 28 0M182 158c0-28 28-28 28 0M218 158c0-28 28-28 28 0"/>',
		],
		'cucina'    => [
			'nome'    => 'Cucina',
			'testo'   => 'Chi prepara, vende o somministra alimenti segue un piano di autocontrollo basato sui principi HACCP.',
			'norma'   => 'Reg. (CE) 852/2004',
			'aree'    => [ 'alimenti' ],
			'box'     => [ 320, 240, 280, 160 ],
			'test'    => 'alimenti',
			'disegno' => '<path class="p" d="M34 114h96v44H34z"/><path class="t" d="M46 128h72v20H46z"/><path class="p" d="M56 88h52v26H56z"/><path class="t" d="M50 92h6M108 92h6M56 88h52"/><path class="t vapore" d="M72 78c-6-8 6-12 0-20"/><path class="t vapore b" d="M92 78c-6-8 6-12 0-20"/><path class="t" d="M150 114h104v44H150zM150 136h104M168 60h72M178 60v22M204 60v28M230 60v18"/><path class="p" d="M170 82h16v10h-16zM196 88h16v8h-16zM222 78h16v12h-16z"/>',
		],
		'officina'  => [
			'nome'    => 'Officina',
			'testo'   => 'Rumore, vibrazioni e agenti chimici si valutano misurando: i numeri contano più delle stime.',
			'norma'   => 'D.Lgs. 81/08, Titoli VIII e IX',
			'aree'    => [ 'sicurezza', 'ambiente' ],
			'box'     => [ 40, 400, 280, 160 ],
			'test'    => 'agenti',
			'disegno' => '<g class="gira"><circle class="p" cx="74" cy="104" r="26"/><path class="t" d="M74 70v14M74 124v14M40 104h14M94 104h14M50 80l10 10M88 118l10 10M98 80l-10 10M60 118l-10 10"/></g><g class="gira contro"><circle class="p" cx="124" cy="80" r="15"/><path class="t" d="M124 59v10M124 91v10M103 80h10M135 80h10"/></g><path class="t" d="M24 158h132"/><path class="p" d="M176 118h78v40h-78z"/><path class="t" d="M194 118V74h42v44M215 74v26M207 100h16M186 138h30"/><circle class="t" cx="238" cy="138" r="6"/>',
		],
		'magazzino' => [
			'nome'    => 'Magazzino',
			'testo'   => 'Ambienti, attrezzature e modo di lavorare si guardano di persona, nel sopralluogo, prima di scrivere qualunque documento.',
			'norma'   => 'D.Lgs. 81/08, artt. 28 e 29',
			'aree'    => [ 'sicurezza' ],
			'box'     => [ 320, 400, 280, 160 ],
			'test'    => '',
			'disegno' => '<path class="t" d="M150 52v106M254 52v106M150 84h104M150 122h104"/><path class="p" d="M160 62h28v22h-28zM196 58h24v26h-24zM162 98h36v24h-36zM212 100h30v22h-30zM168 134h30v24h-30zM210 130h34v28h-34z"/><g class="muovi"><path class="p" d="M36 118h42v28H36z"/><path class="t" d="M44 118V88h26l8 30M88 80v68M88 148h20"/><path class="p" d="M90 122h20v24H90z"/><circle class="p" cx="46" cy="150" r="8"/><circle class="p" cx="72" cy="150" r="8"/></g>',
		],
		'esterno'   => [
			'nome'    => 'Esterno',
			'testo'   => 'Emissioni, scarichi e rifiuti speciali: autorizzazioni, registri e gestione, secondo la tua attività.',
			'norma'   => 'D.Lgs. 152/06',
			'aree'    => [ 'ambiente' ],
			'box'     => [ 600, 240, 140, 320 ],
			'test'    => 'ambiente',
			'disegno' => '<path class="p" d="M24 130h26l6 188H18z"/><path class="t" d="M22 160h31M20 190h34"/><path class="t vapore" d="M36 118c-10-12 10-18 0-32"/><path class="t vapore b" d="M46 112c-8-12 12-16 4-30"/><path class="p" d="M74 262h52v50H74z"/><path class="t" d="M70 262h60M86 252h28v10M88 276v24M100 276v24M112 276v24"/><circle class="t" cx="84" cy="316" r="4"/><circle class="t" cx="116" cy="316" r="4"/><circle class="p" cx="102" cy="180" r="24"/><path class="t" d="M102 172v62M102 200l12-12"/>',
		],
	];
}
