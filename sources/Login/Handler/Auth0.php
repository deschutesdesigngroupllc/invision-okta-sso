<?php

namespace IPS\auth0\Login\Handler;

use Auth0\SDK\API\Authentication;
use Auth0\SDK\Exception\CoreException;
use Auth0\SDK\Exception\InvalidTokenException;

class _Auth0 extends \IPS\Login\Handler\OAuth2\Custom
{
    /**
     * @brief	Can we have multiple instances of this handler?
     */
    public static $allowMultiple = FALSE;

    /**
     * Get title
     *
     * @return	string
     */
    public static function getTitle()
    {
        // The login handler title
        return 'auth0_login_handler';
    }

    /**
     * Get the button color
     *
     * @return	string
     */
    public function buttonColor()
    {
        // The button collor
        return '#353C41';
    }

    /**
     * Get the button icon
     *
     * @return	string
     */
    public function buttonIcon()
    {
        // The button icon
        return 'sign-in';
    }

    /**
     * Get button text
     *
     * @return	string
     */
    public function buttonText()
    {
        // The button text
        return 'auth0_login';
    }

    /**
     * Grant Type
     *
     * @return	string
     */
    protected function grantType()
    {
        // Grant type is a authorization code
        return 'authorization_code';
    }

    /**
     * Get scopes to request
     *
     * @param	array|NULL	$additional	Any additional scopes to request
     * @return	array
     */
    public function scopesToRequest( $additional=NULL )
    {
        // Return our scopes
        return array( 'openid', 'profile', 'email', 'offline_access' );
    }

    /**
     * Authorized scopes
     *
     * @return	array|NULL
     */
    public function authorizedScopes( \IPS\Member $member )
    {
        if ( !( $link = $this->_link( $member ) ) )
        {
            return NULL;
        }

        return $link['token_scope'] ? json_decode( $link['token_scope'] ) : NULL;
    }

    /**
     * Authorization Endpoint
     *
     * @param	\IPS\Login	$login	The login object
     * @return	\IPS\Http\Url
     */
    protected function authorizationEndpoint( \IPS\Login $login )
    {
        // Return the authorization endpoing
        return \IPS\Http\Url::external('https://' . \IPS\auth0\Manager\Configuration::i()->domain . '/authorize');
    }

    /**
     * Token Endpoint
     *
     * @return	\IPS\Http\Url
     */
    protected function tokenEndpoint()
    {
        // Return the token endpoint
        return \IPS\Http\Url::external('https://' . \IPS\auth0\Manager\Configuration::i()->domain . '/oauth/token');
    }

    /**
     * User Info Endpoint
     *
     * @return	\IPS\Http\Url
     */
    protected function userInfoEndpoint()
    {
        // Return the userinfo endpoint
        return \IPS\Http\Url::external('https://' . \IPS\auth0\Manager\Configuration::i()->domain . '/userinfo');
    }

    /**
     * Redirection Endpoint
     *
     * @return	\IPS\Http\Url
     */
    protected function redirectionEndpoint()
    {
        // Set the redirect endpoint
        return \IPS\Http\Url::internal( 'oauth/callback/', 'none' );
    }

    /**
     * Get user's profile photo
     * May return NULL if server doesn't support this
     *
     * @param	\IPS\Member	$member	Member
     * @return	\IPS\Http\Url|NULL
     * @throws	\IPS\Login\Exception	The token is invalid and the user needs to reauthenticate
     * @throws	\DomainException		General error where it is safe to show a message to the user
     * @throws	\RuntimeException		Unexpected error from service
     */
    public function userIdToken( \IPS\Member $member )
    {
        // Try and get our link
        if ( !( $link = $this->_link( $member ) ) OR ( $link['token_expires'] and $link['token_expires'] < time() ) OR !isset( $link['token_id_token'] ) )
        {
            // Unable to or its expired and we couldn't refresh it
            throw new \IPS\Login\Exception( NULL, \IPS\Login\Exception::INTERNAL_ERROR );
        }

        // Return the token
        return $link['token_id_token'];
    }

