<?php

namespace SigmaPHP\Core\Views;

use SigmaPHP\Core\Events\BeforeRender;
use SigmaPHP\Core\Interfaces\Views\ViewHandlerInterface;
use SigmaPHP\Template\Engine;

/**
 * View Handler Class
 */
class ViewHandler implements ViewHandlerInterface
{
    /**
     * @var Engine $templateEngine
     */
    private $templateEngine;

    /**
     * @var array $httpDirectives
     */
    private $httpDirectives;

    /**
     * ViewHandler Constructor
     *
     * @param string $viewsPath
     * @param string $cachePath
     */
    public function __construct($viewsPath, $cachePath)
    {
        $this->templateEngine = new Engine($viewsPath, $cachePath);
        $this->httpDirectives = require('directives/http.php');
    }

    /**
     * Render html template.
     *
     * @param string $templateName
     * @param array $variables
     * @return string
     */
    public function render($templateName = '', $variables = [])
    {
        // load the flash messages !
        $flashMessages = [];

        if (container('session')->get('_sigma_flash_') != false) {
            $flashMessages = json_decode(
                container('session')->get('_sigma_flash_'),
                true
            );

            container('session')->delete('_sigma_flash_');
        }

        // load the old values !
        $oldValues = [];

        if (container('session')->get('_sigma_old_values_') != false) {
            $oldValues = json_decode(
                container('session')->get('_sigma_old_values_'),
                true
            );

            container('session')->delete('_sigma_old_values_');
        }

        $this->templateEngine->setSharedVariables(array_merge(
            container('shared_template_variables'),
            [
                'flashMessages' => $flashMessages,
                'oldValues' => $oldValues
            ]
        ));

        $templateDirectives = array_merge(
            container('custom_template_directives'),
            $this->httpDirectives
        );

        foreach ($templateDirectives as $name => $callback) {
            $this->templateEngine->registerCustomDirective($name, $callback);
        }

        // fire before render event
        container('dispatcher')->dispatch(new BeforeRender(
            $this->templateEngine,
            $templateName,
            $variables
        ));

        return $this->templateEngine->render($templateName, $variables);
    }

    /**
     * Check if template exists.
     *
     * @param string $templateName
     * @return bool
     */
    public function templateExists($templateName)
    {
        return container('filesystem')->exists(
            concatPath(
                config('app.views_path'), str_replace('.', '/', $templateName)
            )
        );
    }
}
