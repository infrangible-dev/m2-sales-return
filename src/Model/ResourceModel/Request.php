<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model\ResourceModel;

use Exception;
use FeWeDev\Base\Variables;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;

/**
 * The tables of the requests and their items.
 */
class Request extends AbstractDb
{
    private const TABLE = 'infrangible_sales_return';

    private const ITEM_TABLE = 'infrangible_sales_return_item';

    /**
     * @param Context $context
     * @param Variables $variables
     */
    public function __construct(Context $context, protected Variables $variables)
    {
        parent::__construct($context, 'sales');
    }

    /**
     * Initializes the table and its primary key.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(self::TABLE, 'request_id');
    }

    /**
     * Runs an action in a transaction and returns its result.
     *
     * @param callable $action
     *
     * @phpstan-template T
     * @phpstan-param callable(): T $action
     *
     * @return mixed
     * @phpstan-return T
     * @throws Exception
     */
    public function runInTransaction(callable $action): mixed
    {
        $connection = $this->getSalesConnection();

        $connection->beginTransaction();

        try {
            $result = $action();

            $connection->commit();

            return $result;
        } catch (Exception $exception) {
            $connection->rollBack();

            throw $exception;
        }
    }

    /**
     * Locks an order until the end of the transaction, so that two requests cannot return the same items.
     *
     * @param int $orderId
     *
     * @return void
     */
    public function lockOrder(int $orderId): void
    {
        $connection = $this->getSalesConnection();

        $select = $connection->select()->from($this->getTable('sales_order'), ['entity_id']);
        $select->where('entity_id = ?', $orderId);
        $select->forUpdate();

        $connection->fetchOne($select);
    }

    /**
     * Returns the quantities that were shipped since a time.
     *
     * @param int $orderId
     * @param string $since
     *
     * @return array
     * @phpstan-return array<int, float> quantity by order item ID
     */
    public function getShippedQuantities(int $orderId, string $since): array
    {
        $select = $this->getSalesConnection()->select();

        $select->from(['item' => $this->getTable('sales_shipment_item')], ['order_item_id', 'qty' => 'SUM(item.qty)']);
        $select->join(
            ['shipment' => $this->getTable('sales_shipment')],
            'shipment.entity_id = item.parent_id',
            []
        );
        $select->where('shipment.order_id = ?', $orderId);
        $select->where('shipment.created_at >= ?', $since);
        $select->group('item.order_item_id');

        return $this->getQuantities($this->getSalesConnection()->fetchPairs($select));
    }

    /**
     * Returns the quantities of the requests that were not rejected.
     *
     * @param int $orderId
     *
     * @return array
     * @phpstan-return array<int, float> quantity by order item ID
     */
    public function getRequestedQuantities(int $orderId): array
    {
        $select = $this->getSalesConnection()->select();

        $select->from(['item' => $this->getTable(self::ITEM_TABLE)], ['order_item_id', 'qty' => 'SUM(item.qty)']);
        $select->join(
            ['request' => $this->getTable(self::TABLE)],
            'request.request_id = item.request_id',
            []
        );
        $select->where('request.order_id = ?', $orderId);
        $select->where('request.status <> ?', \Infrangible\SalesReturn\Model\Request::STATUS_REJECTED);
        $select->group('item.order_item_id');

        return $this->getQuantities($this->getSalesConnection()->fetchPairs($select));
    }

    /**
     * Saves the items of a new request.
     *
     * @param int $requestId
     * @param array $items
     *
     * @phpstan-param array<int, array{sku: string, name: string, qty: int, reason: string}> $items by order item ID
     *
     * @return void
     */
    public function saveItems(int $requestId, array $items): void
    {
        $rows = [];

        foreach ($items as $orderItemId => $item) {
            $rows[] = ['request_id' => $requestId, 'order_item_id' => $orderItemId] + $item;
        }

        $this->getSalesConnection()->insertMultiple($this->getTable(self::ITEM_TABLE), $rows);
    }

    /**
     * Returns the items of a request.
     *
     * @param int $requestId
     *
     * @return array
     * @phpstan-return array<int, array{sku: string, name: string, qty: int, reason: string}>
     */
    public function getItems(int $requestId): array
    {
        $select = $this->getSalesConnection()->select();

        $select->from($this->getTable(self::ITEM_TABLE), ['sku', 'name', 'qty', 'reason']);
        $select->where('request_id = ?', $requestId);
        $select->order('item_id ASC');

        return array_map(
            fn (array $row): array => [
                'sku'    => $this->variables->stringValueOrDefault($row[ 'sku' ]),
                'name'   => $this->variables->stringValueOrDefault($row[ 'name' ]),
                'qty'    => $this->variables->intValue($row[ 'qty' ]),
                'reason' => $this->variables->stringValueOrDefault($row[ 'reason' ])
            ],
            array_values($this->getSalesConnection()->fetchAll($select))
        );
    }

    /**
     * Returns the values of the database as numbers.
     *
     * @param array $pairs
     *
     * @phpstan-param array<int|string, mixed> $pairs
     *
     * @return array
     * @phpstan-return array<int, float>
     */
    private function getQuantities(array $pairs): array
    {
        $quantities = [];

        foreach ($pairs as $orderItemId => $quantity) {
            $quantities[ (int)$orderItemId ] = is_numeric($quantity) ? (float)$quantity : 0.0;
        }

        return $quantities;
    }

    /**
     * Returns the connection of the orders.
     *
     * @return AdapterInterface
     */
    private function getSalesConnection(): AdapterInterface
    {
        return $this->_resources->getConnection($this->connectionName);
    }
}