    /**
     * Process an Access Token
     *
     * Takes the response from the token exchange and performs an email
     * verification check before trying to associate the remote user with
     * a local user.
     *
     * @param	\IPS\Login	$login			The login object
     * @param	array		$accessToken	The response from the token exchange
     * @return	\IPS\Member
     * @throws	\IPS\Login\Exception
     */
    protected function _processAccessToken( \IPS\Login $login, $accessToken )
    {
        // Make sure we have an ID token set
        if ( isset( $accessToken['id_token'] ) )
        {
            // Make sure the email has been verified first
            $tokenDecoded = \IPS\auth0\Manager\Helper::decodeIdToken( $accessToken[ 'id_token' ] );
            $userId = $tokenDecoded['sub'];

            // If it has been verified
            if ( !$tokenDecoded[ 'email_verified' ] OR empty( $tokenDecoded[ 'email_verified' ] ) OR $tokenDecoded[ 'email_verified' ] == '' AND \IPS\Settings::i()->auth0_settings_registration_email_verification )
            {
                // Store our tokens so we can retrieve them during the verification process
                $_SESSION['auth0_access_token'] = json_encode( $accessToken );
                $_SESSION['auth0_user_id'] = $userId;

                // Throw an exception
                $exception = new \IPS\Login\Exception( 'link_your_accounts_error', \IPS\auth0\Login\Exception::AUTH0_VALIDATE_EMAIL );
                $exception->handler = $this;
                throw $exception;
            }

            // Make sure we have a user id
            if ( $userId )
            {
                // Get our scope
                $scope = isset( $accessToken[ 'scope' ] ) ? explode( ' ', $accessToken[ 'scope' ] ) : $this->scopesIssued( $accessToken[ 'access_token' ] );

                // Look for existing login links
                try
                {
                    // Try and get any previous login links
                    $link = \IPS\Db::i()->select( '*', 'auth0_login_links', array( 'token_identifier=?', $userId ) )->first();
                    $member = \IPS\Member::load( $link[ 'token_member' ] );

                    // If they didnt finish the linking process
                    if ( !$link[ 'token_linked' ] OR !$member->member_id )
                    {
                        // Tell them to finish the linking process by throwing an underflow exception that will be caught below
                        throw new \UnderflowException;
                    }

                    // Set all other sessions not to active
                    \IPS\Db::i()->update( 'auth0_login_links', array( 'token_session_active' => 0 ), array( 'token_session_active=1 AND token_member=?', $member->member_id ) );

                    // Login link exists and is valid, lets update it with the new access token, expiration and ID token
                    $update = array(
                        'token_access_token'    => $accessToken[ 'access_token' ],
                        'token_expires'         => ( isset( $accessToken[ 'expires_in' ] ) ) ? ( time() + \intval( $accessToken[ 'expires_in' ] ) ) : NULL,
                        'token_id_token'        => $accessToken[ 'id_token' ],
                        'token_scope'           => $scope ? json_encode( $scope ) : NULL,
                        'token_refresh_token'   => isset( $accessToken['refresh_token'] ) ? $accessToken['refresh_token'] : NULL,
                        'token_session_active'  => 1 );

                    // Perform the updates
                    \IPS\Db::i()->update( 'auth0_login_links', $update, array( 'token_member=? AND token_identifier=?', $link[ 'token_member' ], $userId ) );

                    // And return the member
                    return $member;
                }

                // No login link exists or no member exists
                catch ( \UnderflowException $e )
                {
                    // Make sure we have a name and email from the ID token
                    if ( isset( $tokenDecoded['email'] ) )
                    {
                        // Get a name
                        $name = NULL;
                        try
                        {
                            // Try and get a name
                            $name = $this->authenticatedUserName( $accessToken['access_token'] );
                        }

                        // Unable to get name
                        catch ( \Exception $e ) {}

                        // Lets first try and create an account
                        try
                        {
                            // Create account with token data
                            $member = $this->createAccount( $name, $tokenDecoded['email'] );

                            // We were able to successfully create a user
                            \IPS\Db::i()->replace( 'auth0_login_links', array(
                                'token_member'          => $member->member_id,
                                'token_identifier'      => $userId,
                                'token_id_token'        => $accessToken[ 'id_token' ],
                                'token_linked'          => 1,
                                'token_access_token'    => $accessToken[ 'access_token' ],
                                'token_expires'         => isset( $accessToken[ 'expires_in' ] ) ? ( time() + \intval( $accessToken[ 'expires_in' ] ) ) : NULL,
                                'token_refresh_token'   => isset( $accessToken[ 'refresh_token' ] ) ? $accessToken[ 'refresh_token' ] : NULL,
                                'token_scope'           => $scope ? json_encode( $scope ) : NULL,
                                'token_session_active'  => 1 ) );

                            // Add in our sync options
                            if ( $syncOptions = $this->syncOptions( $member, TRUE ) )
                            {
                                // Loop through the options
                                $profileSync = array();
                                foreach ( $syncOptions as $option )
                                {
                                    // Add them to the array
                                    $profileSync[ $option ] = array( 'handler' => $this->id, 'ref' => NULL, 'error' => NULL );
                                }

                                // Save the members sync options
                                $member->profilesync = $profileSync;
                                $member->save();
                            }

                            // Return the member
                            return $member;
                        }

                        // We weren't able to create a member
                        catch ( \IPS\Login\Exception $exception )
                        {
                            //  If a member already exists
                            if ( $exception->getCode() === \IPS\Login\Exception::MERGE_SOCIAL_ACCOUNT )
                            {
                                // Store our tokens so we can retrieve them during the linking process
                                $_SESSION['auth0_access_token'] = json_encode( $accessToken );
                                $_SESSION['auth0_link_member'] = $exception->member->member_id;

                                // They need to perform a link as the member already exists by email
                                $e = new \IPS\Login\Exception( 'link_your_accounts_error', \IPS\auth0\Login\Exception::AUTH0_CREATE_LOCAL_LOGIN_LINK );
                                $e->handler = $this;
                                $e->member = $exception->member;
                                throw $e;
                            }

                            // Other exception
                            throw $exception;
                        }
                    }

                    // Email not set in ID token
                    else
                    {
                        // Log error
                        \IPS\Log::log( print_r( $tokenDecoded, TRUE ), 'auth0' );

                        // Throw error
                        throw new \IPS\Login\Exception( 'auth0_error_no_email', \IPS\Login\Exception::INTERNAL_ERROR );
                    }
                }
            }

            // We didnt get a remote id in the ID token
            else
            {
                // Log error
                \IPS\Log::log( print_r( $tokenDecoded, TRUE ), 'auth0' );

                // Throw error
                throw new \IPS\Login\Exception( 'auth0_error_no_remote_id', \IPS\Login\Exception::INTERNAL_ERROR );
            }
        }

        // No Id token was set
        else
        {
            // Log error
            \IPS\Log::log( print_r( $accessToken, TRUE ), 'auth0' );

            // Throw error
            throw new \IPS\Login\Exception( 'auth0_error_no_id_token', \IPS\Login\Exception::INTERNAL_ERROR );
        }
    }

