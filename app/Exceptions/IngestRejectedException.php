<?php

namespace App\Exceptions;

use RuntimeException;

/** An ingest item that cannot be accepted; the message is returned to the scraper. */
class IngestRejectedException extends RuntimeException {}
