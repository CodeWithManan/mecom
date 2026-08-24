<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Invoice</title>

<style type="text/css">
    * {
        font-family: Verdana, Arial, sans-serif;
    }
    table{
        font-size: x-small;
    }
    tfoot tr td{
        font-weight: bold;
        font-size: x-small;
    }
    .gray {
        background-color: lightgray
    }
    .font{
      font-size: 15px;
    }
    .authority {
        /*text-align: center;*/
        float: right
    }
    .authority h5 {
        margin-top: -10px;
        color: green;
        /*text-align: center;*/
        margin-left: 35px;
    }
    .thanks p {
        color: green;;
        font-size: 16px;
        font-weight: normal;
        font-family: serif;
        margin-top: 20px;
    }
</style>

</head>
<body>

  <table width="100%" style="background: #F7F7F7; padding:0 20px 0 20px;">
    <tr>
        <td valign="top">
          <!-- {{-- <img src="" alt="" width="150"/> --}} -->
          <h2 style="color: green; font-size: 26px;"><strong>Hafiz Super Stores</strong></h2>
        </td>
        <td align="right">
            <pre class="font" >
               Hafiz Super Store Head Office
               Email:391manan@gmail.com<br>Mob: +9230670784<br>Sabirabad road Khushab,Punjab <br>
              
            </pre>
        </td>
    </tr>

  </table>


  <table width="100%" style="background:white; padding:2px;"></table>

  <table width="100%" style="background: #F7F7F7; padding:0 5 0 5px;" class="font">
    <tr>
        <td>
          <p class="font" style="margin-left: 20px;">
           <strong>Name:</strong> {{ $orders->name }} <br>
           <strong>Email:</strong>{{ $orders->email }} <br>
           <strong>Phone:</strong> {{ $orders->phone }}<br> 
           @php
              $div = $orders->division->divison_name; 
              $dis = $orders->district->district_name;
              $state = $orders->state->state_name;
           @endphp      
           <strong>Address:</strong> {{ $orders->address }} / {{ $div }} / {{ $dis }} / {{ $state }}<br>
           <strong>Post Code:</strong> {{ $orders->post_code }}
         </p>
        </td>
        <td>
          <p class="font">
            <h3><span style="color: green;">Invoice:</span>{{ $orders->invoice_no }}</h3>
            Order Date: {{ $orders->order_date }} <br>
             Delivery Date: Delivery Date <br>
            Payment Type : {{ $orders->payment_method }} </span>
         </p>
        </td>
    </tr>
  </table>
  <br/>
<h3>Products</h3>


  <table width="100%">
    <thead style="background-color: green; color:#FFFFFF;">
      <tr class="font">
        <th>Product Name</th>
        <th>Size</th>
        <th>Color</th>
        <th>Code</th>
        <th>Quantity</th>
        <th>Vendor</th>

        <th>Total </th>
      </tr>
    </thead>
    <tbody>

        @foreach($orderItem as $item)
      <tr class="font">
       <!--  <td align="center">
            <img src="{{ public_path('upload/products/thumbnails/'.$item->products->product_thumbnail) }}" height="60px;" width="60px;" alt="">
        </td> -->
       <a href="{{ url('/user/order_details/'.$item->id) }}">
        {{ $item->products->product_name }}
    </a>
          @if($item->size == NULL)
              <td align="center">
                  <label>...</label>
              </td>
          @else
              <td align="center">
                  <label>{{ $item->size }}</label>
              </td>
          @endif
        @if($item->color == NULL)
            <td  align="center">
                <label>...</label>
            </td>
        @else
            <td  align="center">
                <label>{{ $item->color }}</label>
            </td>
        @endif
        <td align="center">{{ $item->products->product_code }}</td>
        <td align="center">{{ $item->qty }}</td>
      
         @if($item->vendor_id == NULL)
                                       <td align="center">
                                        <label>Owner</label>
                                    </td>
                                    @else
                                      <td align="center">
                                        <label>{{ $item->products->vendors->name }}</label>
                                    </td>
                                    @endif
                                  
        <td align="center">${{ $item->qty * $item->price }}</td>
      </tr>
      @endforeach
      
    </tbody>
  </table>
  <br>
  <table width="100%" style=" padding:0 10px 0 10px;">
    <tr>
        <td align="right" >
            <h2><span style="color: green;">Subtotal:</span> ${{ $orders->amount }}</h2>
            <h2><span style="color: green;">Total:</span> ${{ $orders->amount }}</h2>
            {{-- <h2><span style="color: green;">Full Payment PAID</h2> --}}
        </td>
    </tr>
  </table>
  
  <div class="thanks mt-3">
    <p>Thanks For Buying Products..!!</p>
  </div>
  <div class="authority float-right mt-5">
      <p>-----------------------------------</p>
      <h5>Authority Signature:</h5>
    </div>
</body>
</html>