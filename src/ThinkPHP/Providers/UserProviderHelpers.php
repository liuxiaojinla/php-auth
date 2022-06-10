<?php

namespace Xin\Auth\ThinkPHP\Providers;

/**
 * @mixin \Xin\Auth\Contracts\UserProvider
 */
trait UserProviderHelpers
{

	/**
	 * @return \think\Db|\think\db\Query
	 */
	abstract protected function query();

	/**
	 * @inheritDoc
	 * @noinspection PhpUnhandledExceptionInspection
	 */
	public function getById($identifier)
	{
		return $this->query()->find($identifier);
	}

	/**
	 * @inheritDoc
	 * @noinspection PhpUnhandledExceptionInspection
	 */
	public function getByCredentials($credentials)
	{
		return $this->query()->where($credentials)->find();
	}

	/**
	 * @inheritDoc
	 */
	public function validatePassword($user, $password)
	{
		$passwordName = $this->getPasswordName();
		$hashedPassword = $user[$passwordName];

		return app('hash')->check($password, $hashedPassword);
	}

	/**
	 * @inheritDoc
	 */
	public function getPasswordName()
	{
		return "password";
	}

}
