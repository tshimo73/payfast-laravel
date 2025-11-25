<?php

namespace TshimologoMoeng\Payfast\Laravel;

use Illuminate\Support\ServiceProvider;
use TshimologoMoeng\Payfast\SimpleIntegration\PayfastSimpleIntegration;
use TshimologoMoeng\Payfast\OnsitePayment\PayfastOnsitePayment;
use TshimologoMoeng\Payfast\WebhookHandler\PayfastWebhookHandler;
use TshimologoMoeng\Payfast\WebhookHandler\PayfastSubscriptionWebhookHandler;

class PayfastServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/Config/payfast.php',
            'payfast'
        );

        $this->app->bind(PayfastSimpleIntegration::class, function () {
            return new PayfastSimpleIntegration(
                $this->app['config']->get('payfast.merchant_id'),
                $this->app['config']->get('payfast.merchant_key'),
                $this->app['config']->get('payfast.testing_mode'),
                $this->app['config']->get('payfast.passphrase'),
            );
        });

        $this->app->bind(PayfastOnsitePayment::class, function () {
            return new PayfastOnsitePayment(
                $this->app['config']->get('payfast.merchant_id'),
                $this->app['config']->get('payfast.merchant_key'),
                $this->app['config']->get('payfast.testing_mode'),
                $this->app['config']->get('payfast.passphrase'),
            );
        });

        $this->app->bind(PayfastWebhookHandler::class, function () {
            return new PayfastWebhookHandler(
                $this->app['config']->get('payfast.merchant_id'),
                $this->app['config']->get('payfast.merchant_key'),
                $this->app['config']->get('payfast.testing_mode'),
                $this->app['config']->get('payfast.passphrase'),
            );
        });

        $this->app->bind(PayfastSubscriptionWebhookHandler::class, function () {
            return new PayfastSubscriptionWebhookHandler(
                $this->app['config']->get('payfast.merchant_id'),
                $this->app['config']->get('payfast.merchant_key'),
                $this->app['config']->get('payfast.testing_mode'),
                $this->app['config']->get('payfast.passphrase'),
            );
        });

        
    }

    public function boot(){
        $this->publishes([
            __DIR__ . '/Config/payfast.php' => $this->app->configPath('payfast.php')
        ], 'payfast-config');
    }
}
