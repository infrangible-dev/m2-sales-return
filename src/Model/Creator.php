<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Order as OrderHelper;
use Infrangible\SalesReturn\Helper\Data;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;

/**
 * Creates the requests of the customers.
 */
class Creator
{
    private const COMMENT_LENGTH = 5000;

    /**
     * @param Data $returnHelper
     * @param Returnable $returnable
     * @param RequestFactory $requestFactory
     * @param ResourceModel\Request $requestResource
     * @param Mail $mail
     * @param OrderHelper $orderHelper
     * @param Variables $variables
     * @param LoggerInterface $logging
     */
    public function __construct(
        protected Data $returnHelper,
        protected Returnable $returnable,
        protected RequestFactory $requestFactory,
        protected ResourceModel\Request $requestResource,
        protected Mail $mail,
        protected OrderHelper $orderHelper,
        protected Variables $variables,
        protected LoggerInterface $logging
    ) {
    }

    /**
     * Saves a request and informs the customer and the shop.
     *
     * @param Order $order
     * @param array $input
     * @param string $comment
     *
     * @phpstan-param array<int|string, mixed> $input quantity and reason by order item ID
     *
     * @return void
     * @throws Exception
     */
    public function create(Order $order, array $input, string $comment): void
    {
        $comment = mb_substr(trim(mb_scrub($comment, 'UTF-8')), 0, self::COMMENT_LENGTH, 'UTF-8');
        $orderId = (int)$this->variables->stringValueOrDefault($order->getId());

        $items = $this->requestResource->runInTransaction(
            function () use ($order, $orderId, $input, $comment): array {
                $this->requestResource->lockOrder($orderId);

                $items = $this->getItems($order, $input);

                $this->save($order, $orderId, $items, $comment);

                return $items;
            }
        );

        $this->inform($order, $items, $comment);
    }

    /**
     * Saves the request with its items.
     *
     * @param Order $order
     * @param int $orderId
     * @param array $items
     * @param string $comment
     *
     * @phpstan-param array<int, array{sku: string, name: string, qty: int, reason: string}> $items
     *
     * @return void
     * @throws Exception
     */
    private function save(Order $order, int $orderId, array $items, string $comment): void
    {
        $request = $this->requestFactory->create();

        $request->setData('order_id', $orderId);
        $request->setData('order_number', $order->getIncrementId());
        $request->setData('store_id', $order->getStoreId());
        $request->setData('customer_name', $order->getCustomerName());
        $request->setData('customer_email', $order->getCustomerEmail());
        $request->setData('comment', $comment);
        $request->setData('status', Request::STATUS_NEW);

        $this->requestResource->save($request);
        $this->requestResource->saveItems($this->variables->intValue($request->getId()), $items);
    }

    /**
     * Returns the selected items, after they were checked.
     *
     * @param Order $order
     * @param array $input
     *
     * @phpstan-param array<int|string, mixed> $input
     *
     * @return array
     * @phpstan-return non-empty-array<int, array{sku: string, name: string, qty: int, reason: string}>
     * @throws LocalizedException
     */
    private function getItems(Order $order, array $input): array
    {
        $reasons = $this->returnHelper->getReasons((int)$this->variables->stringValueOrDefault($order->getStoreId()));
        $items = [];

        foreach ($this->returnable->getItems($order) as $itemId => $item) {
            $values = $input[ $itemId ] ?? null;
            $values = is_array($values) ? $values : [];
            $quantity = (int)$this->variables->stringValueOrDefault($values[ 'qty' ] ?? 0);
            $reason = $this->variables->stringValueOrDefault($values[ 'reason' ] ?? '');

            if ($quantity <= 0) {
                continue;
            }

            if ($quantity > $item[ 'qty' ]) {
                throw new LocalizedException(
                    __('You can return at most %1 of "%2".', $item[ 'qty' ], $item[ 'name' ])
                );
            }

            if ($reasons !== [] && ! in_array($reason, $reasons, true)) {
                throw new LocalizedException(__('Please select a reason for each item.'));
            }

            $items[ $itemId ] = [
                'sku'    => $item[ 'sku' ],
                'name'   => $item[ 'name' ],
                'qty'    => $quantity,
                'reason' => $reasons === [] ? '' : $reason
            ];
        }

        if ($items === []) {
            throw new LocalizedException(__('Please select at least one item.'));
        }

        return $items;
    }

    /**
     * Sends the mails and adds the comment to the order. Errors are only logged, because the request is saved.
     *
     * @param Order $order
     * @param array $items
     * @param string $comment
     *
     * @phpstan-param array<int, array{sku: string, name: string, qty: int, reason: string}> $items
     *
     * @return void
     */
    private function inform(Order $order, array $items, string $comment): void
    {
        try {
            $this->orderHelper->saveOrderHistory(
                $this->orderHelper->createOrderHistoryModel(
                    __('The customer requested a return.')->render(),
                    $this->variables->stringValue($order->getStatus()),
                    $order
                )
            );
        } catch (Exception $exception) {
            $this->logging->error($exception);
        }

        try {
            $this->mail->send($order, $items, $comment);
        } catch (Exception $exception) {
            $this->logging->error($exception);
        }
    }
}
