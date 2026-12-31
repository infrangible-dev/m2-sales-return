<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Order as OrderHelper;
use Magento\Customer\Model\Session;
use Magento\Sales\Model\Order;

/**
 * Decides who may see an order: its customer, and guests who entered its number and email address.
 */
class Access
{
    private const SESSION_KEY = 'infrangible_sales_return_order_id';

    /**
     * @param Session $customerSession
     * @param OrderHelper $orderHelper
     * @param Variables $variables
     */
    public function __construct(
        protected Session $customerSession,
        protected OrderHelper $orderHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Gives the visitor access to an order, if the number and the email address match.
     *
     * @param string $number
     * @param string $email
     *
     * @return int|null ID of the order
     */
    public function find(string $number, string $email): ?int
    {
        if ($number === '' || $email === '') {
            return null;
        }

        $order = $this->orderHelper->loadOrderByIncrementId($number);
        $orderId = (int)$this->variables->stringValueOrDefault($order->getId());
        $orderEmail = $this->variables->stringValueOrDefault($order->getCustomerEmail());

        if ($orderId === 0 || mb_strtolower($orderEmail) !== mb_strtolower($email)) {
            return null;
        }

        $this->customerSession->setData(self::SESSION_KEY, $orderId);

        return $orderId;
    }

    /**
     * Returns an order, if the visitor may see it.
     *
     * @param int $orderId
     *
     * @return Order|null
     */
    public function getOrder(int $orderId): ?Order
    {
        if ($orderId <= 0) {
            return null;
        }

        $order = $this->orderHelper->loadOrder($orderId);

        if ((int)$this->variables->stringValueOrDefault($order->getId()) !== $orderId) {
            return null;
        }

        if ($this->customerSession->getData(self::SESSION_KEY) === $orderId) {
            return $order;
        }

        $customerId = (int)$this->variables->stringValueOrDefault($this->customerSession->getCustomerId());
        $orderCustomerId = (int)$this->variables->stringValueOrDefault($order->getCustomerId());

        return $customerId > 0 && $customerId === $orderCustomerId ? $order : null;
    }
}
