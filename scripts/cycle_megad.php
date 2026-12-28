<?php
chdir(dirname(__FILE__) . '/../');
include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");
set_time_limit(0);
// connecting to database
$db = new mysql(DB_HOST, '', DB_USER, DB_PASSWORD, DB_NAME);
include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");
$ctl = new control_modules();

$megad_lang = defined('SETTINGS_SITE_LANGUAGE') ? strtolower((string)SETTINGS_SITE_LANGUAGE) : '';
if ($megad_lang === 'ua') {
    $megad_lang = 'uk';
}
if ($megad_lang !== '' && file_exists(ROOT . 'languages/megad_' . $megad_lang . '.php')) {
    include_once(ROOT . 'languages/megad_' . $megad_lang . '.php');
}
if (file_exists(ROOT . 'languages/megad_default.php')) {
    include_once(ROOT . 'languages/megad_default.php');
}
function megad_text($key, $default)
{
    $name = 'LANG_' . $key;
    return defined($name) ? constant($name) : $default;
}

echo date("H:i:s") . " " . megad_text('MEGAD_LOG_CYCLE_START', 'running') . " " . basename(__FILE__) . PHP_EOL;
$latest_check=0;
$checkEvery=5; // poll every 5 seconds
while (1)
{
   setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
   if ((time()-$latest_check)>$checkEvery) {
      $latest_check=time();
      $url=BASE_URL.'/ajax/megad.html?op=processCycle';
      $res = get_headers($url);
   }
   if (file_exists('./reboot') || IsSet($_GET['onetime']))
   {
      $db->Disconnect();
      exit;
   }
   sleep(1);
}
DebMes(sprintf(megad_text('MEGAD_LOG_CYCLE_CLOSED', 'Unexpected close of cycle: %s'), basename(__FILE__)));
