<?php

namespace IPS\auth0\Manager;

use Auth0\SDK\JWTVerifier;
use Firebase\JWT\JWT;

class _Helper
{
    /**
     * Constructor
     *
     * _Helper constructor.
     */
    public function __construct() {}

    /**
     * Decode ID Token
     *
     * Decodes a give Id token
     *
     * @param $idToken  The ID token needing decoding
     *
     * @return array
     * @throws \Auth0\SDK\Exception\CoreException
     * @throws \Auth0\SDK\Exception\InvalidTokenException
     */
    public static function decodeIdToken( $idToken = NULL )
    {
        // If we have an id token
        if ( $idToken )
        {
            // Set our approved token issuers
            $domain = \IPS\Http\Url::external( \IPS\auth0\Manager\Configuration::i()->domain );
            $domain = $domain->setScheme( 'https' );
            $domain = $domain->setPath( '/' );
            $issuer = array( $domain->__toString() );

            // Create jwt verifying object
            $jwtVerifier = new JWTVerifier([
                'valid_audiences' => [ \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['client_id'] ],
                'supported_algs' => [ \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_jwt_signing_signature'] ],
                'authorized_iss' => $issuer,
                'client_secret' => \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['client_secret'],
                'secret_base64_encoded' => \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_client_secret_base64']
            ]);

            // Add some leeway to prevent invalid id token errors
            JWT::$leeway = 120; // seconds

            // Return the decoded if token
            return (array) $jwtVerifier->verifyAndDecode( $idToken );
        }

        // Return nothing
        return NULL;
    }

    /**
     * Send Verification Email
     *
     * Sends a verification email to the specified User ID
     *
     * @param null $userId
     */
    public static function sendVerificationEmail( $userId = NULL )
    {
        // Make sure we have a user id
        if ( $userId )
        {
            // Send verification email
            \IPS\auth0\Manager\Configuration::i()->management->jobs->sendVerificationEmail( $userId );
        }
    }

    /**
     * Update User Data
     *
     * Sends the users profile data to Auth0
     *
     * @param \IPS\Member $member
     */
    public static function updateUserData( \IPS\Member $member )
    {
        // Attempt to change it
        try
        {
            // Try and get their ID
            $userId = \IPS\auth0\Manager\Configuration::i()->loginHandler->userId( $member );

            // If the member has status updates on
            if ( !$member->members_bitoptions['bw_no_status_update'] )
            {
                // Get status updates
                $status = iterator_to_array( \IPS\core\Statuses\Status::getItemsWithPermission( NULL, NULL, 10, 'read', \IPS\Content\Hideable::FILTER_AUTOMATIC, 0, $member ) );
                $status_mapped = array_map( function ( $status ) {
                    return array(
                        'id' => $status->id,
                        'date' => $status->date,
                        'content' => $status->content,
                        'replies' => $status->replies,
                    );
                }, $status );
            }

            // Get profile fields
            $fields = $member->profileFields();

            // If we have profile fields
            if ( \count( $fields ) )
            {
                // Get our saved fields
                $fieldKeys = iterator_to_array( \IPS\Db::i()->select( '*', 'auth0_pfields' )->setKeyField( 'pfield_id' )->setValueField( 'pfield_key' ) );
                $groupKeys = iterator_to_array( \IPS\Db::i()->select( '*', 'auth0_pfields_groups' )->setKeyField( 'pfield_id' )->setValueField( 'pfield_key' ) );

                // If we have any custom meta keys
                if ( \count( $fieldKeys ) )
                {
                    // Replace our keys
                    foreach ( $fields as $group_key => $group )
                    {
                        // If the field is one that has a custom meta key name
                        if ( \in_array( $groupId = mb_substr( $group_key, mb_strlen( \IPS\core\ProfileFields\Group::$titleLangPrefix ) ), array_keys( $groupKeys ) ) )
                        {
                            // Set our new group key so the loop below doesn't use the old one
                            $group_key = $groupKeys [ $groupId ];

                            // Reset the key in the fields array
                            $fields[ $group_key ] = $fields[ \IPS\core\ProfileFields\Group::$titleLangPrefix . $groupId ];
                            unset( $fields[ \IPS\core\ProfileFields\Group::$titleLangPrefix . $groupId ] );
                        }

                        // Loop through each field in the group
                        foreach ( $group as $field_key => $value )
                        {
                            // If the field is one that has a custom meta key name
                            if ( \in_array( $fieldId = mb_substr( $field_key, mb_strlen( \IPS\core\ProfileFields\Field::$titleLangPrefix ) ), array_keys( $fieldKeys ) ) )
                            {
                                // Replace the key in the array
                                $fields[ $group_key ][ $fieldKeys [ $fieldId ] ] = $group[ \IPS\core\ProfileFields\Field::$titleLangPrefix . $fieldId ];
                                unset( $fields[ $group_key ][ \IPS\core\ProfileFields\Field::$titleLangPrefix . $fieldId ] );
                            }
                        }
                    }
                }
            }

            // Make sure we have an ID
            if ( $userId )
            {
                // Make sure to replace all language strings
                $member->language()->parseOutputForDisplay( $fields );

                // Create our payload
                $payload = array(
                    'user_metadata' => array(
                        'name' => $member->name,
                        'email' => $member->email,
                        'birthday' => $member->birthday,
                        'status' => !empty( $status_mapped ) ? $status_mapped : NULL,
                        'profile' => $fields ) ,
                    'app_metadata' => array(
                        'member_id' => $member->member_id,
                        'member_group_id' => $member->member_group_id,
                        'mgroup_others' => implode( ',', $member->mgroup_others )
                    )
                );



                // Call management API and update user metadata
                \IPS\auth0\Manager\Configuration::i()->management->users->update( $userId, $payload );
            }
        }

        // Unable to change it
        catch ( \Exception $exception )
        {
            // Log any errors
            \IPS\Log::log( $exception, 'auth0' );
        }
    }
}