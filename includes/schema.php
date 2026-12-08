<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'fdcps_schema', 20 );

function fdcps_schema() {
	if ( ! is_singular( FDCPS_POST_TYPE ) ) {
		return;
	}

	$post = get_queried_object();
	$d    = fdcps_get( $post->ID );

	$reqs = array();
	if ( $d['req_wp'] ) {
		$reqs[] = 'WordPress ' . $d['req_wp'] . '+';
	}
	if ( $d['req_wc'] ) {
		$reqs[] = 'WooCommerce ' . $d['req_wc'] . '+';
	}
	if ( $d['req_php'] ) {
		$reqs[] = 'PHP ' . $d['req_php'] . '+';
	}

	$schema = array(
		'@context'            => 'https://schema.org',
		'@type'               => 'SoftwareApplication',
		'name'                => get_the_title( $post ),
		'description'         => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'url'                 => get_permalink( $post ),
		'applicationCategory' => 'DeveloperApplication',
		'operatingSystem'     => 'WordPress',
		'isAccessibleForFree' => true,
		'license'             => 'https://www.gnu.org/licenses/gpl-2.0.html',
		'offers'              => array(
			'@type'         => 'Offer',
			'price'         => '0',
			'priceCurrency' => 'BRL',
		),
		'author'              => array(
			'@type' => 'Person',
			'name'  => 'Frederico de Castro',
			'url'   => home_url( '/' ),
		),
	);

	if ( $d['versao'] ) {
		$schema['softwareVersion'] = $d['versao'];
	}
	if ( $d['data'] ) {
		$schema['dateModified'] = $d['data'];
	}
	if ( $d['zip_url'] ) {
		$schema['downloadUrl'] = $d['zip_url'];
	}
	if ( $d['github_url'] ) {
		$schema['sameAs'] = $d['github_url'];
	}
	if ( $reqs ) {
		$schema['softwareRequirements'] = implode( ', ', $reqs );
	}
	if ( has_post_thumbnail( $post ) ) {
		$schema['image'] = get_the_post_thumbnail_url( $post, 'full' );
	}

	echo "<script type=\"application/ld+json\">" . wp_json_encode( apply_filters( 'fdcps_schema', $schema, $post ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
