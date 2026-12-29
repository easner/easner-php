<?php

declare(strict_types=1);

namespace Easner;

/** An HttpClient throws this when a request does not get through. Callers of the library see EasnerException. */
final class ConnectionException extends \RuntimeException
{
}
