<?php

defined('SYSTEMPATH') || define('SYSTEMPATH', realpath(__DIR__ . '/../../vendor/codeigniter4/framework/system') . DIRECTORY_SEPARATOR);

defined('FCPATH') || define('FCPATH', realpath(__DIR__ . '/../../public') . DIRECTORY_SEPARATOR);

defined('APPPATH') || define('APPPATH', realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR);

defined('WRITEPATH') || define('WRITEPATH', realpath(__DIR__ . '/../../writable') . DIRECTORY_SEPARATOR);

defined('TESTPATH') || define('TESTPATH', realpath(__DIR__ . '/../../tests') . DIRECTORY_SEPARATOR);

defined('VIEWPATH') || define('VIEWPATH', realpath(APPPATH . 'Views') . DIRECTORY_SEPARATOR);

defined('ENVIRONMENT') || define('ENVIRONMENT', 'development'); 