<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use Modules\Admin\Providers\AdminServiceProvider;
use Modules\Categories\Providers\CategoriesServiceProvider;
use Modules\Conversations\Providers\ConversationsServiceProvider;
use Modules\Identity\Providers\IdentityServiceProvider;
use Modules\Listings\Providers\ListingsServiceProvider;
use Modules\Locations\Providers\LocationsServiceProvider;
use Modules\Notifications\Providers\NotificationsServiceProvider;
use Modules\Reports\Providers\ReportsServiceProvider;
use Modules\Reviews\Providers\ReviewsServiceProvider;
use Modules\Sellers\Providers\SellersServiceProvider;
use Modules\Users\Providers\UsersServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    IdentityServiceProvider::class,
    UsersServiceProvider::class,
    SellersServiceProvider::class,
    ListingsServiceProvider::class,
    CategoriesServiceProvider::class,
    LocationsServiceProvider::class,
    ConversationsServiceProvider::class,
    NotificationsServiceProvider::class,
    ReviewsServiceProvider::class,
    ReportsServiceProvider::class,
    AdminServiceProvider::class,
];
