<?php

namespace Modular\Movie\App\RatingCalculator;

enum RatingCalculateMethod: string
{
    case Random = 'random';
    case Sentiment = 'sentiment';
}
