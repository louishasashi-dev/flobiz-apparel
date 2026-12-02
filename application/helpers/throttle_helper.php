<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('throttle_blocked')) {
	function throttle_blocked($key, $max, $ttl)
	{
		$CI =& get_instance();
		if (!isset($CI->cache)) {
			$CI->load->driver('cache', array('adapter' => 'file'));
		}
		$count = $CI->cache->file->get($key);
		$count = is_numeric($count) ? (int) $count : 0;

		return $count >= (int) $max;
	}
}

if (!function_exists('throttle_hit')) {
	function throttle_hit($key, $ttl)
	{
		$CI =& get_instance();
		if (!isset($CI->cache)) {
			$CI->load->driver('cache', array('adapter' => 'file'));
		}
		$count = $CI->cache->file->get($key);
		$count = (is_numeric($count) ? (int) $count : 0) + 1;
		$CI->cache->file->save($key, $count, (int) $ttl);

		return $count;
	}
}

if (!function_exists('throttle_reset')) {
	function throttle_reset($key)
	{
		$CI =& get_instance();
		if (!isset($CI->cache)) {
			$CI->load->driver('cache', array('adapter' => 'file'));
		}

		return $CI->cache->file->delete($key);
	}
}
