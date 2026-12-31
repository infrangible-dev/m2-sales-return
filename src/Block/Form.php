<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Block;

use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Helper\Data;
use Infrangible\SalesReturn\Model\Returnable;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Model\Order;

/**
 * The form with the items of an order.
 */
class Form extends Template
{
    /** @var Order|null */
    private ?Order $order = null;

    /**
     * @param Context $context
     * @param Data $returnHelper
     * @param Returnable $returnable
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Data $returnHelper,
        protected Returnable $returnable,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Sets the order.
     *
     * @param Order $order
     *
     * @return void
     */
    public function setOrder(Order $order): void
    {
        $this->order = $order;
    }

    /**
     * Returns the ID of the order.
     *
     * @return int
     */
    public function getOrderId(): int
    {
        return (int)$this->variables->stringValueOrDefault($this->order?->getId());
    }

    /**
     * Returns the items that can be returned with their largest quantity.
     *
     * @return array
     * @phpstan-return array<int, array{sku: string, name: string, qty: int}>
     */
    public function getItems(): array
    {
        return $this->order === null ? [] : $this->returnable->getItems($this->order);
    }

    /**
     * Returns the reasons for a return.
     *
     * @return string[]
     */
    public function getReasons(): array
    {
        $storeId = (int)$this->variables->stringValueOrDefault($this->order?->getStoreId());

        return $this->returnHelper->getReasons($storeId);
    }
}
