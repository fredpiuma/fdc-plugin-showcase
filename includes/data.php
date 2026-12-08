<?php
defined( 'ABSPATH' ) || exit;

/**
 * Último release do repositório, com cache.
 * Sucesso: 12h. Erro de rede/limite da API: 1h (e o link padrão continua sendo usado).
 *
 * @return array{status:string,tag?:string,date?:string,url?:string,assets?:string[]}
 */
function fdcps_github_release( $repo ) {
	$repo = sanitize_title( $repo );
	if ( '' === $repo ) {
		return array( 'status' => 'error' );
	}

	$user = apply_filters( 'fdcps_github_user', FDCPS_GITHUB_USER );
	$key  = 'fdcps_rel_' . md5( $user . '/' . $repo );
	$data = get_transient( $key );
	if ( is_array( $data ) ) {
		return $data;
	}

	$response = wp_remote_get(
		"https://api.github.com/repos/{$user}/{$repo}/releases/latest",
		array(
			'timeout' => 6,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'fdc-plugin-showcase/' . FDCPS_VERSION . '; ' . home_url(),
			),
		)
	);

	$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );

	if ( 200 === $code ) {
		$json = json_decode( wp_remote_retrieve_body( $response ), true );
		$data = array(
			'status' => 'ok',
			'tag'    => isset( $json['tag_name'] ) ? (string) $json['tag_name'] : '',
			'date'   => isset( $json['published_at'] ) ? (string) $json['published_at'] : '',
			'url'    => isset( $json['html_url'] ) ? (string) $json['html_url'] : '',
			'assets' => array_values( array_map(
				function ( $a ) {
					return (string) $a['name'];
				},
				isset( $json['assets'] ) && is_array( $json['assets'] ) ? $json['assets'] : array()
			) ),
		);
		set_transient( $key, $data, 12 * HOUR_IN_SECONDS );
	} elseif ( 404 === $code ) {
		$data = array( 'status' => 'none' ); // Repositório sem release publicado.
		set_transient( $key, $data, 6 * HOUR_IN_SECONDS );
	} else {
		$data = array( 'status' => 'error' );
		set_transient( $key, $data, HOUR_IN_SECONDS );
	}

	return $data;
}

function fdcps_flush_release_cache( $repo ) {
	$user = apply_filters( 'fdcps_github_user', FDCPS_GITHUB_USER );
	delete_transient( 'fdcps_rel_' . md5( $user . '/' . sanitize_title( $repo ) ) );
}

/**
 * Todos os dados prontos para exibir de um plugin.
 */
function fdcps_get( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	static $cache = array();
	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}

	$meta = function ( $k ) use ( $post_id ) {
		return trim( (string) get_post_meta( $post_id, $k, true ) );
	};

	$user = apply_filters( 'fdcps_github_user', FDCPS_GITHUB_USER );
	$repo = sanitize_title( $meta( 'plugin_repo' ) );
	$slug = sanitize_title( $meta( 'plugin_slug' ) );
	$slug = $slug ? $slug : $repo;

	$d = array(
		'id'         => $post_id,
		'repo'       => $repo,
		'slug'       => $slug,
		'github_url' => $repo ? "https://github.com/{$user}/{$repo}" : '',
		'zip_url'    => '',
		'cli'        => '',
		'versao'     => ltrim( $meta( 'plugin_versao' ), 'vV' ),
		'data'       => '',
		'req_wp'     => $meta( 'plugin_req_wp' ),
		'req_wc'     => $meta( 'plugin_req_wc' ),
		'req_php'    => $meta( 'plugin_req_php' ),
		'compat'     => array_values( array_filter( array_map( 'trim', preg_split( '/[\r\n,]+/', $meta( 'plugin_compatibilidade' ) ) ) ) ),
	);

	$manual_zip = $meta( 'plugin_zip_url' );

	if ( $repo ) {
		$rel = fdcps_github_release( $repo );

		if ( 'ok' === $rel['status'] ) {
			if ( '' === $d['versao'] ) {
				$d['versao'] = ltrim( $rel['tag'], 'vV' );
			}
			$d['data'] = $rel['date'];
		}

		if ( $manual_zip ) {
			$d['zip_url'] = $manual_zip;
		} elseif ( 'none' !== $rel['status'] ) {
			// Com release confirmado, só usa o link se o asset {slug}.zip existir.
			// Se a API falhou, assume o padrão (todos os repositórios publicam {slug}.zip).
			if ( 'error' === $rel['status'] || in_array( $slug . '.zip', $rel['assets'], true ) ) {
				$d['zip_url'] = "https://github.com/{$user}/{$repo}/releases/latest/download/{$slug}.zip";
			}
		}
	} elseif ( $manual_zip ) {
		$d['zip_url'] = $manual_zip;
	}

	if ( $d['zip_url'] ) {
		$d['cli'] = 'wp plugin install ' . $d['zip_url'] . ' --activate';
	}

	$cache[ $post_id ] = apply_filters( 'fdcps_plugin_data', $d, $post_id );
	return $cache[ $post_id ];
}
