<?php

namespace App\Actions;

enum IngestResult: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Skipped = 'skipped';
}
