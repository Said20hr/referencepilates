<?php

namespace App\Services;

use RuntimeException;

/** Stripe did not confirm what was asked, so nothing may be changed on the site. */
class StripeActionFailed extends RuntimeException
{
}
