<?php

declare(strict_types=1);

namespace Modular\Movie;

use Modular\Movie\App\AddReview\Handler;
use Modular\Movie\App\Import\Api\Api;
use Modular\Movie\App\Import\ImportCharactersAndEpisodesCommand;
use Modular\Movie\App\Import\ImportReviewsCommand;
use Modular\Movie\App\Import\Mapper;
use Modular\Movie\App\RatingCalculator\RandomRatingCalculator;
use Modular\Movie\App\RatingCalculator\RatingCalculator;
use Modular\Movie\App\RatingCalculator\RatingCalculatorFactory;
use Modular\Movie\App\RatingCalculator\SentimentRatingCalculator;
use Modular\Movie\Infrastructure\Persistence\EpisodeRepository;
use Modular\Movie\Infrastructure\Persistence\ImportRepository;
use Symfony\Component\DependencyInjection\Loader\Configurator\App;

return App::config([
    'imports' => [
        ['resource' => __DIR__ . '/api.php'],
    ],
    'services' => [
        '_defaults' => [
            'public' => false,
        ],

        Handler::class => null,
        Api::class => null,
        Mapper::class => null,

        RatingCalculator::class => null,
        RatingCalculatorFactory::class => null,
        RandomRatingCalculator::class => ['tags' => ['app.rating_calculator']],
        SentimentRatingCalculator::class => ['tags' => ['app.rating_calculator']],

        ImportCharactersAndEpisodesCommand::class => ['tags' => ['console.command']],
        ImportReviewsCommand::class => ['tags' => ['console.command']],

        EpisodeRepository::class => null,
        ImportRepository::class => null,
    ],
]);
