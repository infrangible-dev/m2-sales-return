<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\SalesReturn\Helper\Data;
use Magento\Framework\App\Area;
use Magento\Framework\Escaper;
use Magento\Framework\Mail\Template\TransportBuilderFactory;
use Magento\Sales\Model\Order;

/**
 * Sends the mails about a new request to the shop and to the customer.
 */
class Mail
{
    /**
     * @param TransportBuilderFactory $transportBuilderFactory
     * @param Data $returnHelper
     * @param Escaper $escaper
     * @param Variables $variables
     */
    public function __construct(
        protected TransportBuilderFactory $transportBuilderFactory,
        protected Data $returnHelper,
        protected Escaper $escaper,
        protected Variables $variables
    ) {
    }

    /**
     * Sends the mails.
     *
     * @param Order $order
     * @param array $items
     * @param string $comment
     *
     * @phpstan-param array<int, array{sku: string, name: string, qty: int, reason: string}> $items
     *
     * @return void
     * @throws Exception
     */
    public function send(Order $order, array $items, string $comment): void
    {
        $storeId = (int)$this->variables->stringValueOrDefault($order->getStoreId());

        $variables = [
            'order'   => $order,
            'store'   => $order->getStore(),
            'request' => [
                'customer_name'  => $order->getCustomerName(),
                'customer_email' => $order->getCustomerEmail(),
                'items_html'     => $this->getItemsHtml($items),
                'comment'        => $comment
            ]
        ];

        $recipients = $this->returnHelper->getRecipients($storeId);

        if ($recipients !== []) {
            $this->sendMail($this->returnHelper->getShopTemplate($storeId), $recipients, $variables, $storeId);
        }

        $this->sendMail(
            $this->returnHelper->getTemplate($storeId),
            [$this->variables->stringValueOrDefault($order->getCustomerEmail())],
            $variables,
            $storeId
        );
    }

    /**
     * Sends a mail.
     *
     * @param string $template
     * @param string[] $recipients
     * @param array $variables
     * @param int $storeId
     *
     * @phpstan-param array<string, mixed> $variables
     *
     * @return void
     * @throws Exception
     */
    private function sendMail(string $template, array $recipients, array $variables, int $storeId): void
    {
        $transportBuilder = $this->transportBuilderFactory->create();

        $transportBuilder->setTemplateIdentifier($template);
        $transportBuilder->setTemplateOptions(['area' => Area::AREA_FRONTEND, 'store' => $storeId]);
        $transportBuilder->setTemplateVars($variables);
        $transportBuilder->setFromByScope($this->returnHelper->getSender($storeId), $storeId);

        foreach ($recipients as $recipient) {
            $transportBuilder->addTo($recipient);
        }

        $transportBuilder->getTransport()->sendMessage();
    }

    /**
     * Returns the list of the items.
     *
     * @param array $items
     *
     * @phpstan-param array<int, array{sku: string, name: string, qty: int, reason: string}> $items
     *
     * @return string
     */
    private function getItemsHtml(array $items): string
    {
        $html = '';

        foreach ($items as $item) {
            $text = sprintf('%d × %s (%s)', $item[ 'qty' ], $item[ 'name' ], $item[ 'sku' ]);

            if ($item[ 'reason' ] !== '') {
                $text .= ': ' . $item[ 'reason' ];
            }

            $html .= sprintf(
                '<li>%s</li>',
                $this->variables->stringValueOrDefault($this->escaper->escapeHtml($text))
            );
        }

        return sprintf('<ul>%s</ul>', $html);
    }
}
