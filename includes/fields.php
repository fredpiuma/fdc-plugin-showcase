<?php
defined( 'ABSPATH' ) || exit;

/**
 * Grupo de campos no SCF (Secure Custom Fields), registrado em código
 * para a estrutura ficar versionada no plugin e não só no banco.
 */
add_action( 'acf/init', 'fdcps_register_field_group' );

function fdcps_register_field_group() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$text = function ( $name, $label, $args = array() ) {
		return array_merge(
			array(
				'key'   => 'field_fdcps_' . $name,
				'name'  => $name,
				'label' => $label,
				'type'  => 'text',
			),
			$args
		);
	};

	acf_add_local_field_group(
		array(
			'key'                   => 'group_fdcps_plugin',
			'title'                 => 'Dados do plugin',
			'position'              => 'acf_after_title',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'active'                => true,
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => FDCPS_POST_TYPE,
					),
				),
			),
			'fields'                => array(
				$text( 'plugin_repo', 'Repositório no GitHub', array(
					'required'     => 1,
					'placeholder'  => 'custom-installments-for-woocommerce',
					'instructions' => 'Só o nome do repositório em github.com/' . FDCPS_GITHUB_USER . '/',
					'wrapper'      => array( 'width' => '50' ),
				) ),
				$text( 'plugin_slug', 'Slug do plugin (nome do .zip)', array(
					'placeholder'  => 'Vazio = igual ao repositório',
					'instructions' => 'Preencha só se o .zip do release tiver outro nome. Ex.: wc-rastreio-frenet',
					'wrapper'      => array( 'width' => '50' ),
				) ),
				$text( 'plugin_versao', 'Versão', array(
					'placeholder'  => 'Automática',
					'instructions' => 'Vazio = tag do último release no GitHub.',
					'wrapper'      => array( 'width' => '25' ),
				) ),
				$text( 'plugin_req_wp', 'WordPress mínimo', array(
					'placeholder' => '6.2',
					'wrapper'     => array( 'width' => '25' ),
				) ),
				$text( 'plugin_req_wc', 'WooCommerce mínimo', array(
					'placeholder'  => '8.0',
					'instructions' => 'Vazio se não depende do WooCommerce.',
					'wrapper'      => array( 'width' => '25' ),
				) ),
				$text( 'plugin_req_php', 'PHP mínimo', array(
					'placeholder' => '7.4',
					'wrapper'     => array( 'width' => '25' ),
				) ),
				array(
					'key'          => 'field_fdcps_plugin_compatibilidade',
					'name'         => 'plugin_compatibilidade',
					'label'        => 'Compatibilidade',
					'type'         => 'textarea',
					'rows'         => 3,
					'new_lines'    => '',
					'placeholder'  => 'Fluid Checkout, CartFlows, HPOS',
					'instructions' => 'Um item por linha ou separados por vírgula.',
				),
				array(
					'key'          => 'field_fdcps_plugin_zip_url',
					'name'         => 'plugin_zip_url',
					'label'        => 'URL do .zip (opcional)',
					'type'         => 'url',
					'instructions' => 'Só para casos especiais. Vazio = github.com/' . FDCPS_GITHUB_USER . '/{repo}/releases/latest/download/{slug}.zip',
				),
			),
		)
	);
}