    /**
     * Exchange authorization code for access token
     *
     * @param	string	$code	Authorization code
     * @return	array
     * @throws	\IPS\Login\Exception
     */
    protected function _exchangeAuthorizationCodeForAccessToken( $code )
    {
        // Get the access token
        $response = parent::_exchangeAuthorizationCodeForAccessToken( $code );

        // Make sure we get an id token in the authorization process
        if ( !isset( $response['id_token'] ) )
        {
            // Throw error
            \IPS\Log::log( print_r( $response, TRUE ), 'auth0' );

            // Throw error
            throw new \IPS\Login\Exception( 'auth0_error_no_id_token', \IPS\Login\Exception::INTERNAL_ERROR );
        }

        // Return the payload
        return $response;
    }

    /**
     * ACP Settings Form
     *
     * @return	array	List of settings to save - settings will be stored to core_login_methods.login_settings DB field
     * @code
     * @return array( 'savekey'    => new \IPS\Helpers\Form\[Type]( ... ), ... );
     * @endcode
     */
    public function acpForm()
    {
        // Create our return array
        $return = array();

        // Add the auth0 header
        $return[] = array( 'login_handler_oauth_settings', 'auth0_login_handler_info' );

        // Get the account management settings from the parent form
        $accountManagementSettings = array();
        $active = 'return';
        foreach ( parent::acpForm() as $k => $v )
        {
            if ( $v === 'account_management_settings' )
            {
                $active = 'accountManagementSettings';
            }

            // Make sure its an object
            if ( !\is_string( $v ) and !\is_array( $v ) )
            {
                // If it is one of the fields we want
                if ( $k == 'client_id' OR $k == 'client_secret' OR $k == 'update_name_changes' OR $k == 'name_field' )
                {
                    // Add it to the form
                    ${$active}[ $k ] = $v;
                }
            }
        }

        // Add the auth0 header
        $return[] = array( 'auth0_login_handler_settings' );

        // Our auth0 specific settings
        $return['auth0_domain'] = new \IPS\Helpers\Form\Url( 'auth0_domain', isset( $this->settings['auth0_domain'] ) ? (string) \IPS\Http\Url::external( $this->settings['auth0_domain'] ) : NULL, TRUE, array( 'placeholder' => 'https://www.example.auth0.com/' ) );
        $return['auth0_logout_redirect'] = new \IPS\Helpers\Form\Url( 'auth0_logout_redirect', isset( $this->settings['auth0_logout_redirect'] ) ? $this->settings['auth0_logout_redirect'] : NULL, TRUE, array( 'placeholder' => 'https://www.example.com/' ) );
        $return['auth0_custom_domain'] = new \IPS\Helpers\Form\Url( 'auth0_custom_domain', isset( $this->settings['auth0_custom_domain'] ) ? (string) \IPS\Http\Url::external( $this->settings['auth0_custom_domain'] ) : NULL, FALSE, array( 'placeholder' => 'https://www.login.example.com/' ) );
        $return['auth0_client_secret_base64'] = new \IPS\Helpers\Form\YesNo( 'auth0_client_secret_base64', $this->settings['auth0_client_secret_base64'], FALSE );
        $return['auth0_jwt_signing_signature'] = new \IPS\Helpers\Form\Radio( 'auth0_jwt_signing_signature', $this->settings['auth0_jwt_signing_signature'], FALSE, array( 'options' => array( 'HS256' => 'HS256', 'RS256' => 'RS256' ) ) );
        $return['auth0_full_logout'] = new \IPS\Helpers\Form\YesNo( 'auth0_full_logout', $this->settings['auth0_full_logout'], FALSE );

        // Add the account management settings
        $return[] = 'account_management_settings';
        foreach ( $accountManagementSettings as $k => $v )
        {
            // Skip UCP option
            if ( $k == 'show_in_ucp' ) continue;

            // Add to form
            $return[ $k ] = $v;
        }

        // Return the form settings
        return $return;
    }

