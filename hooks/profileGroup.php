//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_profileGroup extends _HOOK_CLASS_
{
    /**
     * [Node] Add/Edit Form
     *
     * @param	\IPS\Helpers\Form	$form	The form
     * @return	void
     */
    public function form( &$form )
    {
        // Execute the parent form
        parent::form( $form );

        // If this is not a new field
        if ( !$this->_new )
        {
            // Try and get our key
            try
            {
                // Search for key
                $key = \IPS\Db::i()->select( 'pfield_key', 'auth0_pfields_groups', array( 'pfield_id=?', $this->id ) )->first();
            }

                // Unable to find it
            catch ( \UnderflowException $exception )
            {
                // Set to null
                $key = NULL;
            }
        }

        // Add auth0 stuff
        $form->addHeader( 'auth0_pfield_settings' );
        $form->add( new \IPS\Helpers\Form\Text( 'auth0_pfield_key', $key, FALSE ) );
    }

	/**
	 * [Node] Format form values from add/edit form for save
	 *
	 * @param	array	$values	Values from the form
	 * @return	array
	 */
	public function formatFormValues( $values )
	{
        // If we have an auth0 metadata key
        if ( isset( $values['auth0_pfield_key'] ) )
        {
            // If this is a new profile field
            if ( $this->_new )
            {
                // Save it quick so we can get an ID
                $this->save();
            }

            // Replace the key in the database
            \IPS\Db::i()->replace( 'auth0_pfields_groups', array(
                'pfield_id' => $this->id,
                'pfield_key' => $values['auth0_pfield_key'] ) );

            // Unset the value
            unset( $values['auth0_pfield_key'] );
        }

        // Call parent
        return parent::formatFormValues( $values );
	}
}
