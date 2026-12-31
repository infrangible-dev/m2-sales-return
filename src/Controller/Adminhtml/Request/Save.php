<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Adminhtml\Request;

use Infrangible\SalesReturn\Traits\Request;

/**
 * Saves the status and the note of a request.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Request;

    /**
     * Returns the message after a request was created. Requests are only created in the shop.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return $this->getObjectUpdatedMessage();
    }

    /**
     * Returns the message after a request was changed.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return __('The return request was saved.')->render();
    }
}
