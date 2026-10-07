<?php

namespace App\Http\Controllers;

use App\Services\PaytrService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * PayTR ödeme bildirimi. PayTR "OK" yanıtı alana kadar bildirimi tekrarlar.
 */
class PaytrCallbackController extends Controller
{
    public function __invoke(Request $request, PaytrService $paytr): Response
    {
        try {
            $paytr->handleCallback($request->all());
        } catch (RuntimeException $e) {
            Log::warning('PayTR bildirimi reddedildi: '.$e->getMessage(), ['oid' => $request->input('merchant_oid')]);

            return response('PAYTR notification failed: bad hash', 400);
        }

        return response('OK');
    }
}
