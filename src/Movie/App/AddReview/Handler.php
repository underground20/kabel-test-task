<?php

namespace Modular\Movie\App\AddReview;

use Doctrine\ORM\EntityManagerInterface;
use Modular\Movie\App\RatingCalculator\RatingCalculatorFactory;
use Modular\Movie\Domain\Episode;

final readonly class Handler
{
    public function __construct(
        private RatingCalculatorFactory $ratingCalculatorFactory,
        private EntityManagerInterface $em,
    ) {
    }

    public function addReview(Episode $episode, ReviewInput $input): void
    {
        $calculator = $this->ratingCalculatorFactory->create();
        $episode->addReview(
            $input->author,
            $input->text,
            $calculator->calculate($input->text),
        );
        $this->em->flush();
    }
}
