<?php

namespace Xin\Auth;

use app\Request;
use think\Cache;
use think\Cookie;
use think\Model;
use think\Session;
use Xin\Support\Security\Encrypter;
use Xin\Support\Security\Hash;
use Xin\Support\Str;

class SessionGuard extends AbstractGuard
{
	/**
	 * @var Session
	 */
	protected $session;

	/**
	 * @var Cookie
	 */
	protected $cookie;

	/**
	 * SessionGuard constructor.
	 * @param array $config
	 * @param Session $session
	 * @param Cookie $cookie
	 * @param Request $request
	 * @param Cache $cache
	 * @param Hash $hash
	 * @param Encrypter $encrypter
	 */
	public function __construct(array $config, Session $session, Cookie $cookie, Request $request, Cache $cache, Hash $hash, Encrypter $encrypter)
	{
		parent::__construct($config, $request, $cache, $hash, $encrypter);
		$this->session = $session;
		$this->cookie = $cookie;
	}

	/**
	 * @inerhitDoc
	 */
	public function login($user)
	{
		$this->setUser($user);

		$secret = $this->generateSecret($user);

		$this->session->set($this->getTokenCacheKey(), [
			'id' => $user->id,
			'secret' => $secret,
		]);
		$this->cookie->set($this->getSecretKey(), $secret, $this->getExpired());

		return $this->session->getId();
	}

	/**
	 * @inerhitDoc
	 */
	public function logout()
	{
		$this->session->delete($this->getTokenCacheKey());
		$this->cookie->delete($this->getSecretKey());
	}

	/**
	 * @inerhitDoc
	 */
	protected function resolveUserIdForRequest()
	{
		$info = $this->session->get($this->getTokenCacheKey());
		if (!$info) {
			return null;
		}

		if ($this->cookie->get($this->getSecretKey()) !== $info['secret']) {
			return null;
		}

		return $info['id'] ?? null;
	}

	/**
	 * 获取缓存的token
	 * @return string
	 */
	protected function getTokenCacheKey()
	{
		return $this->getUserCacheKey();
	}

	/**
	 * 获取安全密钥的名称
	 * @return string
	 */
	protected function getSecretKey()
	{
		return $this->getConfig('secret_key', 'secret');
	}

	/**
	 * 生成安全密钥
	 * @param Model $user
	 * @return string
	 */
	protected function generateSecret($user)
	{
		return md5($user->id . '|' . now()->getTimestamp() . '|' . Str::random());
	}
}
