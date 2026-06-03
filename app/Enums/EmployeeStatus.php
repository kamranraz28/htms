<?php

namespace App\Enums;

enum EmployeeStatus: string
{
    case Active = 'active';
    case Probation = 'probation';
    case Notice = 'notice';
    case Suspended = 'suspended';
    case Terminated = 'terminated';
    case Resigned = 'resigned';
    case Retired = 'retired';
}
