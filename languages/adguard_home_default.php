<?php
$dictionary=array(
'ADGUARD_HOME_ENDPOINT'=>'API endpoint',
'ADGUARD_HOME_METHOD'=>'HTTP method',
'ADGUARD_HOME_TOKEN'=>'Access token',
'ADGUARD_HOME_REGION'=>'Region / route',
'ADGUARD_HOME_TRACKING'=>'Tracking number',
'ADGUARD_HOME_PAYLOAD'=>'POST payload template',
'ADGUARD_HOME_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'ADGUARD_HOME_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}