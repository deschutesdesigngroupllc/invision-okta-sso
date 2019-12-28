<?php

namespace IPS\auth0\modules\admin\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * config
 */
class _config extends \IPS\Dispatcher\Controller
{
	/**
	 * Execute
	 *
	 * @return	void
	 */
	public function execute()
	{
	    // Check permissions
		\IPS\Dispatcher::i()->checkAcpPermission( 'config_manage' );

		// Call parent
		parent::execute();
	}

	/**
	 * Configure Auth0 API
	 *
	 * @return	void
	 */
	protected function manage()
	{
        // Settings form
        $form = new \IPS\Helpers\Form;

        // Machine to Machine Application
        $form->addHeader( 'auth0_settings_api_header' );
        $form->addMessage( 'auth0_settings_api_message' );
        $form->add( new \IPS\Helpers\Form\Text( 'auth0_settings_api_client_id', \IPS\Settings::i()->auth0_settings_api_client_id, TRUE ) );
        $form->add( new \IPS\Helpers\Form\Text( 'auth0_settings_api_client_secret', \IPS\Settings::i()->auth0_settings_api_client_secret, TRUE ) );
        $form->add( new \IPS\Helpers\Form\Text( 'auth0_settings_api_identifier', \IPS\Settings::i()->auth0_settings_api_identifier, TRUE, array( 'placeholder' => 'https://example.auth0.com/api/v2/') ) );

        // If the form has been submitted
        if ( $values = $form->values() )
        {
            // Save as settings
            $form->saveAsSettings();
        }

	    // Return template
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'menu__auth0_settings_config' );
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'settings', 'auth0', 'admin' )->config( $form );
	}

	protected function refresh()
    {
        // Refresh management API
        \IPS\auth0\Manager\Configuration::i()->setUpManagementApi( TRUE );

        // Redirect back to config
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=settings&controller=config' ), 'updated' );
    }
}