<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | This option controls the default cache connection that gets used while
    | using this caching library. This connection is used when another is
    | not explicitly specified when executing a given caching function.
    |
    */

    "default" => env("CACHE_STORE", "file"),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the cache "stores" for your application as
    | well as their drivers. You may even define multiple stores for the
    | same cache driver to group types of items stored in your caches.
    |
    */

    "stores" => [
        "file" => [
            "driver" => "file",
            "path" => storage_path("framework/cache/data"),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    |
    | When utilizing the APC, database, or memcached stores, Laravel might
    | request a key prefix. This prefix is used to avoid collisions with
    | other applications on the server. You may change this as needed.
    |
    */

    "prefix" => env("CACHE_PREFIX", "laravel"),

];

