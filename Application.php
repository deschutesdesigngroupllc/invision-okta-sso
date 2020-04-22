<?php

/**
 * @brief		OIDC Single Sign-On Application Class
 * @author		<a href='https://www.deschutesdesigngroup.com'>Deschutes Design Group LLC</a>
 * @copyright	(c) 2019 Deschutes Design Group LLC
 * @package		Invision Community
 * @subpackage	OIDC Single Sign-On
 * @since		07 Jul 2019
 * @version		
 */
 
namespace IPS\oidc;

require_once \IPS\ROOT_PATH . '/applications/oidc/interface/vendor/autoload.php';

/**
 * OIDC Single Sign-On Application Class
 */
class _Application extends \IPS\Application
{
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