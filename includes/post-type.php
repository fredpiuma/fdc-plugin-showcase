<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'fdcps_register_post_type' );
add_action( 'init', 'fdcps_register_taxonomy' );
add_action( 'init', 'fdcps_register_meta' );

function fdcps_register_post_type() {
	register_post_type(
		FDCPS_POST_TYPE,
		array(
			'labels'        => array(
				'name'               => 'Plugins',
				'singular_name'      => 'Plugin',
				'menu_name'          => 'Meus plugins',
				'add_new'            => 'Adicionar plugin',
				'add_new_item'       => 'Adicionar plugin',
				'edit_item'          => 'Editar plugin',
				'new_item'           => 'Novo plugin',
				'view_item'          => 'Ver plugin',
				'view_items'         => 'Ver plugins',
				'search_items'       => 'Buscar plugins',
				'not_found'          => 'Nenhum plugin encontrado',
				'not_found_in_trash' => 'Nenhum plugin na lixeira',
				'all_items'          => 'Todos os plugins',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => false, // A listagem é a página /plugins-wordpress-woocommerce/ (Loop Grid).
			'rewrite'       => array( 'slug' => 'plugins', 'with_front' => false ),
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-admin-plugins',
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'elementor' ),
		)
	);
}

function fdcps_register_taxonomy() {
	register_taxonomy(
		FDCPS_TAXONOMY,
		FDCPS_POST_TYPE,
		array(
			'labels'            => array(
				'name'          => 'Tipos de plugin',
				'singular_name' => 'Tipo de plugin',
				'menu_name'     => 'Tipos',
				'add_new_item'  => 'Adicionar tipo',
				'edit_item'     => 'Editar tipo',
			),
			// Só organiza os plugins (eyebrow do card); sem páginas próprias, fora do sitemap.
			'public'            => false,
			'publicly_queryable'=> false,
			'show_ui'           => true,
			'show_in_nav_menus' => false,
			'show_tagcloud'     => false,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => false,
		)
	);
}

/**
 * Campos do plugin. Registrados como post meta nativo (REST incluso),
 * então funcionam mesmo sem o SCF; o SCF só fornece a tela de edição.
 */
function fdcps_meta_keys() {
	return array(
		'plugin_repo'            => 'Repositório no GitHub (ex.: custom-installments-for-woocommerce)',
		'plugin_slug'            => 'Slug do plugin / nome do .zip, se diferente do repositório',
		'plugin_versao'          => 'Versão (deixe vazio para pegar do último release)',
		'plugin_req_wp'          => 'WordPress mínimo',
		'plugin_req_wc'          => 'WooCommerce mínimo',
		'plugin_req_php'         => 'PHP mínimo',
		'plugin_compatibilidade' => 'Compatibilidade',
		'plugin_zip_url'         => 'URL do .zip (sobrescreve o link automático)',
	);
}

function fdcps_register_meta() {
	foreach ( array_keys( fdcps_meta_keys() ) as $key ) {
		register_post_meta(
			FDCPS_POST_TYPE,
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'plugin_zip_url' === $key ? 'esc_url_raw' : 'sanitize_textarea_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}

/* Garantia extra: a taxonomia nunca entra no sitemap do Yoast. */
add_filter(
	'wpseo_sitemap_exclude_taxonomy',
	function ( $exclude, $taxonomy ) {
		return FDCPS_TAXONOMY === $taxonomy ? true : $exclude;
	},
	10,
	2
);

/* /plugins/ (base das URLs) leva para a página de listagem com 301. */
add_action(
	'template_redirect',
	function () {
		global $wp;
		if ( 'plugins' !== trim( (string) $wp->request, '/' ) ) {
			return;
		}
		$url = apply_filters( 'fdcps_listing_url', home_url( '/plugins-wordpress-woocommerce/' ) );
		wp_safe_redirect( $url, 301, 'FDC Plugin Showcase' );
		exit;
	},
	0
);
