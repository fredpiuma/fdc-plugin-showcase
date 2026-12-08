<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'fdcps_register_assets' );
add_action( 'init', 'fdcps_register_shortcodes' );

/* Editor e preview do Elementor: os shortcodes são renderizados via AJAX, então o CSS precisa vir antes. */
add_action( 'elementor/preview/enqueue_styles', 'fdcps_enqueue' );
add_action( 'elementor/frontend/after_enqueue_styles', function () {
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		fdcps_enqueue();
	}
} );

function fdcps_register_assets() {
	wp_register_style( 'fdcps', FDCPS_URL . 'assets/fdcps.css', array(), FDCPS_VERSION );
	wp_register_script( 'fdcps', FDCPS_URL . 'assets/fdcps.js', array(), FDCPS_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_singular( FDCPS_POST_TYPE ) ) {
		fdcps_enqueue();
	}
}

function fdcps_enqueue() {
	if ( ! wp_style_is( 'fdcps', 'registered' ) ) {
		fdcps_register_assets();
	}
	wp_enqueue_style( 'fdcps' );
	wp_enqueue_script( 'fdcps' );
}

function fdcps_register_shortcodes() {
	add_shortcode( 'fdc_plugin_url', 'fdcps_sc_url' );
	add_shortcode( 'fdc_plugin_zip', 'fdcps_sc_zip' );
	add_shortcode( 'fdc_plugin_github', 'fdcps_sc_github' );
	add_shortcode( 'fdc_plugin_cli', 'fdcps_sc_cli' );
	add_shortcode( 'fdc_plugin_meta', 'fdcps_sc_meta' );
	add_shortcode( 'fdc_plugin_requisitos', 'fdcps_sc_requisitos' );
	add_shortcode( 'fdc_plugin_instalacao', 'fdcps_sc_instalacao' );
}

