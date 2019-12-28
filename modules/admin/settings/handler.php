<?php

namespace IPS\auth0\modules\admin\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * handler
 */
class _handler extends \IPS\Dispatcher\Controller
{
	/**
	 * Execute
	 *
	 * @return	void
	 */
	public function execute()
	{
		// Call parent
		parent::execute();
	}

	/**
	 * Redirect User to Login Handlers
	 *
	 * @return	void
	 */
	protected function manage()
	{
	    // If we've created a login handler
        if ( $handler = \IPS\Login\Handler::findMethod( 'IPS\auth0\Login\Handler\Auth0' ) )
        {
            // Forward request to login handler page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=core&module=settings&controller=login' )->setQueryString( array( 'do' => 'form', 'id' => $handler->id ) ) );
        }

        // None created
        else
        {
            // Just redirect to general handler page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=core&module=settings&controller=login' ) );
        }
	}
}