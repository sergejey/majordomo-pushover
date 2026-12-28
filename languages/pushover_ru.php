<?php

$dictionary = array(
	'PUSHOVER_API_USER_KEY' => 'Ключ пользователя API:',
	'PUSHOVER_API_TOKEN' => 'API-токен:',
	'PUSHOVER_MIN_LEVEL' => 'Минимальный уровень сообщения:',
	'PUSHOVER_PREFIX' => 'Префикс сообщения:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
