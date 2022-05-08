<?php
/**
 * Talents come from diligence, and knowledge is gained by accumulation.
 *
 * @author: 晋<657306123@qq.com>
 */

namespace Xin\Auth\Events;

class Verified
{

	/**
	 * The verified user.
	 *
	 * @var \Xin\Auth\Auth\MustVerifyEmail
	 */
	public $user;

	/**
	 * Create a new event instance.
	 *
	 * @param \Xin\Auth\Auth\MustVerifyEmail $user
	 * @return void
	 */
	public function __construct($user)
	{
		$this->user = $user;
	}

}
