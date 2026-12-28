<?php

$dictionary = array(
	'PUSHOVER_API_USER_KEY' => 'Ключ користувача API:',
	'PUSHOVER_API_TOKEN' => 'API-токен:',
	'PUSHOVER_MIN_LEVEL' => 'Мінімальний рівень повідомлення:',
	'PUSHOVER_PREFIX' => 'Префікс повідомлення:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
