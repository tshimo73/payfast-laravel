<?php 
namespace TshimologoMoeng\Payfast\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use TshimologoMoeng\Payfast\WebhookHandler\PayfastSubscriptionWebhookHandler;

class SubscriptionWebhookHandler extends Facade {
    protected static function getFacadeAccessor()
    {
        return PayfastSubscriptionWebhookHandler::class;
    }
}