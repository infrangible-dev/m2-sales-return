<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesReturn\Controller\Adminhtml\Request;

use Infrangible\SalesReturn\Traits\Request;

/**
 * Shows the form of a request.
 */
class Edit extends \Infrangible\BackendWidget\Controller\Backend\Object\Edit
{
    use Request;
}