    /**
     * Save Handler Settings
     *
     * @param	array	$values	Values from form
     * @return	array
     */
    public function acpFormSave( &$values )
    {
        // Format our save values
        $return = parent::acpFormSave( $values );

        // Auth0 settings
        $return['auth0_domain'] = (string) preg_replace('/^www\./', '', $return['auth0_domain']->data['host'] );
        $return['auth0_custom_domain'] = (string) preg_replace('/^www\./', '', $return['auth0_custom_domain']->data['host'] );
        $return['auth0_logout_redirect'] = (string) $return['auth0_logout_redirect'];

        // Profile fields
        $return['email_field'] = 'email';
        $return['photo_field'] = 'picture';
        $return['uid_field'] = 'sub';

        // OAuth endpoints
        $return['token_endpoint'] = (string) $this->tokenEndpoint();
        $return['authorization_endpoint'] = (string) $this->authorizationEndpoint( new \IPS\Login );
        $return['user_endpoint'] = (string) $this->userInfoEndpoint();

        // Sync options
        $return['update_email_changes'] = 'force';

        // Return the settings
        return $return;
    }

    /**
     * @brief	Cached links
     */
    protected $_cachedLinks = array();

    /**
     * Get link
     *
     * @param	\IPS\Member	$member	Member
     * @return	array
     */
    protected function _link( \IPS\Member $member )
    {
        // If we don't have a cached link
        if ( !isset( $this->_cachedLinks[ $member->member_id ] ) )
        {
            // Try and fetch if from the database
            try
            {
                // Get the users links
                $links = \IPS\Db::i()->select( '*', 'auth0_login_links', array( 'token_member=? AND token_linked=1', $member->member_id ), NULL, NULL, NULL, NULL, \IPS\Db::SELECT_FROM_WRITE_SERVER );

                // Loop through links
                foreach ( $links as $possibleLinks )
                {
                    // If any of them are active
                    if ( $possibleLinks['token_session_active'] == 1 )
                    {
                        // We want the one that is active
                        $link = $possibleLinks;
                    }
                }

                // If we still don't have a link
                if ( !$link )
                {
                    // I guess we'll just get the first one
                    $link = array_shift( array_values( iterator_to_array ( $links ) ) );
                }

                // If the access token is old and we have a refresh token
                if ( $link and $link['token_expires'] and $link['token_expires'] < time() and $link['token_refresh_token'] )
                {
                    // Perform a refresh token exchange
                    $newAccessToken =  $this->_authenticatedRequest( $this->tokenEndpoint(), array(
                        'grant_type'	=> 'refresh_token',
                        'refresh_token'	=> $link['token_refresh_token'],
                    ) )->decodeJson();

                    // If we get an error
                    if ( isset( $newAccessToken['error'] ) or !isset( $newAccessToken['access_token'] ) or ( isset( $newAccessToken['token_type'] ) and mb_strtolower( $newAccessToken['token_type'] ) !== 'bearer' ) )
                    {
                        // Log the error
                        \IPS\Log::log( print_r( $newAccessToken, TRUE ), 'oauth' );

                        // Remove our refresh token because obviously that didnt work
                        \IPS\Db::i()->update( 'auth0_login_links', array( 'token_refresh_token' => NULL ), array( 'token_member=? AND token_session_active=1 AND token_linked=1', $member->member_id, $link['token_identifier'] ) );

                        // Return what we got
                        return $link;
                    }

                    // Compose our update array
                    $update = array();
                    if ( isset( $newAccessToken['access_token'] ) )
                    {
                        // We got a new access token
                        $update['token_access_token'] = $newAccessToken['access_token'];
                    }
                    if ( isset( $newAccessToken['expires_in'] ) )
                    {
                        // Update when the new access token expires
                        $update['token_expires'] = ( time() + $newAccessToken['expires_in'] );
                    }
                    if ( isset( $newAccessToken['refresh_token'] ) )
                    {
                        // If we asked for another refresh token
                        $update['token_refresh_token'] = $newAccessToken['refresh_token'];
                    }
                    if ( isset( $newAccessToken['id_token'] ) )
                    {
                        // We got a new ID token
                        $update['token_id_token'] = $newAccessToken['id_token'];
                    }

                    // Loop through each item we just updated
                    foreach ( $update as $k => $v )
                    {
                        // Set it in the cache
                        $link[ $k ] = $v;
                        $this->_cachedLinks[ $member->member_id ][ $k ] = $v;
                    }

                    // Update the database with the new access token and ID token
                    \IPS\Db::i()->update( 'auth0_login_links', $update, array( 'token_member=? AND token_identifier=?', $member->member_id, $link['token_identifier'] ) );
                }
            }

            // Unable to find it it
            catch ( \UnderflowException $e )
            {
                // Set it to null
                $link = NULL;
            }
        }

        // Cache what we got
        $this->_cachedLinks[ $member->member_id ] = $link;

        // Return the login link
        return $link;
    }

