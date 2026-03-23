<?php

namespace Modular\Movie\App\RatingCalculator;

interface RatingCalculator
{
    public function calculate(string $text): int;
}
