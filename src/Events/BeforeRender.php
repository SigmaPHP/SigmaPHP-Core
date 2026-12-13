<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;
use SigmaPHP\Template\Engine;

/**
 * Before Render Event Class
 */
class BeforeRender extends Event
{
    /**
     * @var Engine $templateEngine
     */
    protected Engine $templateEngine;

    /**
     * @var string $templateName
     */
    protected string $templateName;

    /**
     * @var array $variables
     */
    protected array $variables;

    /**
     * BeforeRender Constructor
     *
     * @param Engine $templateEngine
     * @param string $templateName
     * @param array $variables
     */
    public function __construct(
        Engine $templateEngine,
        string $templateName,
        array $variables
    ) {
        $this->templateEngine = $templateEngine;
        $this->templateName = $templateName;
        $this->variables = $variables;
    }

    /**
     * Get template engine.
     *
     * @return Engine
     */
    public function getTemplateEngine(): Engine
    {
        return $this->templateEngine;
    }

    /**
     * Get the rendered template name.
     *
     * @return string
     */
    public function getTemplateName(): string
    {
        return $this->templateName;
    }

    /**
     * Get all variables associated with the rendered template.
     *
     * @return array
     */
    public function getVariables(): array
    {
        return $this->variables;
    }
}
