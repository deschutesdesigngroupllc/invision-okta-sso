<?php

namespace IPS\auth0\modules\admin\settings;

use GuzzleHttp\Exception\ClientException;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * settings
 */
class _settings extends \IPS\Dispatcher\Controller
{
	/**
	 * Execute
	 *
	 * @return	void
	 */
	public function execute()
	{
	    // Check permissions
		\IPS\Dispatcher::i()->checkAcpPermission( 'settings_manage' );

		// Call parent
		parent::execute();
	}

	/**
	 * Manage Users
	 *
	 * @return	void
	 */
	protected function manage()
	{
        \IPS\auth0\Manager\Helper::updateUserData( \IPS\Member::load(17) );

        // Create our configuration form
        $form = new \IPS\Helpers\Form;

        // Registration
        $form->addHeader( 'auth0_settings_registration_header' );
        $form->addMessage( 'auth0_settings_registration_message' );
        $form->add( new \IPS\Helpers\Form\YesNo( 'auth0_settings_registration_email_verification', \IPS\Settings::i()->auth0_settings_registration_email_verification, TRUE ) );

        // Member Sync
        $form->addHeader( 'auth0_settings_sync_header' );
        $form->addMessage( 'auth0_settings_sync_message' );
        $form->add( new \IPS\Helpers\Form\YesNo( 'auth0_settings_sync_profile_information', \IPS\Settings::i()->auth0_settings_sync_profile_information, TRUE ) );
        $form->add( new \IPS\Helpers\Form\YesNo( 'auth0_settings_sync_profile_overwrite', \IPS\Settings::i()->auth0_settings_sync_profile_overwrite, TRUE ) );
        $form->add( new \IPS\Helpers\Form\YesNo( 'auth0_settings_sync_delete', \IPS\Settings::i()->auth0_settings_sync_delete, TRUE ) );

        // If the form has been submitted
        if ($values = $form->values() )
        {
            // Save as settings
            $form->saveAsSettings();
        }

        // Add profile fields button
        \IPS\Output::i()->sidebar['actions']['profile_fields'] = array(
            'icon' => 'user',
            'title' => 'auth0_settings_custom_profile_fields',
            'link' => \IPS\Http\Url::internal( 'app=core&module=membersettings&controller=profiles' )
        );

        // Output
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'menu__auth0_settings_settings' );
        \IPS\Output::i()->output = $form;
    }

    /**
     * Disassociate Account
     *
     * Disassociates a login link with a member's account
     */
    protected function disassociate()
    {
        // Make sure we have an ID to disassociate
        if ( isset( \IPS\Request::i()->id ) )
        {
            // Make sure the user confirms the disassociation
            \IPS\Request::i()->confirmedDelete();

            // Delete the account association
            \IPS\Db::i()->delete( 'auth0_login_links', array( 'token_identifier=?', \IPS\Request::i()->id ) );
        }
    }

    /**
     * View User Metadata
     */
    protected function user()
    {
        // Make sure we have an ID to view
        if ( isset( \IPS\Request::i()->id ) )
        {
            // Update our user
            $user = \IPS\auth0\Manager\Configuration::i()->management->users->get( \IPS\Request::i()->id );

            // Output the template
            \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'member', 'auth0', 'admin' )->userMetadata( json_encode( $user['user_metadata'], JSON_PRETTY_PRINT ) );
        }
    }

    /**
     * View App Metadata
     */
    protected function app()
    {
        // Make sure we have an ID to view
        if ( isset( \IPS\Request::i()->id ) )
        {
            // Update our user
            $user = \IPS\auth0\Manager\Configuration::i()->management->users->get( \IPS\Request::i()->id );

            // Output the template
            \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'member', 'auth0', 'admin' )->appMetadata( json_encode( $user['app_metadata'], JSON_PRETTY_PRINT ) );
        }
    }
}