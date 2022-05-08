<?php

namespace Xin\Auth\Events;

class PasswordReset
{

	/**
	 * The user.
	 *
	 * @var mixed
	 */
	public $user;

	/**
	 * Create a new event instance.
	 *
	 * @param mixed $user
	 * @return void
	 */
	public function __construct($user)
	{
		$this->user = $user;
	}

}
