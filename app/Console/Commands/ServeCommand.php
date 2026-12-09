<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as BaseServeCommand;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * `php artisan serve`, plus the upload limits from .php/uploads.ini.
 *
 * The built-in server otherwise runs with the system php.ini (2 MB upload,
 * 8 MB request), which rejects the home page's profile video long before
 * Laravel's own 500 MB rule (MediaService::VIDEO_MAX_KILOBYTES) is reached.
 * Production (Hostinger) never runs this command; set the same limits in
 * hPanel's PHP configuration there.
 */
#[AsCommand(name: 'serve')]
class ServeCommand extends BaseServeCommand
{
    protected function serverCommand()
    {
        $command = parent::serverCommand();

        $iniFile = base_path('.php/uploads.ini');
        $settings = is_file($iniFile) ? (parse_ini_file($iniFile) ?: []) : [];

        $flags = [];
        foreach ($settings as $name => $value) {
            $flags[] = '-d';
            $flags[] = "{$name}={$value}";
        }

        // Flags must come right after the PHP binary, before "-S".
        array_splice($command, 1, 0, $flags);

        return $command;
    }
}
