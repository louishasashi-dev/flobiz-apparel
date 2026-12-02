<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Salin file ini menjadi application/config/database.local.php di server.
 * Isi nilai dari panel database hosting. Jangan commit file hasil salinan.
 * File database.local.php diabaikan git dan menimpa default Laragon.
 */
$db['default']['hostname'] = '';
$db['default']['database'] = '';
$db['default']['username'] = '';
$db['default']['password'] = '';
