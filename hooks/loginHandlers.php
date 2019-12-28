//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

abstract class auth0_hook_loginHandlers extends _HOOK_CLASS_
{
	/**
	 * Get all handler classes
	 *
	 * @return	array
	 */
	static public function handlerClasses()
	{
      	// Get parent classes
		$classes = parent::handlerClasses();
      
      	// Add our login handler
        $classes[] = 'IPS\auth0\Login\Handler\Auth0';

      	// Return the login handlers
      	return $classes;
	}
}