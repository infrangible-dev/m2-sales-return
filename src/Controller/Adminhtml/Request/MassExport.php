<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Adminhtml\Request;

use Infrangible\SalesReturn\Traits\Request;
use Magento\Framework\Model\AbstractModel;

/**
 * Exports the selected requests as CSV file.
 */
class MassExport extends \Infrangible\BackendWidget\Controller\Backend\Object\MassExport
{
    use Request;

    /**
     * Prevents that a spreadsheet runs a formula, because the requests contain texts of strangers.
     *
     * @param AbstractModel $object
     *
     * @return void
     */
    protected function beforeExport(AbstractModel $object): void
    {
        foreach (['customer_name', 'customer_email', 'comment'] as $field) {
            $value = $object->getData($field);

            if (is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) === 1) {
                $object->setData($field, "'" . $value);
            }
        }
    }
}
