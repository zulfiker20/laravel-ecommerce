<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Product;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    public function PendingOrder()
    {
        $orders = Order::where('status', 'pending')->orderBy('id', 'DESC')->get();
        return view('admin.order.pending_orders', compact('orders'));
    } // End Method 


    public function ConfirmOrder()
    {
        $orders = Order::where('status', 'confirm')->orderBy('id', 'DESC')->get();
        return view('admin.order.confirm_orders', compact('orders'));
    } // End Method 
    public function ProcessingOrder()
    {
        $orders = Order::where('status', 'processing')->orderBy('id', 'DESC')->get();
        return view('admin.order.processing_orders', compact('orders'));
    } // End Method 
    public function PickedOrder()
    {
        $orders = Order::where('status', 'picked')->orderBy('id', 'DESC')->get();
        return view('admin.order.picked_orders', compact('orders'));
    } // End Method 


    public function OrderDetails($order_id)
    {

        $order = Order::with('division', 'district', 'state', 'user')->where('id', $order_id)->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'DESC')->get();

        return view('admin.order.order_details', compact('order', 'orderItem'));
    } // End Method 

    public function PendingToConfirm($order_id)
    {
        Order::findOrFail($order_id)->update([
            'status' => 'confirm'
        ]);
        return redirect()->route('admin.confirm.order');
    } // End Method 

    public function ConfirmToProcess($order_id)
    {
        Order::findOrFail($order_id)->update(['status' => 'processing']);

        return redirect()->route('admin.processing.order');
    } // End Method 


    public function ProcessToDelivered($order_id)
    {

    $product = OrderItem::where('order_id',$order_id)->get();
    foreach($product as $item){
        Product::where('id',$item->product_id)
                ->update(['product_qty' => DB::raw('product_qty-'.$item->qty) ]);
    } 
        Order::findOrFail($order_id)->update(['status' => 'picked']);
        return redirect()->route('admin.picked.order');
    } // End Method 



    public function AdminInvoiceDownload($order_id)
    {

        $order = Order::with('division', 'district', 'state', 'user')->where('id', $order_id)->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'DESC')->get();

        $pdf = Pdf::loadView('admin.order.order_invoice', compact('order', 'orderItem'))->setPaper('a4');
        return $pdf->download('invoice.pdf');
    } // End Method 




}
