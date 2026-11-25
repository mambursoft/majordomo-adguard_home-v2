<?php
$dictionary=array(
'ADGUARD_HOME_ENDPOINT'=>'Адреса API',
'ADGUARD_HOME_METHOD'=>'HTTP-метод',
'ADGUARD_HOME_TOKEN'=>'Токен доступу',
'ADGUARD_HOME_REGION'=>'Регіон / маршрут',
'ADGUARD_HOME_TRACKING'=>'Номер відправлення',
'ADGUARD_HOME_PAYLOAD'=>'Шаблон POST-запиту',
'ADGUARD_HOME_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'ADGUARD_HOME_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}