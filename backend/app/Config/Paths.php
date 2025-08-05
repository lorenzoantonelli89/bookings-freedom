<?php

namespace Config;

/**
 * Paths
 *
 * Holds the paths that are used by the system to
 * locate the main directories, app, system, etc.
 *
 * This is typically used within the bootstrap and
 * allows for flexibility in directory structure
 * when deploying the application.
 */
class Paths
{
    public $systemDirectory = __DIR__ . '/../../vendor/codeigniter4/framework/system';

    public $appDirectory = __DIR__ . '/..';

    public $writableDirectory = __DIR__ . '/../../writable';

    public $testsDirectory = __DIR__ . '/../../tests';

    public $viewDirectory = __DIR__ . '/../Views';
} 