<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Block\Adminhtml\Request;

use Infrangible\SalesReturn\Model\ResourceModel\Request;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;

/**
 * The items of a request with their quantities and reasons.
 */
class Items extends AbstractBlock
{
    /**
     * @param Context $context
     * @param Request $requestResource
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected Request $requestResource, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Returns the list of the items.
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        $requestId = $this->getData('request_id');
        $html = '';

        foreach ($this->requestResource->getItems(is_numeric($requestId) ? (int)$requestId : 0) as $item) {
            $text = sprintf('%d × %s (%s)', $item[ 'qty' ], $item[ 'name' ], $item[ 'sku' ]);

            if ($item[ 'reason' ] !== '') {
                $text .= ': ' . $item[ 'reason' ];
            }

            $html .= $this->_escaper->escapeHtml($text) . '<br>';
        }

        return $html;
    }
}
