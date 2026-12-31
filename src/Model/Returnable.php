<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model;

use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Helper\Data;
use Magento\Sales\Model\Order;

/**
 * Finds the items of an order that can be returned.
 */
class Returnable
{
    private const SECONDS_PER_DAY = 86400;

    /**
     * @param Data $returnHelper
     * @param ResourceModel\Request $requestResource
     * @param Variables $variables
     */
    public function __construct(
        protected Data $returnHelper,
        protected ResourceModel\Request $requestResource,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the items that can be returned with their largest quantity.
     *
     * @param Order $order
     *
     * @return array
     * @phpstan-return array<int, array{sku: string, name: string, qty: int}> by order item ID
     */
    public function getItems(Order $order): array
    {
        $orderId = (int)$this->variables->stringValueOrDefault($order->getId());
        $storeId = (int)$this->variables->stringValueOrDefault($order->getStoreId());

        if (! $this->returnHelper->isEnabled($storeId) || $this->isExcluded($order, $storeId)) {
            return [];
        }

        $shipped = $this->requestResource->getShippedQuantities(
            $orderId,
            gmdate('Y-m-d H:i:s', time() - $this->returnHelper->getDays($storeId) * self::SECONDS_PER_DAY)
        );

        if ($shipped === []) {
            return [];
        }

        $requested = $this->requestResource->getRequestedQuantities($orderId);
        $items = [];

        foreach ($order->getAllItems() as $item) {
            $itemId = (int)$this->variables->stringValueOrDefault($item->getId());

            // the items of a set that is shipped as a whole are returned as a whole
            if (! isset($shipped[ $itemId ]) || $item->isDummy(true)) {
                continue;
            }

            // refunded items were usually requested before, so that they must not be subtracted twice
            $returned = max((float)$item->getQtyRefunded(), $requested[ $itemId ] ?? 0.0);
            $quantity = (int)floor(min($shipped[ $itemId ], (float)$item->getQtyShipped() - $returned));

            if ($quantity > 0) {
                $items[ $itemId ] = [
                    'sku'  => $this->variables->stringValueOrDefault($item->getSku()),
                    'name' => $this->variables->stringValueOrDefault($item->getName()),
                    'qty'  => $quantity
                ];
            }
        }

        return $items;
    }

    /**
     * Tells whether orders with the payment or shipping method of the order cannot be returned online.
     *
     * @param Order $order
     * @param int $storeId
     *
     * @return bool
     */
    private function isExcluded(Order $order, int $storeId): bool
    {
        return in_array(
            $order->getPayment()?->getMethod(),
            $this->returnHelper->getExcludedPaymentMethods($storeId),
            true
        ) || in_array(
            $order->getShippingMethod(),
            $this->returnHelper->getExcludedShippingMethods($storeId),
            true
        );
    }
}
