<?php

declare(strict_types=1);

namespace Modular\Movie;

use Modular\Movie\Api\AddReview\AddAction;
use Modular\Movie\Api\EpisodesList\GetListQuery;
use Modular\Movie\Api\EpisodesList\ListAction;

use Symfony\Component\DependencyInjection\Loader\Configurator\App;

return App::config([
    'services' => [
        '_defaults' => [
            'public' => false,
        ],

        GetListQuery::class => null,
        AddAction::class => null,
        ListAction::class => null,
    ],
]);
