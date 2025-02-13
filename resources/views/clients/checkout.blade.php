@extends('clients.master')
@section('content')
  <!-- Begin banner -->
  @include('clients.layouts.banner')
  <!-- end banner -->
  <div class="col-md-12">
    <div class="container">
        <br>
        <input style="display: none;" type="text" value="{{ $txtCartIds }}" id="_txtCartIds">
        <table class="table table-bordered table-hover">
            <thead>
                <th>
                    <td>Product name</td>
                    <td>Quantity</td>
                    <td>Product price</td>
                </th>
            </thead>
            <tbody>
                @if (count($products))
                    @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->cart_id }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->qty }}</td>
                        <td>{{ $product->final_price }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        <h3>Total: {{ number_format($totalFinalPrice, 0) }} $</h3>
        <input style="display: none;" type="text" id="totalFinalPrice" value="{{ $totalFinalPrice }}">

        <div id="paypal-button-container"></div>
        <!-- Render button here -->
        <!-- Change client id here -->
        <script src="https://www.paypal.com/sdk/js?client-id=AQnpxiugR4YgSf2Igzh476451XBFmcBD6Wv8vr4quoX2znX6zQwwWex8vul4nvMa8JsiAd-ZtH9e6YCk"></script>
        <script>
            paypal.Buttons({
                createOrder: function(data, actions) {
                    // This function sets up the details of the transacti on, including the amount and line item details.
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                /**
                                 * Using ajax call API and get to value amount here
                                 */
                                value: '0.01'
                                // value: '{{ $totalFinalPrice }}'
                            }
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    // This function captures the funds from the transaction.
                    return actions.order.capture().then(function(details) {
                        /**
                         * Success transaction and redirect here
                         * Using ajax call API update card and status collect
                         */
                        let _txtCartIds = $('#_txtCartIds').val();
                        let txtTotalFinalPrice = $('#totalFinalPrice').val(); 
                        $.ajax ({
                            type: "GET",
                            url: "purchase-success",
                            data: {
                                cart_id: _txtCartIds,
                                total_final_price: txtTotalFinalPrice
                            },
                            success: function (response) { 
                                window.location = 'carts';
                            }
                        });
                    });
                },
                onError: function (err) {
                    /**
                     * For example, redirect to a specific error page
                     * Handle error transaction
                     */
                    alert(err);
                }
            }).render('#paypal-button-container');
            //This function displays Smart Payment Buttons on your web page.
        </script>
    </div>
  </div>
  <!-- End products -->
@endsection