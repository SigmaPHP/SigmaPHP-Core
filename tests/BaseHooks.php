<?php

namespace SigmaPHP\Core\Tests;

/**
 * PHPUnit Base Hooks
 */
abstract class BaseHooks
{
    /**
     * Set SCRIPT_NAME for all test cases.
     *
     * @param string $scriptName
     * @return void
     */
    public function setScriptName($scriptName = '/index.php'): void
    {
        $_SERVER['SCRIPT_NAME'] = $scriptName;
    }

    /**
     * Create dummy .env file.
     *
     * @return void
     */
    public function createEnvFile(): void
    {
        if (!file_exists('.env')) {
            file_put_contents('.env', 'APP_ENV="development"');
        }
    }

    /**
     * Create dummy config directory and dummy config files.
     *
     * @return void
     */
    public function createConfigFiles(): void
    {
        if (!is_dir('config')) {
            mkdir('config');
        }

        if (!file_exists('config/app.php')) {
            file_put_contents(
                'config/app.php',
                <<<CONFIG
                <?php

                return [
                    "api" => ["version" => "1.0.0"],
                    "controllers_path" => "controllers/",
                    "middlewares_path" => "middlewares/",
                    "providers_path" => "providers/",
                    "commands_path" => "commands/",
                    "events_path" => "events/",
                    "listeners_path" => "listeners/",
                    "views_path" => "templates/",
                    "cache_path" => "cache/",
                    "routes_path" => "routes/",
                    "upload_path" => "uploads/",
                    "static_assets_route" => "static",
                    "timezone" => "UTC",
                    "base_path" => "",
                ];
                CONFIG
            );
        }

        if (!file_exists('config/database.php')) {
            file_put_contents(
                'config/database.php',
                <<<CONFIG
                <?php

                return [
                    'path_to_migrations'  => '/database/migrations',
                    'path_to_seeders'     => '/database/seeders',
                    'path_to_models'      => '/src/Models',
                    'logs_table_name'     => 'db_logs',
                    'database_connection' => [
                        'host' => '{$GLOBALS['DB_HOST']}',
                        'name' => '{$GLOBALS['DB_NAME']}',
                        'user' => '{$GLOBALS['DB_USER']}',
                        'pass' => '{$GLOBALS['DB_PASS']}',
                        'port' => '{$GLOBALS['DB_PORT']}',
                    ]
                ];
                CONFIG
            );
        }

        if (!file_exists('config/providers.php')) {
            file_put_contents(
                'config/providers.php',
                <<<CONFIG
                <?php

                return [
                    \SigmaPHP\Core\Providers\ConfigServiceProvider::class,
                    \SigmaPHP\Core\Providers\RouterServiceProvider::class,
                    \SigmaPHP\Core\Providers\ViewServiceProvider::class,
                    \SigmaPHP\Core\Providers\DBServiceProvider::class,
                    \SigmaPHP\Core\Providers\HTTPServiceProvider::class,
                    \SigmaPHP\Core\Providers\FilesystemServiceProvider::class,
                \SigmaPHP\Core\Providers\EventDispatcherServiceProvider::class,
                ];
                CONFIG
            );
        }
    }

    /**
     * Create dummy templates.
     *
     * @return void
     */
    public function createTemplates(): void
    {
        if (!is_dir('templates')) {
            mkdir('templates');
        }

        if (!is_dir('cache')) {
            mkdir('cache');
        }

        if (!file_exists('templates/index.template.html')) {
            file_put_contents(
                'templates/index.template.html',
                '<h1>hello {{ $name }}</h1>'
            );
        }
    }

