<?php

namespace IPS\oidc\Integration;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

class _Okta extends \IPS\oidc\Integration\Provider
{
	public function canDelete()
	{
		// Prevent deleting this provider
		return TRUE;
	}
}