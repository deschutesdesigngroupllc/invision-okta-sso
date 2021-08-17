<?php

/**
 * @brief		Okta Single-Sign On (SSO)
 * @author		<a href='https://www.deschutesdesigngroup.com'>Deschutes Design Group LLC</a>
 * @copyright	(c) 2019 Deschutes Design Group LLC
 * @package		Invision Community
 * @subpackage	Okta Single Sign-On (SSO)
 * @since		07 Jul 2019
 * @version		
 */
 
namespace IPS\okta;

/**
 * Okta Single Sign-On (SSO) Application Class
 */
class _Application extends \IPS\Application
{
	/**
	 * _Application constructor.
	 */
	public function __construct()
	{
		// Load vendor library
		require_once static::getRootPath() . '/applications/okta/sources/vendor/autoload.php';
	}

	/**
	 * [Node] Get Icon for tree
	 *
	 * @note    Return the class for the icon (e.g. 'globe')
	 * @return    string|null
	 */
	protected function get__icon()
	{
		// Return the application icon
		return 'sign-in';
	}
}