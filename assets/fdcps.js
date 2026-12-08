/* FDC Plugin Showcase — botão de copiar e evento de download */
( function () {
	var CHECK = '<svg class="fdcps-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>';

	function fallbackCopy( text ) {
		var ta = document.createElement( 'textarea' );
		ta.value = text;
		ta.setAttribute( 'readonly', '' );
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild( ta );
		ta.select();
		var ok = false;
		try { ok = document.execCommand( 'copy' ); } catch ( e ) {}
		document.body.removeChild( ta );
		return ok ? Promise.resolve() : Promise.reject();
	}

	function copy( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text ).catch( function () { return fallbackCopy( text ); } );
		}
		return fallbackCopy( text );
	}

	function track( name, params ) {
		if ( typeof window.gtag === 'function' ) {
			window.gtag( 'event', name, params );
		} else if ( Array.isArray( window.dataLayer ) ) {
			window.dataLayer.push( Object.assign( { event: name }, params ) );
		}
	}

	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest( '[data-fdcps-copy]' );
		if ( btn ) {
			var original = btn.getAttribute( 'data-fdcps-html' ) || btn.innerHTML;
			btn.setAttribute( 'data-fdcps-html', original );
			copy( btn.getAttribute( 'data-fdcps-copy' ) ).then( function () {
				btn.classList.add( 'is-copied' );
				btn.innerHTML = CHECK + '<span class="fdcps-cli__label">Copiado</span>';
				btn.setAttribute( 'aria-label', 'Comando copiado' );
				track( 'plugin_cli_copy', { plugin: ( btn.getAttribute( 'data-fdcps-copy' ).match( /download\/([^/]+)\.zip/ ) || [] )[ 1 ] || '' } );
				clearTimeout( btn._fdcpsT );
				btn._fdcpsT = setTimeout( function () {
					btn.classList.remove( 'is-copied' );
					btn.innerHTML = original;
					btn.setAttribute( 'aria-label', 'Copiar comando' );
				}, 2000 );
			}, function () {
				// Sem permissão de área de transferência: seleciona o texto para o usuário copiar.
				var code = btn.parentNode.querySelector( '.fdcps-cli__code' );
				if ( code ) {
					var r = document.createRange();
					r.selectNodeContents( code );
					var s = window.getSelection();
					s.removeAllRanges();
					s.addRange( r );
				}
			} );
			return;
		}

		var dl = e.target.closest( '[data-fdcps-download]' );
		if ( dl ) {
			track( 'plugin_download', { plugin: dl.getAttribute( 'data-fdcps-download' ) } );
		}
	} );
} )();