    /**
     * Link Account
     *
     * @param	\IPS\Member	$member		The member
     * @param	mixed		$details	Details as they were passed to the exception
     *
     * @return	void
     * @throws InvalidTokenException
     * @throws CoreException
     */
    public function completeLink( \IPS\Member $member, $details )
    {
        // Decode our token
        try
        {
            // Decode the token
            $tokenDecoded = \IPS\auth0\Manager\Helper::decodeIdToken( $details['id_token'] );

            // Insert our login link
            \IPS\Db::i()->replace( 'auth0_login_links', array(
                'token_member'			=> $member->member_id,
                'token_identifier'		=> $tokenDecoded['sub'],
                'token_linked'			=> 1,
                'token_access_token'	=> $details['access_token'],
                'token_refresh_token'   => isset( $details['refresh_token'] ) ? $details['refresh_token'] : NULL,
                'token_id_token'        => $details['id_token'],
                'token_expires'			=> isset( $details['expires_in'] ) ? ( time() + \intval( $details['expires_in'] ) ) : NULL,
                'token_scope'			=> json_encode( explode( ' ', $details['scope'] )  ),
                'token_session_active'  => 1
            ) );

            // Log the transaction
            $member->logHistory( 'core', 'social_account', array(
                'service'		=> static::getTitle(),
                'handler'		=> $this->id,
                'account_id'	=> $this->userId( $member ),
                'account_name'	=> $this->userProfileName( $member ),
                'linked'		=> TRUE,
            ) );
        }

        // Catch any core exceptions
        catch ( CoreException $exception )
        {
            // Log error
            \IPS\Log::log( print_r( $details, TRUE ), 'auth0' );

            // Re-throw the error
            throw $exception;
        }

        // Catch invalid token exceptions
        catch ( InvalidTokenException $exception )
        {
            // Log error
            \IPS\Log::log( print_r( $details, TRUE ), 'auth0' );

            // Re-throw the error
            throw $exception;
        }
    }

