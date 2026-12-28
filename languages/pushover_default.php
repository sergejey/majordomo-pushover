<?php

$dictionary = array(
	'PUSHOVER_API_USER_KEY' => 'API User Key:',
	'PUSHOVER_API_TOKEN' => 'API Token:',
	'PUSHOVER_MIN_LEVEL' => 'Minimum message level:',
	'PUSHOVER_PREFIX' => 'Message prefix:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
