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
                'de' => 'DSBO: Lieferadresse prüfen – Abholstelle 5.3, Adressfehler 5.6',
                'en' => 'DSBO: Check delivery address – pickup point 5.3, address error 5.6',
            ],
            CheckDeliveryHouseNumber::class . '@execute'
        );
    }
}
