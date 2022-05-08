<?php

namespace Xin\Auth\Contracts;

interface UserWechatBinder
{

	/**
	 * get user bind model by openid.
	 *
	 * @param string $openid
	 * @return mixed
	 */
	public function getByOpenId($openid);

	/**
	 * bind model to user.
	 *
	 * @param int $userId
	 * @param string $openId
	 * @return mixed
	 */
	public function bindToUser($userId, $openId);

}
