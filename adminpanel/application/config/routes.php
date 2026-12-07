<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'dashboard';
$route['delete_record/(:any)/(:num)'] = 'blog/delete_record/$1/$2';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
