<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model\Config\Source;

use Infrangible\SalesReturn\Model\Request;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * The states of a request.
 */
class Status implements OptionSourceInterface
{
    /**
     * Returns the states by their values.
     *
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            Request::STATUS_NEW       => __('New')->render(),
            Request::STATUS_ACCEPTED  => __('Accepted')->render(),
            Request::STATUS_COMPLETED => __('Completed')->render(),
            Request::STATUS_REJECTED  => __('Rejected')->render()
        ];
    }

    /**
     * Returns the states for a select field.
     *
     * @return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [];

        foreach ($this->toArray() as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }
}
