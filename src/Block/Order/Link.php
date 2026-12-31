<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Block\Order;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Registry;
use Infrangible\SalesReturn\Model\Returnable;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Model\Order;

/**
 * The button in an order of the customer account.
 */
class Link extends Template
{
    /**
     * @param Context $context
     * @param Registry $registryHelper
     * @param Returnable $returnable
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Registry $registryHelper,
        protected Returnable $returnable,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the address of the items of the order, or null if nothing can be returned.
     *
     * @return string|null
     */
    public function getReturnUrl(): ?string
    {
        $order = $this->registryHelper->registry('current_order');

        if (! $order instanceof Order || $this->returnable->getItems($order) === []) {
            return null;
        }

        return $this->getUrl(
            'infrangible_salesreturn/order/form',
            ['order_id' => $this->variables->intValue($order->getId())]
        );
    }
}
