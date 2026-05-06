<?php

/*
Plugin Name: Ancient PSR 11
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require __DIR__ . '/vendor/autoload.php';

abstract class Ancient_PSR_11_Container implements \Psr\Container\ContainerInterface {
}
