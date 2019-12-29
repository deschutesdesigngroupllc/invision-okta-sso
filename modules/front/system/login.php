<?php

namespace IPS\auth0\modules\front\system;

use Auth0\SDK\Exception\CoreException;
use Auth0\SDK\Exception\InvalidTokenException;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * login
 */
class _login extends \IPS\Dispatcher\Controller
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
	 * Start Authentication Process
	 *
	 * @return	void
	 */
	protected function manage()
	{
        // Don't cache for awhile so sessions work
        \IPS\Request::i()->setCookie( 'noCache', 1 );

        // Set our session location
        \IPS\Session::i()->setLocation( \IPS\Http\Url::internal( 'app=core&module=system&controller=login', NULL, 'login' ), array(), 'loc_logging_in' );

        // Redirect to login page telling it to process the login with our custom login handler
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=core&module=system&controller=login', 'front', 'login' )->setQueryString( array(
            'csrfKey' => \IPS\Session::i()->csrfKey,
            '_processLogin' => \IPS\auth0\Manager\Configuration::i()->loginHandler->id,
            'ref' => base64_encode( \IPS\Request::i()->referrer( FALSE, FALSE ) ?: \IPS\Http\Url::internal( '' ) ) ) ) , '', 303 );
	}

    /**
     * Link Accounts
     *
     * Presented when a member is trying to login when a login
     * link already exists for the member.
     */
	protected function link()
    {
        // Make sure we have details
        if ( !isset( $_SESSION['auth0_access_token'] ) OR !isset( $_SESSION['auth0_link_member'] ) )
        {
            // Redirect back to home page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( '' ) );
        }

        // Try and load our member were trying to link to
        $member = \IPS\Member::load( $_SESSION['auth0_link_member'] );

        // Make sure we have a member
        if ( !$member->member_id )
        {
            // Throw error
            \IPS\Log::log( print_r( $member, TRUE ), 'auth0' );

            // Throw error
            $error = new \Exception( \IPS\Member::loggedIn()->language()->addToStack( 'auth0_error_member_not_found_link' ) );
        }

        // Decode our token
        try
        {
            // Decode the token
            $accessToken = json_decode( $_SESSION['auth0_access_token'], TRUE );
            $tokenDecoded = \IPS\auth0\Manager\Helper::decodeIdToken( $accessToken['id_token'] );
        }

        // Catch any core exceptions
        catch ( CoreException $exception )
        {
            // Throw error
            $error = new \Exception( \IPS\Member::loggedIn()->language()->addToStack( 'auth0_error_invalid_token' ) );
        }

        // Catch invalid token exceptions
        catch ( InvalidTokenException $exception )
        {
            // Throw error
            $error = new \Exception( \IPS\Member::loggedIn()->language()->addToStack( 'auth0_error_invalid_token' ) );
        }

        // Create a form to handle the link
        $form = new \IPS\Helpers\Form;

        // Add some hidden values
        $form->hiddenValues['_processLogin'] = \IPS\auth0\Manager\Configuration::i()->loginHandler->id;

        // Set up form properties
        $form->class = 'ipsForm_fullWidth';

        // Add buttons
        $form->actionButtons = array();
        $form->addButton( 'auth0_link_accounts', 'submit', NULL, 'ipsButton ipsButton_primary ipsSpacer_top' );

        // If the form has been submitted
        if ( $values = $form->values() )
        {
            // Complete the link
            \IPS\auth0\Manager\Configuration::i()->loginHandler->completeLink( $member, $accessToken );

            // Get a destination to redirect to
            $destination = \IPS\Request::i()->referrer( FALSE, TRUE ) ?: \IPS\Http\Url::internal( '' );

            // Login success
            $success = new \IPS\Login\Success( $member, \IPS\auth0\Manager\Configuration::i()->loginHandler );
            $success->process();

            // Redirect to destination
            \IPS\Output::i()->redirect( $destination->setQueryString( '_fromLogin', 1 ) );
        }

        // Present linking screen
        \IPS\Output::i()->bodyClasses[] = 'ipsLayout_minimal';
        \IPS\Output::i()->sidebar['enabled'] = FALSE;
        \IPS\Output::i()->pageCaching = FALSE;
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('login');
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'system' )->link( $member, $tokenDecoded['picture'], $form, $error );
    }

    /**
     * Verify Account
     *
     * Presented when a member still needs to verify their email.
     */
    protected function verify()
    {
        // Make sure we have details
        if ( !isset( $_SESSION['auth0_user_id'] ) )
        {
            // Redirect back to home page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( '' ) );
        }

        // If resending verification email
        if ( \IPS\Request::i()->resend )
        {
            // Resend verification email
            \IPS\auth0\Manager\Helper::sendVerificationEmail( $_SESSION['auth0_user_id'] );

            // Unset cookie
            \IPS\Request::i()->setCookie( 'auth0_verify', NULL );

            // Redirect back to page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=verify', 'front', 'auth0_verify' ), 'auth0_message_verify_resend' );
        }

        // Present linking screen
        \IPS\Output::i()->bodyClasses[] = 'ipsLayout_minimal';
        \IPS\Output::i()->sidebar['enabled'] = FALSE;
        \IPS\Output::i()->pageCaching = FALSE;
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('login');
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'system' )->verify( \IPS\auth0\Manager\Configuration::i()->loginHandler );
    }

    /**
     * Display Error
     *
     * Shows an error that occurred during the oauth flow
     *
     * @return	void
     */
    protected function error()
    {
        // Output our error
        \IPS\Output::i()->bodyClasses[] = 'ipsLayout_minimal';
        \IPS\Output::i()->sidebar['enabled'] = FALSE;
        \IPS\Output::i()->pageCaching = FALSE;
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'auth0_error' );
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'system' )->error( \IPS\Request::i()->error, \IPS\Request::i()->error_description );
    }
}