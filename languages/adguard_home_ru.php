<?php
$dictionary=array(
'ADGUARD_HOME_ENDPOINT'=>'Адрес API',
'ADGUARD_HOME_METHOD'=>'HTTP-метод',
'ADGUARD_HOME_TOKEN'=>'Токен доступа',
'ADGUARD_HOME_REGION'=>'Регион / маршрут',
'ADGUARD_HOME_TRACKING'=>'Номер отправления',
'ADGUARD_HOME_PAYLOAD'=>'Шаблон POST-запроса',
'ADGUARD_HOME_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'ADGUARD_HOME_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}