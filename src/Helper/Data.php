<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Helper;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;

/**
 * The settings of the module.
 */
class Data
{
    private const CONFIG_PATH = 'infrangible_salesreturn/';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(protected Stores $storeHelper, protected Variables $variables)
    {
    }

    /**
     * Tells whether customers can request returns.
     *
     * @param int|null $storeId
     *
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'general/enabled', false, $storeId);
    }

    /**
     * Returns the number of days after the shipment in which an item can be returned.
     *
     * @param int $storeId
     *
     * @return int
     */
    public function getDays(int $storeId): int
    {
        return (int)$this->getValue('general/days', $storeId);
    }

    /**
     * Returns the reasons for a return.
     *
     * @param int $storeId
     *
     * @return string[]
     */
    public function getReasons(int $storeId): array
    {
        return $this->split('/\s*\R\s*/', $this->getValue('general/reasons', $storeId));
    }

    /**
     * Returns the codes of the payment methods whose orders cannot be returned online.
     *
     * @param int $storeId
     *
     * @return string[]
     */
    public function getExcludedPaymentMethods(int $storeId): array
    {
        return $this->split('/,/', $this->getValue('general/excluded_payment_methods', $storeId));
    }

    /**
     * Returns the codes of the shipping methods whose orders cannot be returned online.
     *
     * @param int $storeId
     *
     * @return string[]
     */
    public function getExcludedShippingMethods(int $storeId): array
    {
        return $this->split('/,/', $this->getValue('general/excluded_shipping_methods', $storeId));
    }

    /**
     * Returns the sender of the mails.
     *
     * @param int $storeId
     *
     * @return string
     */
    public function getSender(int $storeId): string
    {
        return $this->getValue('email/sender', $storeId);
    }

    /**
     * Returns the template of the mail to the customer.
     *
     * @param int $storeId
     *
     * @return string
     */
    public function getTemplate(int $storeId): string
    {
        return $this->getValue('email/template', $storeId);
    }

    /**
     * Returns the template of the mail to the shop.
     *
     * @param int $storeId
     *
     * @return string
     */
    public function getShopTemplate(int $storeId): string
    {
        return $this->getValue('email/shop_template', $storeId);
    }

    /**
     * Returns the recipients of the mail to the shop.
     *
     * @param int $storeId
     *
     * @return string[]
     */
    public function getRecipients(int $storeId): array
    {
        return $this->split('/[\s,;]+/', $this->getValue('email/recipients', $storeId));
    }

    /**
     * Splits a setting into its values.
     *
     * @param string $pattern
     * @param string $value
     *
     * @return string[]
     */
    private function split(string $pattern, string $value): array
    {
        $values = preg_split($pattern, trim($value), -1, PREG_SPLIT_NO_EMPTY);

        return $values === false ? [] : $values;
    }

    /**
     * Returns a setting as string.
     *
     * @param string $path
     * @param int $storeId
     *
     * @return string
     */
    private function getValue(string $path, int $storeId): string
    {
        return $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig(self::CONFIG_PATH . $path, null, false, $storeId)
        );
    }
}
