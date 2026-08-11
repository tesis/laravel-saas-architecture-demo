<?php

namespace App\Exceptions;

use Exception;

/**
 * Thrown by any PlantHealthProviderInterface implementation when it cannot
 * produce a result (network failure, malformed response, provider outage).
 * Callers catch this one type regardless of which concrete provider is
 * configured — see docs/decisions.md.
 */
class PlantHealthProviderException extends Exception {}
