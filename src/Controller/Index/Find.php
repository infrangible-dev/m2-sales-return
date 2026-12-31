<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Index;

use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Model\Access;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\ManagerInterface;

/**
 * Looks for the order that a visitor entered.
 */
class Find implements HttpPostActionInterface
{
    /**
     * @param RequestInterface $request
     * @param RedirectFactory $redirectFactory
     * @param ManagerInterface $messageManager
     * @param Access $access
     * @param Variables $variables
     */
    public function __construct(
        protected RequestInterface $request,
        protected RedirectFactory $redirectFactory,
        protected ManagerInterface $messageManager,
        protected Access $access,
        protected Variables $variables
    ) {
    }

    /**
     * Leads to the items of the order. The message does not tell which of the two values is wrong.
     *
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $orderId = $this->access->find(
            trim($this->variables->stringValueOrDefault($this->request->getParam('order_number'))),
            trim($this->variables->stringValueOrDefault($this->request->getParam('email')))
        );

        $redirect = $this->redirectFactory->create();

        if ($orderId === null) {
            $this->messageManager->addErrorMessage(
                __('There is no order with this number and email address.')->render()
            );

            return $redirect->setPath('*/*/index');
        }

        return $redirect->setPath('*/order/form', ['order_id' => $orderId]);
    }
}
