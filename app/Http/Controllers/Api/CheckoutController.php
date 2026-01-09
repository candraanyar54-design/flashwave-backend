<?php

namespace App\Http\Controllers\Api;

use Midtrans\Snap;
use App\Models\Cart;
use App\Models\Invoice;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CheckoutController extends Controller
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;

        // Midtrans Config
        \Midtrans\Config::$serverKey    = config('services.midtrans.serverKey');
        \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
        \Midtrans\Config::$isSanitized  = config('services.midtrans.isSanitized');
        \Midtrans\Config::$is3ds        = config('services.midtrans.is3ds');
    }

    /**
     * Store Checkout
     */
    public function store()
    {
        $snapToken = null;

        DB::transaction(function () use (&$snapToken) {

            // Generate Invoice Number
            $no_invoice = 'INV-' . Str::upper(Str::random(10));

            // Create Invoice
            $invoice = Invoice::create([
                'invoice'       => $no_invoice,
                'customer_id'   => auth()->guard('api')->user()->id,
                'courier'       => 'JNE',
                'service'       => 'REG',
                'cost_courier'  => (int) $this->request->cost,
                'weight'        => (int) $this->request->weight,
                'name'          => $this->request->name,
                'phone'         => $this->request->phone,
                'address'       => $this->request->address,
                'grand_total'   => (int) $this->request->grand_total,
                'status'        => 'pending',
            ]);

            // Insert Orders from Cart
            $carts = Cart::where('customer_id', auth()->guard('api')->user()->id)->get();

            foreach ($carts as $cart) {
                $invoice->orders()->create([
                    'invoice_id'    => $invoice->id,
                    'invoice'       => $no_invoice,
                    'product_id'    => $cart->product_id,
                    'product_name'  => $cart->product->title,
                    'image'         => $cart->product->image,
                    'qty'           => $cart->quantity,
                    'price'         => $cart->price,
                ]);
            }

            // Midtrans Payload
            $payload = [
                'transaction_details' => [
                    'order_id'     => $invoice->invoice,
                    'gross_amount' => (int) $invoice->grand_total,
                ],
                'customer_details' => [
                    'first_name' => $invoice->name,
                    'email'      => auth()->guard('api')->user()->email,
                    'phone'      => $invoice->phone,
                    'address'    => $invoice->address,
                ],
            ];

            // Get Snap Token
            $snapToken = Snap::getSnapToken($payload);

            $invoice->update([
                'snap_token' => $snapToken,
            ]);
        });

        return response()->json([
            'success'    => true,
            'message'    => 'Checkout success',
            'snap_token' => $snapToken,
        ]);
    }

    /**
     * Midtrans Notification Handler
     */
    /**
 * Midtrans Notification Handler (Quick Test)
 */
public function notificationHandler(Request $request)
{
    // Ambil data dari Midtrans
    $notification = json_decode($request->getContent());

    if (!$notification || !isset($notification->order_id)) {
        return response()->json(['message' => 'Invalid notification'], 400);
    }

    // Cari invoice sesuai order_id
    $invoice = Invoice::where('invoice', $notification->order_id)->first();

    if (!$invoice) {
        return response()->json(['message' => 'Invoice not found'], 404);
    }

    // Update status sesuai transaction_status
    switch ($notification->transaction_status) {
        case 'capture':
        case 'settlement':
            $invoice->update(['status' => 'success']);
            break;

        case 'pending':
            $invoice->update(['status' => 'pending']);
            break;

        case 'deny':
        case 'cancel':
            $invoice->update(['status' => 'failed']);
            break;

        case 'expire':
            $invoice->update(['status' => 'expired']);
            break;
    }

    return response()->json([
        'message' => 'Notification processed',
        'invoice_status' => $invoice->status
    ]);
}
}
