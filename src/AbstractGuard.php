<?php

namespace Xin\Auth;

use Xin\Auth\Contracts\Guard;
use RuntimeException;
use think\Cache;
use think\Model;
use think\Request;
use Xin\Capsule\Service;
use Xin\Support\Arr;
use Xin\Support\Security\Encrypter;
use Xin\Support\Security\Hash;

/**
 * 抽象授权服务
 * @template TUser extends Model
 * @implements Guard<TUser>
 */
abstract class AbstractGuard extends Service implements Guard
{
	/**
	 * @var int|string
	 */
	protected $id;

	/**
	 * @var Model
	 */
	protected $user;

	/**
	 * @var string
	 */
	protected $token;

	/**
	 * @var Cache
	 */
	protected $cache;

	/**
	 * @var Hash
	 */
	protected $hashing;

	/**
	 * @var Encrypter
	 */
	protected $encrypter;

	/**
	 * @var Request
	 */
	protected $request;

	/**
	 * 构造函数
	 * @param Request $request
	 * @param Cache $cache
	 * @param Hash $hash
	 * @param Encrypter $encrypter
	 * @param array $config
	 */
	public function __construct(array $config, Request $request, Cache $cache, Hash $hash, Encrypter $encrypter)
	{
		parent::__construct($config);

		$this->cache = $cache;
		$this->hashing = $hash;
		$this->encrypter = $encrypter;
		$this->request = $request;
	}

	/**
	 * @inerhitDoc
	 */
	public function attempt(array $credentials = [], $remember = false)
	{
		$user = $this->retrieveByCredentials($credentials);
		if (empty($user)) {
			throw new \LogicException('用户不存在');
		}

		if (!$this->validateCredentials($user, $credentials)) {
			throw new \LogicException('用户名或密码错误');
		}

		return $this->login($user);
	}

	/**
	 * @inerhitDoc
	 */
	public function hasUser()
	{
		return !is_null($this->user);
	}

	/**
	 * @inerhitDoc
	 */
	public function check()
	{
		return !is_null($this->user());
	}

	/**
	 * @inerhitDoc
	 */
	public function guest()
	{
		return !$this->check();
	}

	/**
	 * 获取当前用户
	 * @return TUser
	 * @throws AuthenticationException
	 */
	public function authenticate()
	{
		return $this->user() ?? throw new AuthenticationException;
	}

	/**
	 * @inerhitDoc
	 */
	public function user()
	{
		// 如果我们已经检索了当前请求的用户，我们可以立即将其返回。
		if (!is_null($this->user)) {
			return $this->user;
		}

		$id = $this->id();
		$user = $this->getCacheUser($id, function () use ($id) {
			return $this->retrieveById($id);
		});

		return $this->user = $user;
	}

	/**
	 * @inerhitDoc
	 */
	public function id()
	{
		// 如果我们已经检索了当前请求的用户ID，我们可以立即将其返回。
		if (!empty($this->id)) {
			return $this->id;
		}

		// 判断用户实例是否存在
		if ($this->hasUser()) {
			return $this->id = $this->user->id;
		}

		// 解析 user.id
		$this->id = $this->resolveUserIdForRequest();

		return $this->id;
	}

	/**
	 * 获取用户ID
	 * @return int|string
	 */
	abstract protected function resolveUserIdForRequest();

	/**
	 * 设置用户ID
	 * @param int|string $id
	 * @return $this
	 */
	protected function setUserId($id)
	{
		$this->id = $id;
		$this->user = null;

		return $this;
	}

	/**
	 * @inerhitDoc
	 */
	public function setUser($user)
	{
		$this->user = $user;
		$this->id = $user->id;

		$this->cache->set(
			$this->getUserCacheKey($user->id),
			$user->getData(),
			$this->getExpired()
		);
	}

	/**
	 * 忘记当前用户。
	 *
	 * @return $this
	 */
	public function forgetUser()
	{
		$this->user = null;
		$this->id = null;

		return $this;
	}

	/**
	 * @inerhitDoc
	 */
	public function token()
	{
		if (empty($this->token)) {
			return null;
		}

		return $this->token;
	}

	/**
	 * @inerhitDoc
	 */
	public function validate(array $credentials = [])
	{
		/** @noinspection PhpUnhandledExceptionInspection */
		$user = $this->retrieveByCredentials($credentials);
		if (empty($user)) {
			return false;
		}

		return $this->validateCredentials($user, $credentials);
	}

	/**
	 * 获取缓存前缀
	 * @return string
	 */
	protected function getPrefix()
	{
		return $this->getConfig('prefix');
	}

	/**
	 * 获取缓存有效期
	 * @return int
	 */
	public function getExpired()
	{
		return $this->getConfig('expired', 7200);
	}

	/**
	 * 获取缓存的 user
	 * @param int|string $id
	 * @return TUser
	 */
	public function getCacheUser($id, $callback = null)
	{
		$user = $this->cache->get($this->getUserCacheKey($id));
		if ($callback) {
			$user = $callback($id);
			$user && $this->setUser($user);
		} else {
			$user = $this->getModel()->data($user);
		}

		return $user;
	}

	/**
	 * 获取缓存的user
	 * @param string $id
	 * @return string
	 */
	protected function getUserCacheKey($id = null)
	{
		return $this->getPrefix() . $this->getConfig('name', 'user') . ($id ? ':' . $id : '');
	}

	/**
	 * 通过ID获取用户
	 * @param string|int $id
	 * @return TUser
	 * @noinspection PhpDocMissingThrowsInspection
	 */
	public function retrieveById($id)
	{
		if (empty($id)) {
			return null;
		}

		/** @noinspection PhpUnhandledExceptionInspection */
		return $this->getModel()->where('id', $id)->find();
	}

	/**
	 * 通过凭证获取用户
	 * @param array $credentials
	 * @return TUser
	 * @noinspection PhpDocMissingThrowsInspection
	 */
	public function retrieveByCredentials(array $credentials)
	{
		$credentials = Arr::except($credentials, ['password']);

		return $this->getModel()->where($credentials)->find();
	}

	/**
	 * 验证用户凭证
	 * @param mixed $user
	 * @param array $credentials
	 * @return bool
	 */
	public function validateCredentials($user, array $credentials)
	{
		return $this->hashing->verify($credentials['password'], $user['password']);
	}

	/**
	 * 获取模型
	 * @return Model
	 */
	protected function getModel()
	{
		$class = $this->getConfig('model');
		if (empty($class)) {
			throw new RuntimeException('Auth model not found');
		}

		return new $class;
	}
}
