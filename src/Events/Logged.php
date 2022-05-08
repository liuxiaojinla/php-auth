<?php

namespace Xin\Auth\Events;

class Logged
{

	/**
	 * The authentication guard name.
	 *
	 * @var \Xin\Auth\Contracts\Guard
	 */
	public $guard;

	/**
	 * @var string
	 */
	public $guardName;

	/**
	 * The authenticated user.
	 *
	 * @var mixed
	 */
	public $user;

	/**
	 * Indicates if the user should be "remembered".
	 *
	 * @var bool
	 */
	public $remember;

	/**
	 * Create a new event instance.
	 *
	 * @param \Xin\Auth\Contracts\Guard $guard
	 * @param mixed $user
	 * @param bool $remember
	 * @return void
	 */
	public function __construct($guard, $user, $remember, $guardName = null)
	{
		$this->user = $user;
		$this->guard = $guard;
		$this->remember = $remember;
		$this->guardName = $guardName;
	}

}
