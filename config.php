<?php

use app\admin\model\Admin;
use app\model\User;

return [
	'defaults' => [
		'guard' => 'api',
	],

	// 认证守卫
	'guards' => [
		//  用户
		'api' => [
			'driver' => 'jwt',
			'model' => User::class,
			'expired' => 15 * 60 * 60 * 24,
		],

		// 管理员
		'admin' => [
			'driver' => 'jwt',
			'model' => Admin::class,
			'expired' => 15 * 60 * 60 * 24,
		],
	],
];
