<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hook['pre_controller'][] = array(
	'class'    => 'Mobile_gate',
	'function' => 'handle',
	'filename' => 'Mobile_gate.php',
	'filepath' => 'hooks',
	'params'   => array()
);

$hook['post_controller_constructor'][] = array(
	'class'    => 'Mobile_gate',
	'function' => 'handle',
	'filename' => 'Mobile_gate.php',
	'filepath' => 'hooks',
	'params'   => array()
);
