<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth'          => \App\Filters\AuthFilter::class,
        'admin'         => \App\Filters\AdminFilter::class,
        'pemilik'       => \App\Filters\PemilikFilter::class,
    ];

    public $globals = [
        'before' => [
            'csrf' => ['except' => ['api/*']],
            'invalidchars'
        ],
        'after' => [
            'toolbar',
            'secureheaders'
        ],
    ];

    public $methods = [];

    public $filters = [
        'auth' => [
            'before' => [
                'dashboard/*',
                'pemesanan/*',
                'pembayaran/*',
                'admin/*',
                'pemilik/*',
                'notifikasi/*'
            ]
        ],
        'admin' => [
            'before' => [
                'admin/*'
            ]
        ],
        'pemilik' => [
            'before' => [
                'pemilik/*'
            ]
        ]
    ];
}