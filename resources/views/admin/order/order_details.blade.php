@extends('admin.layouts.app')
@section('title', 'Order Details | Nest')
@section('content')
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                <span></span> My Account
            </div>
        </div>
    </div>
    <div class="page-content pt-50 pb-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 m-auto">
                    <div class="row">
                        <div class="col-md-9">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Shipping Details</h4>
                                        </div>
                                        <hr>
                                        <div class="card-body">
                                            <table class="table" style="background:#F4F6FA;font-weight: 600;">
                                                <tr>
                                                    <th>Shipping Name:</th>
                                                    <th>{{ $order->name }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Shipping Phone:</th>
                                                    <th>{{ $order->phone }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Shipping Email:</th>
                                                    <th>{{ $order->email }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Shipping Address:</th>
                                                    <th>{{ $order->adress }}</th>
                                                </tr>


                                                <tr>
                                                    <th>Division:</th>
                                                    <th>{{ $order->division->division_name }}</th>
                                                </tr>

                                                <tr>
                                                    <th>District:</th>
                                                    <th>{{ $order->district->district_name }}</th>
                                                </tr>

                                                <tr>
                                                    <th>State :</th>
                                                    <th>{{ $order->state->state_name }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Post Code :</th>
                                                    <th>{{ $order->post_code }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Order Date :</th>
                                                    <th>{{ $order->order_date }}</th>
                                                </tr>

                                            </table>

                                        </div>

                                    </div>
                                </div>
                                <!-- // End col-md-6  -->

                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Order Details
                                                <span class="text-danger">Invoice : {{ $order->invoice_no }} </span>
                                            </h4>
                                        </div>
                                        <hr>
                                        <div class="card-body">
                                            <table class="table" style="background:#F4F6FA;font-weight: 600;">
                                                <tr>
                                                    <th> Name :</th>
                                                    <th>{{ $order->user->name }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Phone :</th>
                                                    <th>{{ $order->user->phone }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Payment Type:</th>
                                                    <th>{{ $order->payment_method }}</th>
                                                </tr>


                                                <tr>
                                                    <th>Transx ID:</th>
                                                    <th>{{ $order->transaction_id }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Invoice:</th>
                                                    <th class="text-danger">{{ $order->invoice_no }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Order Amonut:</th>
                                                    <th>${{ $order->amount }}</th>
                                                </tr>

                                                <tr>
                                                    <th>Order Status:</th>
                                                    <th><span
                                                            class="badge rounded-pill bg-warning">{{ $order->status }}</span>
                                                    </th>

                                                    <th>
                                                        @if ($order->status == 'pending')
                                                            <a href="{{ route('pending-confirm', $order->id) }}"
                                                                class="btn btn-block btn-success" id="confirm">Confirm
                                                                Order</a>
                                                        @elseif($order->status == 'confirm')
                                                            <a href="{{ route('confirm-processing', $order->id) }}" class="btn btn-block btn-success">Processing
                                                                Order</a>
                                                        @elseif($order->status == 'processing')
                                                            <a href="{{ route('processing-delivered', $order->id) }}" class="btn btn-block btn-success">Delivered
                                                                Order</a>
                                                        @endif

                                                    </th>
                                                </tr>

                                            </table>

                                        </div>

                                    </div>
                                </div>
                                <!-- // End col-md-6  -->

                            </div><!-- // End Row  -->
                        </div>
                        <!-- // End Col md 9  -->
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover" style="font-weight: 600;">

                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Vendor Name</th>
                                    <th>Product Code</th>
                                    <th>Color</th>
                                    <th>Size</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($orderItem as $item)
                                    <tr>
                                        <td>
                                            <img src="{{ asset($item->product->product_thambnail) }}"
                                                style="width:50px; height:50px; object-fit:cover;" alt="Product Image">
                                        </td>

                                        <td>
                                            {{ $item->product->product_name }}
                                        </td>

                                        <td>
                                            @if ($item->vendor_id == null)
                                                Owner
                                            @else
                                                {{ $item->product->vendor->name ?? 'N/A' }}
                                            @endif
                                        </td>

                                        <td>
                                            {{ $item->product->product_code }}
                                        </td>

                                        <td>
                                            {{ $item->color ?? '....' }}
                                        </td>

                                        <td>
                                            {{ $item->size ?? '....' }}
                                        </td>

                                        <td>
                                            {{ $item->qty }}
                                        </td>

                                        <td>
                                            ${{ $item->price }}
                                            <br>
                                            Total = ${{ $item->price * $item->qty }}
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>
                @if ($order->status !== 'deliverd')
                @else
                    <div class="form-group" style=" font-weight: 600; font-size: initial; color: #000000;
">
                        <label>Order Return Reason</label>
                        <textarea name="return_reason" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn-sm btn-danger">Order Return</button>
                @endif
                <!--  // End Return Order Option  -->
            </div>
        </div>


    </div>
@endsection