    /**
     * Create dummy routes file.
     *
     * @return void
     */
    public function createRoutes(): void
    {
        if (!is_dir('routes')) {
            mkdir('routes');
        }

        if (!file_exists('web.php')) {
            file_put_contents(
                'routes/web.php',
                <<<ROUTES
                 <?php return [
                    [
                        'path' => '/test',
                        'name' => 'test',
                        'action' => 'test',
                    ],
                    [
                        'name' => 'home',
                        'path' => '/',
                        'method' => 'get',
                        'action' => 'home_page',
                    ],
                    [
                        'name' => 'contact_us.show',
                        'path' => '/contact-us',
                        'method' => 'get',
                        'controller' => ContactUsController::class,
                        'action' => 'showContactUsForm'
                    ],
                    [
                        'name' => 'contact_us.submit',
                        'path' => '/contact-us',
                        'method' => 'post',
                        'controller' => ContactUsController::class,
                        'action' => 'submitContactUsForm'
                    ],
                    [
                        'group' => 'posts',
                        'prefix' => 'posts/',
                        'middlewares' => [
                            AuthMiddleware::class,
                            UserIsActiveMiddleware::class,
                            UserCanControlPostsMiddleware::class,
                        ],
                        'routes' => [
                            [
                                'name' => 'list',
                                'path' => '/{id?}',
                                'method' => 'get',
                                'controller' => PostController::class,
                                'action' => 'index',
                                'validation' => [
                                    'id' => '[0-9]+'
                                ]
                            ],
                            [
                                'name' => 'create',
                                'path' => '/create',
                                'method' => 'get,post',
                                'controller' => PostController::class,
                                'action' => 'create'
                            ],
                            [
                                'name' => 'update',
                                'path' => '/update/{id}',
                                'method' => 'get,patch',
                                'controller' => PostController::class,
                                'action' => 'update',
                                'validation' => [
                                    'id' => '[0-9]+'
                                ]
                            ],
                            [
                                'name' => 'delete',
                                'path' => '/{id}',
                                'method' => 'delete',
                                'controller' => PostController::class,
                                'action' => 'delete',
                                'validation' => [
                                    'id' => '[0-9]+'
                                ],
                                'middlewares' => [
                                    CheckPostIsNotPublishedMiddleware::class,
                                ],
                            ],
                        ]
                    ]
                ];
                ROUTES
            );
        }
    }

    /**
     * Create dummy file storage.
     *
     * @return void
     */
    public function createFileStorage(): void
    {
        if (!is_dir('uploads')) {
            mkdir('uploads');
        }

        if (!file_exists('file12345')) {
            file_put_contents('file12345', 'hello world');
        }

        if (!file_exists('uploads/book.txt')) {
            file_put_contents('uploads/book.txt', 'My Book');
        }
    }

    /**
     * Create dummy controllers directory.
     *
     * @return void
     */
    public function createControllers(): void
    {
        if (!is_dir('controllers')) {
            mkdir('controllers');
        }
    }

    /**
     * Create dummy middlewares directory.
     *
     * @return void
     */
    public function createMiddlewares(): void
    {
        if (!is_dir('middlewares')) {
            mkdir('middlewares');
        }
    }

    /**
     * Create dummy providers directory.
     *
     * @return void
     */
    public function createProviders(): void
    {
        if (!is_dir('providers')) {
            mkdir('providers');
        }
    }

    /**
     * Create dummy public directory.
     *
     * @return void
     */
    public function createPublic(): void
    {
        if (!is_dir('public')) {
            mkdir('public');
        }
    }

    /**
     * Create dummy commands directory.
     *
     * @return void
     */
    public function createCommands(): void
    {
        if (!is_dir('commands')) {
            mkdir('commands');
        }
    }

    /**
     * Create dummy events directory.
     *
     * @return void
     */
    public function createEvents(): void
    {
        if (!is_dir('events')) {
            mkdir('events');
        }
    }

    /**
     * Create dummy listeners directory.
     *
     * @return void
     */
    public function createListeners(): void
    {
        if (!is_dir('listeners')) {
            mkdir('listeners');
        }
    }

