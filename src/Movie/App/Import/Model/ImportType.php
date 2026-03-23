<?php

namespace Modular\Movie\App\Import\Model;

enum ImportType: string
{
    case Character = 'character';
    case Episode = 'episode';
}
