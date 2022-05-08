<?php

namespace Xin\Auth\Events;

class Verified
{

	/**
	 * The verified user.
	 *
	 * @var \Xin\Auth\Contracts\MustVerifyEmail
	 */
	public $user;

	/**
	 * Create a new event instance.
	 *
	 * @param \Xin\Auth\Contracts\MustVerifyEmail $user
	 * @return void
	 */
	public function __construct($user)
	{
		$this->user = $user;
	}

}
