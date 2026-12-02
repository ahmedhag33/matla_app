<?php

namespace App\Service\Enum;

enum NewsStatus: string
{
    case IN_REVIEW = 'in_review';
    case APPROVED = 'approved';
    case EDITED = 'edited';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';
}
