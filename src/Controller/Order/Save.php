<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Order;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Model\Access;
use Infrangible\SalesReturn\Model\Creator;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Saves the request of a customer.
 */
class Save implements HttpPostActionInterface
{
    /**
     * @param RequestInterface $request
     * @param RedirectFactory $redirectFactory
     * @param ManagerInterface $messageManager
     * @param Access $access
     * @param Creator $creator
     * @param Variables $variables
     * @param LoggerInterface $logging
     */
    public function __construct(
        protected RequestInterface $request,
        protected RedirectFactory $redirectFactory,
        protected ManagerInterface $messageManager,
        protected Access $access,
        protected Creator $creator,
        protected Variables $variables,
        protected LoggerInterface $logging
    ) {
    }

    /**
     * Saves the request. After an error, the customer returns to the items.
     *
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $redirect = $this->redirectFactory->create();
        $orderId = (int)$this->variables->stringValueOrDefault($this->request->getParam('order_id'));
        $order = $this->access->getOrder($orderId);

        if ($order === null) {
            return $redirect->setPath('*/index/index');
        }

        $items = $this->request->getParam('items');

        try {
            $this->creator->create(
                $order,
                is_array($items) ? $items : [],
                $this->variables->stringValueOrDefault($this->request->getParam('comment'))
            );

            $this->messageManager->addSuccessMessage(
                __('We received your return request and sent you a confirmation by email.')->render()
            );

            return $redirect->setPath('*/index/index');
        } catch (LocalizedException $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());
        } catch (Exception $exception) {
            $this->logging->error($exception);

            $this->messageManager->addErrorMessage(__('Your return request could not be saved.')->render());
        }

        return $redirect->setPath('*/*/form', ['order_id' => $order->getId()]);
    }
}
