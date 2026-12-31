<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model\ResourceModel\Request;

use Infrangible\SalesReturn\Model\Request;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * The requests for returns.
 */
class Collection extends AbstractCollection
{
    /**
     * Initializes the model and resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Request::class, \Infrangible\SalesReturn\Model\ResourceModel\Request::class);
    }
}
