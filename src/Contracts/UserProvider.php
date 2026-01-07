<?php

namespace Xin\Auth\Contracts;

interface UserProvider
{
	/**
	 * 通过用户的唯一标识符检索用户。
	 * @param mixed $id
	 * @return mixed
	 */
	public function retrieveById($id);

	/**
	 * 通过用户的凭证信息检索用户
	 * @param array $credentials
	 * @return mixed
	 */
	public function retrieveByCredentials(array $credentials);

	/**
	 * 验证用户凭证信息
	 * @param mixed $user
	 * @param array $credentials
	 * @return bool
	 */
	public function validateCredentials($user, array $credentials);
}
