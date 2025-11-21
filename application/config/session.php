<?php

/*
|--------------------------------------------------------------------------
| Session Cookie Settings
|--------------------------------------------------------------------------
|
| 'sess_driver'            = The storage driver to use: files, database, redis, memcached
| 'sess_cookie_name'       = The session cookie name
| 'sess_expiration'        = The number of SECONDS you want the session to last.
|                          Setting to 0 (zero) means expire when the browser closes.
| 'sess_save_path'         = The location to save sessions to, driver dependent.
| 'sess_match_ip'          = Whether to match the user's IP address when reading the session data.
| 'sess_time_to_update'    = How many seconds between CI regenerating the session ID.
| 'sess_regenerate_destroy' = Whether to destroy session data associated with the old session ID
|                          when auto-regenerating the session ID. When set to FALSE the data
|                          will be preserved and transferred to our new session ID.
|
*/

$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_expiration'] = 36000; // 10 horas en segundos (36000 = 10 * 3600)
$config['sess_save_path'] = NULL;
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;
