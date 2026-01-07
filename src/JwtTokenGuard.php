<?php

namespace Xin\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Log;

class JwtTokenGuard extends TokenGuard
{
	/**
	 * @var array
	 */
	protected $decoded;

	/**
	 * @inerhitDoc
	 */
	public function getTokenForRequest()
	{
		$encryptedToken = parent::getTokenForRequest();
		if (empty($encryptedToken)) {
			return null;
		}

		$decoded = $this->decode($encryptedToken);
		if (!$decoded) {
			return null;
		}

		$this->decoded = $decoded;

		return $encryptedToken;
	}

	/**
	 * @inerhitDoc
	 */
	protected function generateToken($payload = [])
	{
		// 合并自定义载荷
		$time = now()->getTimestamp();
		$payload = array_merge([
			'iss' => request()->domain(), // 签发者
			'iat' => $time, // 签发时间
			'exp' => $time + $this->getExpired(), // 过期时间
		], $payload);

		// 生成token
		$token = JWT::encode($payload, $this->getKey(), $this->getAlgorithm());

		return $this->encrypter->encrypt($token);
	}

	/**
	 * 获取解密数据
	 * @return array
	 */
	public function decoded()
	{
		if ($this->decoded) {
			return $this->decoded;
		}

		$this->getTokenForRequest();

		return $this->decoded;
	}

	/**
	 * 解密 Token 信息
	 * @param string $encryptedToken
	 * @return array|null
	 */
	protected function decode(string $encryptedToken)
	{
		try {
			$token = $this->encrypter->decrypt($encryptedToken);
			return (array)JWT::decode($token, new Key($this->getKey(), $this->getAlgorithm()));
		} catch (\Exception $e) {
			Log::warning("解析Token失败：" . $e->getMessage());
			return null;
		}
	}

	/**
	 * 获取密钥
	 * @return string
	 */
	protected function getKey()
	{
		$key = $this->getConfig('key', '');
		if (empty($key)) {
			throw new \RuntimeException('请配置jwt密钥');
		}

		// if (str_starts_with($key, 'base64:')) {
		// 	$key = base64_decode(substr($key, 7));
		// }

		return $key;
	}


	/**
	 * @return string
	 */
	protected function getAlgorithm()
	{
		return $this->getConfig('cipher', 'HS256');
	}
}
