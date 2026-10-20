<?php

use App\Models\Player;

return [
    'user_model' => [
        'class' => Player::class,
        'fields' => [
            'id' => 'id',
            'avatar_url' => 'avatar_url',
            'heading' => 'name',
            'description' => 'type',
        ],
    ],
    'active_state' => [
        'show' => false,
        'field' => 'is_active',
    ],
    'stacked' => [
        'limit' => 3,
        'modal' => true,
        'modal_width' => 'sm',
    ],
];
