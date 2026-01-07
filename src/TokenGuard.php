<?php

namespace Xin\Auth;

use Xin\Support\Json;
use Xin\Support\Str;

/**
 * 抽象授权服务
 * @template TUser extends Model
 * @extends AbstractGuard<TUser>
 */
class TokenGuard extends AbstractGuard
{

	/**
	 * @inerhitDoc
	 */
	public function login($user)
	{
		$token = $this->generateToken([
			'id' => $user->id,
		]);

		$this->setUser($user);
		$this->setTokenInfo($token, [
			'id' => $user->id,
			'time' => now()->getTimestamp(),
			'exp' => now()->getTimestamp() + $this->getExpired(),
		]);

		return $token;
	}

	/**
	 * @inerhitDoc
	 */
	public function logout()
	{
		if (!$this->token) {
			return true;
		}

		return $this->cache->delete($this->getTokenCacheKey($this->token));
	}

	/**
	 * @inerhitDoc
	 */
	protected function resolveUserIdForRequest()
	{
		// 获取缓存的token
		$token = $this->getTokenForRequest();
		if (!empty($token)) {
			$info = $this->getTokenInfo($token);
			if ($info) {
				return $info['id'];
			}
		}

		return null;
	}

	/**
	 * 获取当前请求的令牌。
	 *
	 * @return string|null
	 */
	public function getTokenForRequest()
	{
		$token = $this->getRequestAuthorization();

		if (empty($token)) {
			$token = $this->request->header($this->getInputKey());
		}

		if (empty($token)) {
			$token = $this->request->get($this->getInputKey());
		}

		if (empty($token)) {
			$token = $this->request->param($this->getInputKey());
		}

		return $this->token = $token;
	}

	/**
	 * 获取输入的令牌名称。
	 * @return string
	 */
	protected function getInputKey()
	{
		return $this->getConfig('input_key', 'token');
	}

	/**
	 * 获取授权信息
	 * @return string|null
	 */
	protected function getRequestAuthorization()
	{
		$authorization = $this->request->header('Authorization');
		if (empty($authorization)) {
			return null;
		}

		if (str_contains($authorization, 'Bearer ')) {
			return str_replace('Bearer ', '', $authorization);
		}

		return $authorization;
	}

	/**
	 * 获取缓存的 token 信息
	 * @param string $token
	 * @return array
	 */
	protected function getTokenInfo(string $token)
	{
		return $this->cache->get($this->getTokenCacheKey($token));
	}

	/**
	 * 设置缓存的token
	 * @param string $token
	 */
	protected function setTokenInfo($token, array $info)
	{
		$this->token = $token;
		$this->cache->set(
			$this->getTokenCacheKey($token),
			$info,
			$this->getExpired()
		);
	}

	/**
	 * 获取缓存的token
	 * @param string $token
	 * @return string
	 */
	protected function getTokenCacheKey($token)
	{
		return $this->getPrefix() . $this->getConfig('name', 'user') . ':' . 'token:' . md5($token);
	}

	/**
	 * 生成 Token
	 * @param array $payload
	 * @return string
	 */
	protected function generateToken($payload = [])
	{
		$token = Json::encode(array_merge($payload, [
			'exp' => now()->getTimestamp() + $this->getExpired(),
			'r' => Str::random(),
		]));

		return $this->encrypter->encrypt($token);
	}
}
