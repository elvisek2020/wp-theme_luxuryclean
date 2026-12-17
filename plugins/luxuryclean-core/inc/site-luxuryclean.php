<?php
/**
 * Projektové nastavení pluginu webu Luxury Clean (prefix lc_). Kanonické moduly se tu nemění,
 * jen výchozí hodnoty přes filtry kanonu.
 */

defined( 'ABSPATH' ) || exit;

/*
 * Dvoufázové ověření je na tomto webu zatím dobrovolné (rozhodnutí 2026-12-17): kanonický
 * two-factor ho ve výchozím stavu vyžaduje u správců. Platí, dokud správce nastavení neuloží;
 * povinné se zapne v Nastavení → Luxury Clean Core → Přihlášení, až ho budou mít nastavené
 * všechny účty. Filtr ekc_settings_defaults je v common od 1.0.4 a nesmí volat ekc_opt().
 */
add_filter(
	'ekc_settings_defaults',
	static fn( array $defaults ): array => array_merge( $defaults, array( 'two_factor_required' => false ) )
);
