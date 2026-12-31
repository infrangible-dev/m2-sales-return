<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Helper\Data;
use Infrangible\SalesReturn\Model\ResourceModel\Request;
use Infrangible\SalesReturn\Model\Returnable;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Item;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Checks which quantities can be returned.
 */
class ReturnableTest extends TestCase
{
    /**
     * Checks the quantity of an item.
     *
     * @param float $recentlyShipped
     * @param float $shipped
     * @param float $refunded
     * @param float $requested
     * @param int $expected
     *
     * @dataProvider getQuantities
     * @return void
     */
    #[DataProvider('getQuantities')]
    public function testGetItems(
        float $recentlyShipped,
        float $shipped,
        float $refunded,
        float $requested,
        int $expected
    ): void {
        $item = $this->createStub(Item::class);

        $item->method('getId')->willReturn('5');
        $item->method('getSku')->willReturn('sku');
        $item->method('getName')->willReturn('Name');
        $item->method('isDummy')->willReturn(false);
        $item->method('getQtyShipped')->willReturn($shipped);
        $item->method('getQtyRefunded')->willReturn($refunded);

        $order = $this->createStub(Order::class);

        $order->method('getId')->willReturn('1');
        $order->method('getStoreId')->willReturn(1);
        $order->method('getAllItems')->willReturn([$item]);

        $helper = $this->createStub(Data::class);

        $helper->method('isEnabled')->willReturn(true);
        $helper->method('getDays')->willReturn(14);

        $resource = $this->createStub(Request::class);

        $resource->method('getShippedQuantities')->willReturn([5 => $recentlyShipped]);
        $resource->method('getRequestedQuantities')->willReturn([5 => $requested]);

        $items = (new Returnable($helper, $resource, new Variables()))->getItems($order);

        $this->assertSame($expected, $items[ 5 ][ 'qty' ] ?? 0);
    }

    /**
     * Returns the quantities.
     *
     * @return array<string, array{float, float, float, float, int}>
     */
    public static function getQuantities(): array
    {
        return [
            'nothing returned'         => [3.0, 3.0, 0.0, 0.0, 3],
            'one part too long ago'    => [1.0, 3.0, 0.0, 0.0, 1],
            'one requested'            => [3.0, 3.0, 0.0, 1.0, 2],
            'requested and refunded'   => [3.0, 3.0, 1.0, 1.0, 2],
            'everything refunded'      => [3.0, 3.0, 3.0, 0.0, 0],
            'parts of a unit are left' => [1.5, 1.5, 0.0, 0.0, 1]
        ];
    }
}
