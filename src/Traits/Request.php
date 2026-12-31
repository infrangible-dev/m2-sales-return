<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Traits;

/**
 * The settings of the pages with the requests.
 */
trait Request
{
    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_SalesReturn';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'requests';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'requests';
    }

    /**
     * Returns the title of the page.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return __('Returns')->render();
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'Request';
    }

    /**
     * Returns the name of the request parameter with the ID of a request.
     *
     * @return string|null
     */
    protected function getObjectField(): ?string
    {
        return 'request_id';
    }

    /**
     * Requests only come from the customers.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return false;
    }

    /**
     * The status and the note of requests can be changed.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return true;
    }

    /**
     * The form shows all values.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Requests can be deleted.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return true;
    }

    /**
     * Several requests can be deleted at once.
     *
     * @return bool
     */
    protected function allowMassDelete(): bool
    {
        return true;
    }

    /**
     * Requests can be exported.
     *
     * @return bool
     */
    protected function allowExport(): bool
    {
        return true;
    }

    /**
     * Returns the message for a request that does not exist.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return __('The return request does not exist anymore.')->render();
    }

    /**
     * Returns the message after a request was deleted.
     *
     * @return string
     */
    protected function getObjectDeletedMessage(): string
    {
        return __('The return request was deleted.')->render();
    }

    /**
     * Returns the message after several requests were deleted.
     *
     * @return string
     */
    protected function getObjectsDeletedMessage(): string
    {
        return __('Deleted return requests: %1', '%d')->render();
    }
}
