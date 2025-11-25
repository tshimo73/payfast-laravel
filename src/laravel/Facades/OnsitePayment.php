<?php 
namespace TshimologoMoeng\Payfast\Laravel\Facade;

use Illuminate\Support\Facades\Facade;
use TshimologoMoeng\Payfast\OnsitePayment\PayfastOnsitePayment;

class OnsitePayment extends Facade {
    protected static function getFacadeAccessor()
    {
        return PayfastOnsitePayment::class;
    }
}