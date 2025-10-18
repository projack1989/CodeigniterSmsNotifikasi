<?php
/**
 * only a few lines of code will make the best web framework 
 * function on the command line
 http://code.tutsplus.com/tutorials/6-codeigniter-hacks-for-the-masters--net-8308
 OR 
 http://citstudio.com/running-codeigniter-from-the-command-line/
 */

	/* we don't need to be limited by...normal limitations */
	if (isset($_SERVER['REMOTE_ADDR'])) {
    die('Command Line Only!');
}
 
set_time_limit(0);
 
$_SERVER['PATH_INFO'] = $_SERVER['REQUEST_URI'] = $argv[1];
 
require dirname(__FILE__) . '/index.php';