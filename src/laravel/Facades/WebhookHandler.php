<?php 
namespace TshimologoMoeng\Payfast\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use TshimologoMoeng\Payfast\WebhookHandler\PayfastWebhookHandler;

class WebhookHandler extends Facade {
    protected static function getFacadeAccessor()
    {
        return PayfastWebhookHandler::class;
    }
}