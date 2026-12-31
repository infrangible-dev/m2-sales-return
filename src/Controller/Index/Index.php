<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Index;

use Infrangible\SalesReturn\Helper\Data;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\Forward;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * The page on which the visitor enters the number and the email address of the order.
 */
class Index implements HttpGetActionInterface
{
    /**
     * @param PageFactory $pageFactory
     * @param ForwardFactory $forwardFactory
     * @param Data $returnHelper
     */
    public function __construct(
        protected PageFactory $pageFactory,
        protected ForwardFactory $forwardFactory,
        protected Data $returnHelper
    ) {
    }

    /**
     * Shows the page.
     *
     * @return Page|Forward
     */
    public function execute(): Page|Forward
    {
        if (! $this->returnHelper->isEnabled()) {
            return $this->forwardFactory->create()->forward('noroute');
        }

        $page = $this->pageFactory->create();

        $page->getConfig()->getTitle()->set(__('Return Items')->render());

        return $page;
    }
}
