<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model;

use Magento\Framework\Session\SessionManager;
use Magento\Framework\Session\Storage;

/**
 * Remembers the order whose number and email address a guest entered.
 */
class Session extends SessionManager
{
    private const ORDER_ID = 'order_id';

    /**
     * Remembers an order.
     *
     * @param int $orderId
     *
     * @return void
     */
    public function setOrderId(int $orderId): void
    {
        $storage = $this->storage;

        if ($storage instanceof Storage) {
            $storage->setData(self::ORDER_ID, $orderId);
        }
    }

    /**
     * Tells whether an order was remembered.
     *
     * @param int $orderId
     *
     * @return bool
     */
    public function hasOrderId(int $orderId): bool
    {
        return $this->getData(self::ORDER_ID) === $orderId;
    }
}
