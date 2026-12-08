<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\CodeIgniter4\Tests\Support;

use CodeIgniter\Boot;
use RuntimeException;

/**
 * Boots just enough of CodeIgniter for services, config(), lang() and the database: the framework's
 * own app skeleton under vendor/, without the exception handler (it would replace PHPUnit's error
 * handler) and without .env.
 */
final class CodeIgniterApp extends Boot
{
    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        self::$booted = true;

        $home = \dirname(__DIR__, 2) . \DIRECTORY_SEPARATOR;
        $framework = $home . 'vendor/codeigniter4/framework';
        $tests = $framework . '/tests' . \DIRECTORY_SEPARATOR;
        $writable = sys_get_temp_dir() . '/vo-base-codeigniter4-writable';
        foreach (['', '/cache', '/logs', '/session'] as $directory) {
            if (!is_dir($writable . $directory) && !mkdir($writable . $directory, 0o777, true) && !is_dir($writable . $directory)) {
                throw new RuntimeException('Cannot create ' . $writable . $directory);
            }
        }

        $_SERVER['CI_ENVIRONMENT'] = 'testing';
        if (!\defined('ENVIRONMENT')) {
            \define('ENVIRONMENT', 'testing');
        }
        if (!\defined('CI_DEBUG')) {
            \define('CI_DEBUG', true);
        }
        if (!\defined('WRITEPATH')) {
            \define('WRITEPATH', $writable . \DIRECTORY_SEPARATOR);
        }
        if (!\defined('HOMEPATH')) {
            \define('HOMEPATH', $home);
        }
        if (!\defined('COMPOSER_PATH')) {
            \define('COMPOSER_PATH', $home . 'vendor/autoload.php');
        }
        if (!\defined('TESTPATH')) {
            \define('TESTPATH', $tests);
        }
        if (!\defined('SUPPORTPATH')) {
            \define('SUPPORTPATH', $tests . '_support' . \DIRECTORY_SEPARATOR);
        }
        if (!\defined('FCPATH')) {
            \define('FCPATH', $framework . '/public' . \DIRECTORY_SEPARATOR);
        }

        if (!\defined('APPPATH')) {
            \define('APPPATH', $framework . '/app' . \DIRECTORY_SEPARATOR);
        }
        if (!\defined('ROOTPATH')) {
            \define('ROOTPATH', $framework . \DIRECTORY_SEPARATOR);
        }
        if (!\defined('SYSTEMPATH')) {
            \define('SYSTEMPATH', $framework . '/system' . \DIRECTORY_SEPARATOR);
        }

        self::loadConstants();
        self::loadCommonFunctions();
        self::loadAutoloader();
        self::autoloadHelpers();
    }
}