    /**
     * Remove the dummy .env file.
     *
     * @return void
     */
    public function removeEnvFile(): void
    {
        if (file_exists('.env')) {
            unlink('.env');
        }
    }

    /**
     * Remove the dummy config files.
     *
     * @return void
     */
    public function removeConfigFiles(): void
    {
        if (file_exists('config/app.php')) {
            unlink('config/app.php');
        }

        if (file_exists('config/database.php')) {
            unlink('config/database.php');
        }

        if (file_exists('config/providers.php')) {
            unlink('config/providers.php');
        }

        if (is_dir('config')) {
            rmdir('config');
        }
    }

    /**
     * Remove the dummy templates and cache.
     *
     * @return void
     */
    public function removeTemplates(): void
    {
        if (file_exists('templates/index.template.html')) {
            unlink('templates/index.template.html');
        }

        if (file_exists('templates/users_table.template.html')) {
            unlink('templates/users_table.template.html');
        }

        if (is_dir('templates')) {
            rmdir('templates');
        }

        $cacheFiles = glob('cache/*');

        foreach ($cacheFiles as $cacheFile) {
            if (file_exists($cacheFile)) {
                unlink($cacheFile);
            }
        }

        if (is_dir('cache')) {
            rmdir('cache');
        }
    }

    /**
     * Remove the dummy routes file.
     *
     * @return void
     */
    public function removeRoutes(): void
    {
        if (file_exists('routes/web.php')) {
            unlink('routes/web.php');
        }

        if (is_dir('routes')) {
            rmdir('routes');
        }
    }

    /**
     * Remove the dummy file storage.
     *
     * @return void
     */
    public function removeFileStorage(): void
    {
        if (file_exists('uploads/test.txt')) {
            unlink('uploads/test.txt');
        }

        if (file_exists('file12345')) {
            unlink('file12345');
        }

        if (file_exists('uploads/book.txt')) {
            unlink('uploads/book.txt');
        }

        if (is_dir('uploads')) {
            rmdir('uploads');
        }
    }

    /**
     * Remove the dummy controllers directory.
     *
     * @return void
     */
    public function removeControllers(): void
    {
        if (file_exists('controllers/UserController.php')) {
            unlink('controllers/UserController.php');
        }

        if (is_dir('controllers')) {
            rmdir('controllers');
        }
    }

    /**
     * Remove the dummy middlewares directory.
     *
     * @return void
     */
    public function removeMiddlewares(): void
    {
        if (file_exists('middlewares/AuthMiddleware.php')) {
            unlink('middlewares/AuthMiddleware.php');
        }

        if (is_dir('middlewares')) {
            rmdir('middlewares');
        }
    }

    /**
     * Remove the dummy providers directory.
     *
     * @return void
     */
    public function removeProviders(): void
    {
        if (file_exists('providers/UserServiceProvider.php')) {
            unlink('providers/UserServiceProvider.php');
        }

        if (is_dir('providers')) {
            rmdir('providers');
        }
    }

    /**
     * Remove the dummy public directory.
     *
     * @return void
     */
    public function removePublic(): void
    {
        $files = glob('public/*');

        foreach ($files as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }

        if (is_dir('public')) {
            rmdir('public');
        }
    }

    /**
     * Remove the dummy commands directory.
     *
     * @return void
     */
    public function removeCommands(): void
    {
        if (file_exists('commands/FormatCommand.php')) {
            unlink('commands/FormatCommand.php');
        }

        if (is_dir('commands')) {
            rmdir('commands');
        }
    }

    /**
     * Remove the dummy events directory.
     *
     * @return void
     */
    public function removeEvents(): void
    {
        if (is_dir('events')) {
            rmdir('events');
        }
    }

    /**
     * Remove the dummy listeners directory.
     *
     * @return void
     */
    public function removeListeners(): void
    {
        if (is_dir('listeners')) {
            rmdir('listeners');
        }
    }
}
