<?php
/**
 * @brief		File Storage Extension: Certificate
 * @author		<a href='https://www.invisioncommunity.com'>Invision Power Services, Inc.</a>
 * @copyright	(c) Invision Power Services, Inc.
 * @license		https://www.invisioncommunity.com/legal/standards/
 * @package		Invision Community
 * @subpackage	Okta Sign-On Integration (SSO)
 * @since		06 Apr 2020
 */

namespace IPS\okta\extensions\core\FileStorage;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * File Storage Extension: Certificate
 */
class _Certificate
{
	/**
	 * Count stored files
	 *
	 * @return	int
	 */
	public function count()
	{
		// We only have one certificate at a time
		return 1;
	}
	
	/**
	 * Move stored files
	 *
	 * @param	int			$offset					This will be sent starting with 0, increasing to get all files stored by this extension
	 * @param	int			$storageConfiguration	New storage configuration ID
	 * @param	int|NULL	$oldConfiguration		Old storage configuration ID
	 * @throws	\UnderflowException					When file record doesn't exist. Indicating there are no more files to move
	 * @return	void|int							An offset integer to use on the next cycle, or nothing
	 */
	public function move( $offset, $storageConfiguration, $oldConfiguration=NULL )
	{
		// Move the file
		\IPS\File::get( $oldConfiguration ?: 'okta_Certificate', \IPS\okta\Manager\Configuration::i()->loginHandler->settings['okta_certificate_url'] )->move( $storageConfiguration );
	}

	/**
	 * Check if a file is valid
	 *
	 * @param	string	$file		The file path to check
	 * @return	bool
	 */
	public function isValidFile( $file )
	{
		// It is valid
		return TRUE;
	}

	/**
	 * Delete all stored files
	 *
	 * @return	void
	 */
	public function delete()
	{
		// Delete the file
		$file = \IPS\File::get( 'okta_Certificate', \IPS\okta\Manager\Configuration::i()->loginHandler->settings['okta_certificate_url'] );
		$file->delete();
	}
}