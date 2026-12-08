<?php
defined( 'ABSPATH' ) || exit;

/* Limpa o cache do release ao salvar, para a versão nova aparecer na hora. */
add_action(
	'save_post_' . FDCPS_POST_TYPE,
	function ( $post_id ) {
		$repo = get_post_meta( $post_id, 'plugin_repo', true );
		if ( $repo ) {
			fdcps_flush_release_cache( $repo );
		}
	},
	20
);

/* Colunas na lista de plugins. */
add_filter(
	'manage_' . FDCPS_POST_TYPE . '_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['fdcps_repo']   = 'Repositório';
				$new['fdcps_versao'] = 'Versão';
				$new['fdcps_zip']    = '.zip';
			}
		}
		return $new;
	}
);

add_action(
	'manage_' . FDCPS_POST_TYPE . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 0 !== strpos( $col, 'fdcps_' ) ) {
			return;
		}
		$d = fdcps_get( $post_id );
		switch ( $col ) {
			case 'fdcps_repo':
				echo $d['github_url'] ? '<a href="' . esc_url( $d['github_url'] ) . '" target="_blank" rel="noopener">' . esc_html( $d['repo'] ) . '</a>' : '—';
				break;
			case 'fdcps_versao':
				echo $d['versao'] ? esc_html( $d['versao'] ) : '—';
				break;
			case 'fdcps_zip':
				echo $d['zip_url'] ? '<span style="color:#12880E">✓ ' . esc_html( $d['slug'] ) . '.zip</span>' : '<span style="color:#b32d2e">sem release</span>';
				break;
		}
	},
	10,
	2
);

/* Caixa lateral com os links calculados, para conferir antes de publicar. */
add_action(
	'add_meta_boxes_' . FDCPS_POST_TYPE,
	function () {
		add_meta_box( 'fdcps_preview', 'Links gerados', 'fdcps_preview_box', FDCPS_POST_TYPE, 'side' );
	}
);

function fdcps_preview_box( $post ) {
	$d = fdcps_get( $post->ID );
	if ( ! $d['repo'] ) {
		echo '<p>Preencha o repositório e salve.</p>';
		return;
	}
	echo '<p><strong>Versão:</strong> ' . esc_html( $d['versao'] ? $d['versao'] : '—' ) . '</p>';
	echo '<p><strong>.zip:</strong><br>' . ( $d['zip_url'] ? '<a href="' . esc_url( $d['zip_url'] ) . '" style="word-break:break-all">' . esc_html( $d['zip_url'] ) . '</a>' : '<em>Nenhum release com ' . esc_html( $d['slug'] ) . '.zip</em>' ) . '</p>';
	if ( $d['cli'] ) {
		echo '<p><strong>WP-CLI:</strong><br><code style="word-break:break-all">' . esc_html( $d['cli'] ) . '</code></p>';
	}
	echo '<p class="description">Dados do GitHub ficam em cache por 12h e são renovados ao salvar.</p>';
}

/* Aviso se o SCF não estiver ativo (os campos continuam salvos, só some a tela de edição). */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || FDCPS_POST_TYPE !== $screen->post_type || function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>FDC Plugin Showcase:</strong> ative o Secure Custom Fields para editar os dados dos plugins (repositório, requisitos, compatibilidade).</p></div>';
	}
);
