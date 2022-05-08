<?php

namespace Xin\Auth\Events;

class Logout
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
	 * Create a new event instance.
	 *
	 * @param \Xin\Auth\Contracts\Guard $guard
	 * @param mixed $user
	 * @return void
	 */
	public function __construct($guard, $user, $guardName = null)
	{
		$this->user = $user;
		$this->guard = $guard;
		$this->guardName = $guardName;
	}

}
