<?php 
namespace TshimologoMoeng\Payfast\Laravel\Facade;

use Illuminate\Support\Facades\Facade;
use TshimologoMoeng\Payfast\SimpleIntegration\PayfastSimpleIntegration;

class SimpleIntegration extends Facade {
    protected static function getFacadeAccessor()
    {
        return PayfastSimpleIntegration::class;
    }
}