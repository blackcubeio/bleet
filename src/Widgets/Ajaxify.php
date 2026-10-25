<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Html\Aurelia;
use Blackcube\Bleet\Enums\AjaxifyTriggerMode;
use Blackcube\Html\Html;

/**
 * Ajaxify widget - AJAX component and trigger
 *
 * Usage:
 *   // Trigger attribute on element
 *   Bleet::toggle()->attributes(Bleet::ajaxify()->event('change')->trigger())->render()
 *   Bleet::button()->attributes(Bleet::ajaxify()->url('/api/action')->trigger())->render()
 *
 *   // Error toast texts of the trigger, given by the application (no toast without content)
 *   Bleet::ajaxify()->url('/api/action')->errorTitle('Error')->errorContent('The action failed.')->trigger()
 *
 *   // Ajaxify zone (component)
 *   Bleet::ajaxify('myZone')->url('/api/content')->open()
 *   ... content ...
 *   Bleet::ajaxify()->close()
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Ajaxify
{
    private string $id = '';
    private ?string $url = null;
    private string $verb = 'POST';
    private string $event = 'click';
    private ?AjaxifyTriggerMode $mode = null;
    private ?string $target = null;
    private ?string $method = null;
    private ?string $errorTitle = null;
    private ?string $errorContent = null;

    public function __construct(string $id = '')
    {
        $this->id = $id;
    }

    public function id(string $id): self
    {
        $new = clone $this;
        $new->id = $id;
        return $new;
    }

    public function url(string $url): self
    {
        $new = clone $this;
        $new->url = $url;
        return $new;
    }

    public function verb(string $verb): self
    {
        $new = clone $this;
        $new->verb = $verb;
        return $new;
    }

    public function event(string $event): self
    {
        $new = clone $this;
        $new->event = $event;
        return $new;
    }

    public function mode(AjaxifyTriggerMode $mode): self
    {
        $new = clone $this;
        $new->mode = $mode;
        return $new;
    }

    public function target(string $target): self
    {
        $new = clone $this;
        $new->target = $target;
        return $new;
    }

    public function method(string $method): self
    {
        $new = clone $this;
        $new->method = $method;
        return $new;
    }

    /**
     * Title of the danger toast published when the trigger request fails
     */
    public function errorTitle(string $text): self
    {
        $new = clone $this;
        $new->errorTitle = $text;
        return $new;
    }

    /**
     * Content of the danger toast published when the trigger request fails; without it, no toast
     */
    public function errorContent(string $text): self
    {
        $new = clone $this;
        $new->errorContent = $text;
        return $new;
    }

    /**
     * Returns attributes array for the trigger
     * @return array<string, string>
     */
    public function trigger(): array
    {
        $options = [];

        if ($this->url !== null) {
            $options['url'] = $this->url;
        }
        if ($this->verb !== 'POST') {
            $options['verb'] = $this->verb;
        }
        if ($this->event !== 'click') {
            $options['event'] = $this->event;
        }
        if ($this->id !== '') {
            $options['id'] = $this->id;
        }
        if ($this->mode !== null) {
            $options['mode'] = $this->mode->value;
        }
        if ($this->target !== null) {
            $options['target'] = $this->target;
        }
        if ($this->method !== null) {
            $options['method'] = $this->method;
        }
        if ($this->errorTitle !== null) {
            $options['errorTitle'] = $this->errorTitle;
        }
        if ($this->errorContent !== null) {
            $options['errorContent'] = $this->errorContent;
        }

        $value = '';
        if (empty($options) === false) {
            $value = Aurelia::attributesCustomAttribute($options);
        }

        return ['bleet-ajaxify-trigger' => $value];
    }

    /**
     * Opens the ajaxify component tag
     */
    public function open(): string
    {
        $attributes = [];
        if ($this->id !== '') {
            $attributes['id'] = $this->id;
        }
        if ($this->url !== null) {
            $attributes['url'] = $this->url;
        }

        return Html::openTag('bleet-ajaxify', $attributes);
    }

    /**
     * Closes the ajaxify component tag
     */
    public function close(): string
    {
        return Html::closeTag('bleet-ajaxify');
    }
}
