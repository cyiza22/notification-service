<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendOrderCompletedEmail;

class OrderNotificationController extends Controller
{
    public function handle(Request $request)
    {
        Log::info($request->order_id);
        Log::info('Payload received:', $request->all());
        $data = $request->validate([
            'order_id'     => 'integer',
            'order_number' => 'required|string',
            'user_email'   => 'required|email',
            'user_name'    => 'required|string',
        ]);

        SendOrderCompletedEmail::dispatch($data);

        return response()->json(['message' => 'Queued'], 202);
    }
    
}
