<?php

namespace App\Exceptions;

use Exception;

/**
 * Thrown for problems the CUSTOMER can understand (out of stock, item removed...).
 * The message of this exception is safe to show on the website.
 * Any other exception = internal error -> logged, customer sees a generic message.
 */
class CheckoutException extends Exception
{
}
