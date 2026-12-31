<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Block\Adminhtml\Request;

use Infrangible\SalesReturn\Model\Config\Source\Status;
use Infrangible\SalesReturn\Model\Request;
use Infrangible\SalesReturn\Model\ResourceModel;
use Magento\Framework\Data\Form as DataForm;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * The form of a request. Only the status and the note can be changed.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param DataForm $form
     *
     * @return void
     */
    protected function prepareFields(DataForm $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('Return Request')->render()]);

        $orderNumber = sprintf(
            '<a href="%s">%s</a>',
            $this->_escaper->escapeUrl(
                $this->getUrl('sales/order/view', ['order_id' => $this->getText('order_id')])
            ),
            $this->escape($this->getText('order_number'))
        );

        $this->addNote($fieldSet, 'order_number_note', __('Order Number')->render(), $orderNumber);
        $this->addNote($fieldSet, 'name_note', __('Name')->render(), $this->escape($this->getText('customer_name')));
        $this->addNote($fieldSet, 'email_note', __('Email')->render(), $this->escape($this->getText('customer_email')));
        $this->addNote($fieldSet, 'items_note', __('Items')->render(), $this->getItemsHtml());
        $this->addNote(
            $fieldSet,
            'comment_note',
            __('Comment')->render(),
            nl2br($this->escape($this->getText('comment')))
        );

        $this->addOptionsClassField(
            $fieldSet,
            'status',
            __('Status')->render(),
            Status::class,
            Request::STATUS_NEW,
            true
        );
        $this->addTextareaField($fieldSet, 'note', __('Internal Note')->render());
    }

    /**
     * Adds a value that cannot be changed.
     *
     * @param Fieldset $fieldSet
     * @param string $elementId
     * @param string $label
     * @param string $html
     *
     * @return void
     */
    private function addNote(Fieldset $fieldSet, string $elementId, string $label, string $html): void
    {
        $fieldSet->addField($elementId, 'note', ['label' => $label, 'text' => $html]);
    }

    /**
     * Returns the list of the items.
     *
     * @return string
     */
    private function getItemsHtml(): string
    {
        $request = $this->getObject();
        $resource = $request->getResource();
        $html = '';

        if ($resource instanceof ResourceModel\Request) {
            foreach ($resource->getItems((int)$this->getText('request_id')) as $item) {
                $text = sprintf('%d × %s (%s)', $item[ 'qty' ], $item[ 'name' ], $item[ 'sku' ]);

                if ($item[ 'reason' ] !== '') {
                    $text .= ': ' . $item[ 'reason' ];
                }

                $html .= $this->escape($text) . '<br>';
            }
        }

        return $html;
    }

    /**
     * Returns a value of the request.
     *
     * @param string $key
     *
     * @return string
     */
    private function getText(string $key): string
    {
        $value = $this->getObject()->getData($key);

        return is_scalar($value) ? (string)$value : '';
    }

    /**
     * Returns the escaped text.
     *
     * @param string $text
     *
     * @return string
     */
    private function escape(string $text): string
    {
        $escaped = $this->_escaper->escapeHtml($text);

        return is_string($escaped) ? $escaped : '';
    }
}
