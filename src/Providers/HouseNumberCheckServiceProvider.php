<?php

namespace DsboHouseNumberCheck\Providers;

use DsboHouseNumberCheck\Procedures\CheckDeliveryHouseNumber;
use Plenty\Modules\EventProcedures\Services\Entries\ProcedureEntry;
use Plenty\Modules\EventProcedures\Services\EventProceduresService;
use Plenty\Plugin\ServiceProvider;

class HouseNumberCheckServiceProvider extends ServiceProvider
{
    public function register()
    {
    }

    public function boot(EventProceduresService $eventProceduresService)
    {
        $eventProceduresService->registerProcedure(
            'DsboHouseNumberCheck',
            ProcedureEntry::EVENT_TYPE_ORDER,
            [
                'de' => 'DSBO: Lieferadresse prüfen und bei Fehler Status 5.6 setzen',
                'en' => 'DSBO: Check delivery address and set status 5.6 if invalid',
            ],
            CheckDeliveryHouseNumber::class . '@execute'
        );
    }
}
