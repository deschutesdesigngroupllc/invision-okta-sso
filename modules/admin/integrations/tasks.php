<?php

namespace IPS\oidc\modules\admin\integrations;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * tasks
 */
class _tasks extends \IPS\Dispatcher\Controller
{	
	/**
	 * Execute
	 *
	 * @return	void
	 */
	public function execute()
	{
		// Check permissions
		\IPS\Dispatcher::i()->checkAcpPermission( 'tasks_manage' );

		// Call parent
		parent::execute();
	}
	
	/**
	 * Manage
	 *
	 * @return	void
	 */
	protected function manage()
	{		
		// Create the table
		$table = new \IPS\Helpers\Table\Db( 'oidc_tasks', \IPS\Http\Url::internal( 'app=oidc&module=integrations&controller=tasks' ) );
		$table->include = array( 'company', 'key', 'last_run' );
		$table->sortBy = $table->sortBy ?: 'company';
		$table->sortDirection = $table->sortDirection ?: 'asc';
		$table->primarySortBy = 'company';
		$table->primarySortDirection = 'asc';
		$table->quickSearch = array( 'key' );
		$table->widths = array( 'company' => '15', 'key' => '60' );

		// Parsers
		$table->parsers = array(
			'company' => function( $value, $row ) {

				// Return the badge template
				return \IPS\Theme::i()->getTemplate( 'global', 'oidc', 'admin' )->badge( ucfirst( $value ), 'new', 'normal' );
			},
			'key' => function( $value, $row ) {

				// Get the class
				$class = "\\IPS\\oidc\\Tasks\\{$value}";

				// If it exists
				if ( class_exists( $class ) )
				{
					// Get the name
					return $class::$title;
				}
			},
			'last_run' => function ( $value, $row ) {

				// Return the time
				return (string) $row['last_run'] ?  \IPS\DateTime::ts( $row['last_run'] ) : \IPS\Member::loggedIn()->language()->addToStack( 'never' );
			}
		);

		// Buttons
		$table->rowButtons = function( $row )
		{
			// Run the tasks
			$return = array( 'run' => array(
				'icon'	=> 'play-circle',
				'title'	=> 'task_manager_run',
				'link'	=> \IPS\Http\Url::internal( "app=oidc&module=integrations&controller=tasks&do=run&id={$row['id']}" )
			) );

			// Task logs
			$return['logs'] = array(
				'icon'	=> 'search',
				'title'	=> 'task_manager_logs',
				'link'	=> \IPS\Http\Url::internal( "app=oidc&module=integrations&controller=tasks&do=logs&id={$row['id']}" )
			);

			// Return the buttons
			return $return;
		};

		// Output
		\IPS\Output::i()->title = "Tasks";
		\IPS\Output::i()->output = $table;
	}

	/**
	 * Run a task
	 */
	protected function run()
	{
		// Make sure we have an id
		if ( isset( \IPS\Request::i()->id ) )
		{
			// Try and load our task
			try
			{
				// Load the task
				$task = \IPS\oidc\Tasks\Task::load( \IPS\Request::i()->id );
				$task->last_run = time();
				$task->save();

				// Define the class
				$class = "\\IPS\\oidc\\Tasks\\{$task->key}";

				// Make sure the task exists
				if ( class_exists( $class ) )
				{
					// Run the task
					$class::run();
				}
			}

			// We got an error
			catch ( \Exception $exception )
			{
				// Log out exception
				\IPS\oidc\Tasks\Log::log( $exception, \IPS\Request::i()->id );
			}
		}

		// Redirect
		\IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=integrations&controller=tasks' ), 'task_manager_ran' );
	}

	/**
	 * Display a task's logs
	 */
	protected function logs()
	{
		// Make sure we have an id
		if ( isset( \IPS\Request::i()->id ) )
		{
			// Create the table
			$table = new \IPS\Helpers\Table\Db( 'oidc_tasks_logs', \IPS\Http\Url::internal( "app=oidc&module=integrations&controller=tasks&do=logs&id=" . \IPS\Request::i()->id ), array( 'task=?', \IPS\Request::i()->id ) );
			$table->include = array( 'task', 'message', 'code', 'time' );
			$table->langPrefix = 'task_table_';
			$table->sortBy = $table->sortBy ?: 'time';
			$table->sortDirection = $table->sortDirection ?: 'asc';
			$table->primarySortBy = 'time';
			$table->primarySortDirection = 'asc';
			$table->quickSearch = array( 'key' );
			$table->rowClasses = array( 'message' => array( 'ipsTable_wrap' ) );
			$table->widths = array( 'task' => '20', 'message' => '60', 'code' => '10', 'time' => '10' );

			// Parsers
			$table->parsers = array(
				'task' => function( $value, $row ) {

					// Try and load the task
					try
					{
						// Load the task
						$task = \IPS\oidc\Tasks\Task::load( $value );

						// Return the title
						return $task->__toString();
					}

					// Unable to load task
					catch ( \OutOfRangeException $exception ) {}
				},
				'time' => function ( $value, $row ) {

					// Return the time
					return (string) $row['time'] ?  \IPS\DateTime::ts( $row['time'] ) : \IPS\Member::loggedIn()->language()->addToStack( 'never' );
				}
			);

			// Output
			\IPS\Output::i()->title = "Logs";
			\IPS\Output::i()->output = $table;
		}
	}
}