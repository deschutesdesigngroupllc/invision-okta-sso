<?php

namespace IPS\auth0\Login;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
    header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
    exit;
}

/**
 * @brief	Auth0 Login Exception Class
 */
class _Exception extends \IPS\Login\Exception
{
    /**
     * @brief	We need to create a new auth0 login link
     */
    const AUTH0_CREATE_LOCAL_LOGIN_LINK = 1;

    /**
     * @brief	User needs to validate their email first
     */
    const AUTH0_VALIDATE_EMAIL = 2;
}