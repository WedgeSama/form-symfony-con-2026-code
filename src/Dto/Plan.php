<?php

namespace App\Dto;

enum Plan: string
{
    case Free = 'free';
    case Pro = 'pro';
    case Team = 'team';
}
