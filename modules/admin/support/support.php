<?php


namespace IPS\auth0\modules\admin\support;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * support
 */
class _support extends \IPS\Dispatcher\Controller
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
	 * Support
	 *
	 * @return	void
	 */
	protected function manage()
	{
		// Redirect to support ticket
        \IPS\Output::i()->redirect( \IPS\Http\Url::external( 'https://www.deschutesdesigngroup.com/support' ) );
	}

    /**
     * Forums
     *
     * @return	void
     */
    protected function forums()
    {
        // Redirect to support ticket
        \IPS\Output::i()->redirect( \IPS\Http\Url::external( 'https://community.deschutesdesigngroup.com/' ) );
    }

    /**
     * Auth0 Documentation
     *
     * @return	void
     */
    protected function auth0()
    {
        // Redirect to support ticket
        \IPS\Output::i()->redirect( \IPS\Http\Url::external( 'https://auth0.com/docs' ) );
    }
}