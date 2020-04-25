<?php

namespace IPS\oidc\Tasks;

/* To prevent PHP errors (extending class does not exist) revealing path */

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

class _Log extends \IPS\Patterns\ActiveRecord
{
	/**
	 * @brief	[ActiveRecord] Multiton Store
	 */
	protected static $multitons;

	/**
	 * [ActiveRecord] Database Table
	 *
	 * @var string
	 */
	public static $databaseTable = 'oidc_tasks_logs';

	/**
	 * Set Default Values
	 *
	 * @return	void
	 */
	public function setDefaultValues()
	{
		// Set default values
		$this->time = time();
	}

	/**
	 * Write a log message
	 *
	 * @param	\Exception|string	$message	An Exception object or a generic message to log
	 * @param	string|null			$category	An optional string identifying the type of log (for example "upgrade")
	 * @return	\IPS\Log|null
	 */
	public static function log( $message, $task, $category = NULL )
	{
		// Create our new log
		$log = new static;
		$log->task = $task;

		// If exception
		if ( $message instanceof \Exception )
		{
			// Set properties
			$log->message = $message->getMessage();
			$log->code = $message->getCode();
		}

		// Not an exception
		else
		{
			// Set the message
			$log->message = $message;
		}

		// Save the message;
		$log->save();
	}
}