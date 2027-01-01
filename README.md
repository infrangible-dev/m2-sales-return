# Infrangible Sales Returns

Lets customers and guests request the return of items themselves. The requests are listed in the admin. Magento Open
Source has no returns, they are only part of Adobe Commerce.

## In the shop

- Customers with an account find the button **Return Items** in their orders.
- Everybody else uses the link **Return Items** in the footer and enters the order number and the email address of the
  order.

The customer selects the quantity and the reason for each item and can add a comment. Afterwards, the customer and the
shop get a mail.

Only items that were shipped within the return period can be selected, and never more than were shipped. Items that were
refunded or are part of another request are subtracted. Requests that were rejected do not count.

## In the admin

Sales > Operations > Returns lists the requests with their items and reasons. Each request has a status (new, accepted,
completed or rejected) and an internal note. A new request is also added to the comments of the order.

The module does not create credit memos and return labels, and the customer gets no mail when the status changes.

## Configuration

Stores > Configuration > Infrangible Solutions > Sales Returns, per store view. The module is disabled by default.

- **Return Period (Days):** counted from the shipment of the item, by default 14 days. Your legal obligations can
  require more, for example because the period starts with the delivery.
- **Reasons:** one per line, in the language of the store view. Without reasons, the customer is not asked for one.
- **Excluded Payment Methods** and **Excluded Shipping Methods:** orders with these methods cannot be returned online.
- The sender, the templates and the recipients of the mails.

The page has the address `infrangible_salesreturn`. A URL rewrite can give it another one.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

The module works with Luma and with the Hyvä theme. The Hyvä theme has fixed links in its footer, so add the link to
`infrangible_salesreturn` there yourself.

## Installation

```bash
composer require infrangible/m2-sales-return
bin/magento module:enable Infrangible_SalesReturn
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Sales Returns is licensed under the MIT License - see the LICENSE file for details.
