<?php

namespace Modules\Companies\Enums;

enum CompanyStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
}