    /**
     * Unlink Account
     *
     * @param	\IPS\Member	$member		The member or NULL for currently logged in member
     * @return	void
     */
    public function disassociate( \IPS\Member $member = NULL, $userId = NULL )
    {
        // If we have a user ID, just unlink that one
        if ( $userId )
        {
            // Try and get the member for the user ID
            try
            {
                // Get the member for the userId
                $member = \IPS\Member::load( \IPS\Db::i()->select( 'token_member', 'auth0_login_links', array( 'token_identifier=? ', $userId ) )->first() );
                $member = $member->member_id ? $member : NULL;
            }

            // Unable to get the member
            catch ( \UnderflowException $e ) {};
        }

        // If we have a member, else just get the logged in member
        $member = $member ?: \IPS\Member::loggedIn();

        // Try and get their user ID and profile name for logging purposes
        try
        {
            // Try and get their user id and profile name
            $userId		= $this->userId( $member );
            $userName	= $this->userProfileName( $member );
        }

        // Unable
        catch( \IPS\Login\Exception $e )
        {
            // Unable to get their profile name
            $userId		= NULL;
            $userName	= NULL;
        }

        // Log the disassociation
        $member->logHistory( 'core', 'social_account', array(
            'service'		=> static::getTitle(),
            'handler'		=> $this->id,
            'account_id'	=> $userId,
            'account_name'	=> $userName,
            'linked'		=> FALSE,
        ) );

        // Again, if we have a user id
        if ( $userId )
        {
            // Delete the just the specific user id link
            \IPS\Db::i()->delete( 'auth0_login_links', array( 'token_identifier=? ', $userId ) );
        }

        // We don't have a user if
        else
        {
            // Just delete all login links for the member
            \IPS\Db::i()->delete( 'auth0_login_links', array( 'token_member=?', $member->member_id ) );
        }
    }

    /**
     * @brief	Cached user data
     */
    protected $_cachedUserData = array();

    /**
     * Get user data
     *
     * @param	string	$accessToken	Access Token
     * @throws	\IPS\Login\Exception	The token is invalid and the user needs to reauthenticate
     * @throws	\RuntimeException		Unexpected error from service
     */
    protected function _userData( $accessToken, $expectedParam = NULL )
    {
        // Check our cache first
        if ( !isset( $this->_cachedUserData[ $accessToken ] ) )
        {
            // Get the information from their ID token
            try
            {
                /* Try the most sensible way first */ /* <--- The MOST sensible way would have been to store the ID token from the beginning */
                $token = \IPS\Db::i()->select( 'token_id_token', 'auth0_login_links', array( 'token_access_token=?', $accessToken ) )->first();

                // Try and decode the token
                try
                {
                    // Store the data
                    $this->_cachedUserData[ $accessToken ] = \IPS\auth0\Manager\Helper::decodeIdToken( $token );
                }

                // Can't decode the token
                catch ( InvalidTokenException $e ) {}
                catch ( CoreException $e ) {}
            }

            // Unable to find based on access token
            catch ( \UnderflowException $e ) {}
        }

        // Let the parent method finish the rest
        return parent::_userData( $accessToken, $expectedParam );
    }

    /**
     * Things which must be synced if a member is using this handler
     *
     * @return	array
     */
    public function forceSync()
    {
        // The items we want to force sync between auth0 and IPB
        return array( 'email', 'photo' );
    }

    /**
     * Has any sync options
     *
     * @return	bool
     */
    public function hasSyncOptions()
    {
        // We have sync options
        return TRUE;
    }

    /**
     * Syncing Options
     *
     * @param	\IPS\Member	$member			The member we're asking for (can be used to not show certain options iof the user didn't grant those scopes)
     * @param	bool		$defaultOnly	If TRUE, only returns which options should be enabled by default for a new account
     * @return	array
     */
    public function syncOptions( \IPS\Member $member, $defaultOnly = FALSE )
    {
        // Create our array of sync options
        $return = array( 'email', 'photo' );

        // Doo we have a custom name field set
        if ( isset( $this->settings['name_field'] ) and $this->settings['name_field'] and isset( $this->settings['update_name_changes'] ) and $this->settings['update_name_changes'] === 'optional' )
        {
            // Add name to
            $return[] = 'name';
        }

        // Return the options
        return $return;
    }

    /**
     * Show in Account Settings?
     *
     * @param	\IPS\Member|NULL	$member	The member, or NULL for if it should show generally
     * @return	bool
     */
    public function showInUcp( \IPS\Member $member = NULL )
    {
        // Do not show in UCP
        return FALSE;
    }

    /**
     * Can Process Profile Sync
     *
     * @param	\IPS\Member	$member	Member
     * @return	bool
     */
    public function canProcess( \IPS\Member $member )
    {
        // Yes we want to process syncs
        return TRUE;
    }
}