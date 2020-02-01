<?php

namespace IPS\auth0\Manager;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
    header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
    exit;
}

class _Helper
{
    /**
     * Constructor
     *
     * _Helper constructor.
     */
    public function __construct() {}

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

            // If we are overriding the data
            if ( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_api_sync_users_overwrite'] )
            {
                // First perform an erase operation
                \IPS\auth0\Manager\Configuration::i()->management->users->update( $userId, array( 'user_metadata' => NULL, 'app_metadata' => NULL ) );
            }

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
            $profileData = array();

            // If we have profile fields
            if ( \count( $fields ) )
            {
                // Get our saved fields
                $fieldKeys = array_filter( iterator_to_array( \IPS\Db::i()->select( '*', 'auth0_pfields' )->setKeyField( 'pfield_id' )->setValueField( 'pfield_key' ) ) );
                $groupKeys = array_filter( iterator_to_array( \IPS\Db::i()->select( '*', 'auth0_pfields_groups' )->setKeyField( 'pfield_id' )->setValueField( 'pfield_key' ) ) );

                // Do we have any groups or fields with custom keys?
                if ( \count( $fieldKeys ) OR \count( $groupKeys ) )
                {
                    // Loop through our groups
                    foreach ( $fields as $groupId => $profileFields )
                    {
                        // Get our group id from the title string
                        $groupId = mb_substr( $groupId, mb_strlen( \IPS\core\ProfileFields\Group::$titleLangPrefix ) );

                        // Determine what our group key will be - whether it has a custom key or not
                        $groupKey = \in_array( $groupId, array_keys( $groupKeys ) ) ? $groupKeys[ $groupId ] : \IPS\core\ProfileFields\Group::$titleLangPrefix . $groupId;

                        // Is the group key in our profile data already?
                        if ( !\in_array( $groupKey, array_keys( $profileData ) ) )
                        {
                            // Add the key to our profile data
                            $profileData[ $groupKey ] = array();
                        }

                        // Loop through each field in the group
                        foreach ( $profileFields as $fieldId => $fieldValue )
                        {
                            // If the field has a custom key name
                            $fieldId = mb_substr( $fieldId, mb_strlen( \IPS\core\ProfileFields\Field::$titleLangPrefix ) );
                            if ( \in_array( $fieldId, array_keys( $fieldKeys ) ) )
                            {
                                // Is the field in our profile data already?
                                if ( !\in_array( $fieldId, array_keys( $profileData[ $groupKey ] ) ) )
                                {
                                    // Try and load the field type
                                    try
                                    {
                                        // Load the value
                                        $value = \IPS\core\ProfileFields\Field::load( $fieldId )->displayValue( $fieldValue );

                                        // Add to our profile data
                                        $profileData[ $groupKey ][ $fieldKeys[ $fieldId ] ] = $value;
                                    }

                                    // Unable to load field type
                                    catch ( \OutOfRangeException $e ) {}
                                }
                            }
                        }
                    }
                }
            }

            // Make sure we have an ID
            if ( $userId )
            {
                // Make sure to replace all language strings
                $member->language()->parseOutputForDisplay( $profileData );

                // Create our payload
                $payload = array(
                    'user_metadata' => array(
                        'name' => $member->name,
                        'email' => $member->email,
                        'birthday' => $member->birthday,
                        'status' => !empty( $status_mapped ) ? $status_mapped : NULL,
                        'profile' => $profileData ) ,
                    'app_metadata' => array(
                        'member_id' => $member->member_id,
                        'member_group_id' => $member->member_group_id,
                        'mgroup_others' => implode( ',', $member->mgroup_others )
                    )
                );

                // Remove all empty values from the array
                $finalPayload = array_filter( array_map('array_filter', $payload ) );

                // Call management API and update user metadata
                \IPS\auth0\Manager\Configuration::i()->management->users->update( $userId, $finalPayload );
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