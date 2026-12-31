<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Block\Adminhtml\Request;

use Exception;
use Infrangible\SalesReturn\Model\Config\Source\Status;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\FileSystemException;

/**
 * The list of the requests.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Sorts the newest requests first.
     *
     * @return void
     * @throws FileSystemException
     */
    public function _construct(): void
    {
        parent::_construct();

        $this->setDefaultSort('request_id');
        $this->setDefaultDir('DESC');
    }

    /**
     * Shows all requests.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- all requests
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addNumberColumn('request_id', __('ID')->render());
        $this->addDatetimeColumn('created_at', __('Time')->render());
        $this->addStoreStructureColumn('store_id');
        $this->addTextColumn('order_number', __('Order Number')->render());
        $this->addTextColumn('customer_name', __('Name')->render());
        $this->addTextColumn('customer_email', __('Email')->render());
        $this->addOptionsClassCallbackColumn('status', __('Status')->render(), Status::class, 'toArray');
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