function fdcps_icon( $name ) {
	$paths = array(
		'download' => '<path d="M12 3v12m0 0-5-5m5 5 5-5M4 19h16" />',
		'github'   => '<path d="M9 19c-4.3 1.4-4.3-2.5-6-3m12 5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21" />',
		'copy'     => '<rect x="9" y="9" width="11" height="11" rx="2" /><path d="M5 15V5a2 2 0 0 1 2-2h10" />',
		'check'    => '<path d="m5 12 5 5L20 7" />',
		'terminal' => '<path d="m4 17 6-5-6-5M12 19h8" />',
		'upload'   => '<path d="M12 21V9m0 0-5 5m5-5 5 5M4 5h16" />',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="fdcps-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

function fdcps_atts( $atts, $defaults ) {
	return shortcode_atts( array_merge( array( 'id' => 0, 'tema' => 'claro', 'class' => '' ), $defaults ), $atts );
}

function fdcps_tema_class( $a ) {
	return 'escuro' === $a['tema'] ? ' fdcps--escuro' : '';
}

/** [fdc_plugin_url tipo="zip|github|cli|versao|repo|slug"] — valor puro, para usar no link de widgets via tag dinâmica "Shortcode". */
function fdcps_sc_url( $atts ) {
	$a = fdcps_atts( $atts, array( 'tipo' => 'zip' ) );
	$d = fdcps_get( $a['id'] );
	$map = array(
		'zip'    => $d['zip_url'],
		'github' => $d['github_url'],
		'cli'    => $d['cli'],
		'versao' => $d['versao'],
		'repo'   => $d['repo'],
		'slug'   => $d['slug'],
	);
	$v = isset( $map[ $a['tipo'] ] ) ? $map[ $a['tipo'] ] : '';
	return in_array( $a['tipo'], array( 'zip', 'github' ), true ) ? esc_url( $v ) : esc_html( $v );
}

/** [fdc_plugin_zip label="Baixar .zip"] */
function fdcps_sc_zip( $atts ) {
	$a = fdcps_atts( $atts, array( 'label' => 'Baixar .zip' ) );
	$d = fdcps_get( $a['id'] );
	if ( ! $d['zip_url'] ) {
		return '';
	}
	fdcps_enqueue();
	$versao = $d['versao'] ? '<span class="fdcps-btn__sub">v' . esc_html( $d['versao'] ) . '</span>' : '';
	return sprintf(
		'<a class="fdcps-btn fdcps-btn--primary%s" href="%s" rel="nofollow" data-fdcps-download="%s">%s<span>%s</span>%s</a>',
		esc_attr( $a['class'] ? ' ' . $a['class'] : '' ),
		esc_url( $d['zip_url'] ),
		esc_attr( $d['slug'] ),
		fdcps_icon( 'download' ),
		esc_html( $a['label'] ),
		$versao
	);
}

/** [fdc_plugin_github label="Código-fonte no GitHub" tema="claro|escuro"] — link discreto. */
function fdcps_sc_github( $atts ) {
	$a = fdcps_atts( $atts, array( 'label' => 'Código-fonte no GitHub' ) );
	$d = fdcps_get( $a['id'] );
	if ( ! $d['github_url'] ) {
		return '';
	}
	fdcps_enqueue();
	return sprintf(
		'<a class="fdcps-gh%s%s" href="%s" target="_blank" rel="noopener">%s<span>%s</span></a>',
		fdcps_tema_class( $a ),
		esc_attr( $a['class'] ? ' ' . $a['class'] : '' ),
		esc_url( $d['github_url'] ),
		fdcps_icon( 'github' ),
		esc_html( $a['label'] )
	);
}

/** [fdc_plugin_cli] — comando com botão de copiar. */
function fdcps_sc_cli( $atts ) {
	$a = fdcps_atts( $atts, array() );
	$d = fdcps_get( $a['id'] );
	if ( ! $d['cli'] ) {
		return '';
	}
	fdcps_enqueue();
	return sprintf(
		'<div class="fdcps-cli%s"><code class="fdcps-cli__code"><span class="fdcps-cli__prompt" aria-hidden="true">$</span> %s</code><button type="button" class="fdcps-cli__copy" data-fdcps-copy="%s" aria-label="Copiar comando">%s<span class="fdcps-cli__label">Copiar</span></button></div>',
		esc_attr( $a['class'] ? ' ' . $a['class'] : '' ),
		esc_html( $d['cli'] ),
		esc_attr( $d['cli'] ),
		fdcps_icon( 'copy' )
	);
}

/** [fdc_plugin_meta tema="claro|escuro"] — selos: versão, data, WP, WC, PHP. */
function fdcps_sc_meta( $atts ) {
	$a = fdcps_atts( $atts, array() );
	$d = fdcps_get( $a['id'] );
	$items = array();
	if ( $d['versao'] ) {
		$items[] = 'Versão ' . $d['versao'];
	}
	if ( $d['data'] ) {
		$items[] = 'Atualizado em ' . wp_date( 'd/m/Y', strtotime( $d['data'] ) );
	}
	if ( $d['req_wp'] ) {
		$items[] = 'WordPress ' . $d['req_wp'] . '+';
	}
	if ( $d['req_wc'] ) {
		$items[] = 'WooCommerce ' . $d['req_wc'] . '+';
	}
	if ( $d['req_php'] ) {
		$items[] = 'PHP ' . $d['req_php'] . '+';
	}
	if ( ! $items ) {
		return '';
	}
	fdcps_enqueue();
	$html = '';
	foreach ( $items as $i ) {
		$html .= '<li>' . esc_html( $i ) . '</li>';
	}
	return '<ul class="fdcps-meta' . fdcps_tema_class( $a ) . '">' . $html . '</ul>';
}

/** [fdc_plugin_requisitos] — lista de requisitos e compatibilidade. */
function fdcps_sc_requisitos( $atts ) {
	$a = fdcps_atts( $atts, array() );
	$d = fdcps_get( $a['id'] );
	$rows = array();
	if ( $d['req_wp'] ) {
		$rows['WordPress'] = $d['req_wp'] . ' ou superior';
	}
	if ( $d['req_wc'] ) {
		$rows['WooCommerce'] = $d['req_wc'] . ' ou superior';
	}
	if ( $d['req_php'] ) {
		$rows['PHP'] = $d['req_php'] . ' ou superior';
	}
	if ( $d['compat'] ) {
		$rows['Compatível com'] = implode( ', ', $d['compat'] );
	}
	if ( ! $rows ) {
		return '';
	}
	fdcps_enqueue();
	$html = '';
	foreach ( $rows as $k => $v ) {
		$html .= '<div class="fdcps-req__row"><dt>' . esc_html( $k ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
	}
	return '<dl class="fdcps-req' . fdcps_tema_class( $a ) . '">' . $html . '</dl>';
}

/** [fdc_plugin_instalacao] — os dois cards de instalação (painel e WP-CLI). */
function fdcps_sc_instalacao( $atts ) {
	$a = fdcps_atts( $atts, array() );
	$d = fdcps_get( $a['id'] );
	fdcps_enqueue();

	if ( ! $d['zip_url'] ) {
		if ( ! $d['github_url'] ) {
			return '';
		}
		return '<div class="fdcps-install fdcps-install--sem-zip"><p>Este plugin ainda não tem um pacote de instalação publicado. As instruções estão no repositório.</p>' . fdcps_sc_github( array( 'id' => $d['id'], 'label' => 'Ver instruções no GitHub' ) ) . '</div>';
	}

	$id = array( 'id' => $d['id'] );

	ob_start();
	?>
	<div class="fdcps-install">
		<div class="fdcps-install__card">
			<span class="fdcps-install__icon"><?php echo fdcps_icon( 'upload' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<h3 class="fdcps-install__title">Pelo painel do WordPress</h3>
			<ol class="fdcps-install__steps">
				<li>Baixe o arquivo <strong><?php echo esc_html( $d['slug'] ); ?>.zip</strong>.</li>
				<li>No painel, vá em <strong>Plugins → Adicionar novo → Enviar plugin</strong>.</li>
				<li>Escolha o arquivo, clique em <strong>Instalar agora</strong> e depois em <strong>Ativar</strong>.</li>
			</ol>
			<?php echo fdcps_sc_zip( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div class="fdcps-install__card">
			<span class="fdcps-install__icon"><?php echo fdcps_icon( 'terminal' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<h3 class="fdcps-install__title">Pelo WP-CLI</h3>
			<p class="fdcps-install__text">Se você tem acesso SSH ao servidor, rode na pasta do WordPress:</p>
			<?php echo fdcps_sc_cli( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="fdcps-install__note">O link aponta sempre para a versão mais recente.</p>
		</div>
	</div>
	<?php
	return trim( ob_get_clean() );
}
