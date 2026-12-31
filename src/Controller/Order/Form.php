<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Order;

use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Block\Form as FormBlock;
use Infrangible\SalesReturn\Model\Access;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * The page with the items of an order.
 */
class Form implements HttpGetActionInterface
{
    /**
     * @param RequestInterface $request
     * @param PageFactory $pageFactory
     * @param RedirectFactory $redirectFactory
     * @param Access $access
     * @param Variables $variables
     */
    public function __construct(
        protected RequestInterface $request,
        protected PageFactory $pageFactory,
        protected RedirectFactory $redirectFactory,
        protected Access $access,
        protected Variables $variables
    ) {
    }

    /**
     * Shows the page, or asks for the order if the visitor may not see it.
     *
     * @return Page|Redirect
     */
    public function execute(): Page|Redirect
    {
        $orderId = (int)$this->variables->stringValueOrDefault($this->request->getParam('order_id'));
        $order = $this->access->getOrder($orderId);

        if ($order === null) {
            return $this->redirectFactory->create()->setPath('*/index/index');
        }

        $page = $this->pageFactory->create();

        $page->getConfig()->getTitle()->set(
            __('Return Items of Order %1', $this->variables->stringValue($order->getIncrementId()))->render()
        );
        $page->getConfig()->setRobots('NOINDEX,NOFOLLOW');

        $block = $page->getLayout()->getBlock('infrangible_sales_return_form');

        if ($block instanceof FormBlock) {
            $block->setOrder($order);
        }

        return $page;
    }
}
