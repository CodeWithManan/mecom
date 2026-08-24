<style type="text/css">
    body {
       /* background-color: #eee; */
    }
    .card {
        background-color: #fff;
        padding: 15px;
        border: none; 
    }
    .input-box {
        position: relative;
    }
    .input-box i {
        position: absolute;
        right: 13px;
        top: 15px;
        color: #ced4da;
    }
    .form-control {
        height: 50px;
        background-color: #eeeeee69; 
    }
    .form-control:focus {
        background-color: #eeeeee69; 
        box-shadow: none;
        border-color: #eee;
    }
    .list {
        padding-top: 20px;
        padding-bottom: 10px;
        display: flex;
        align-items: center;
    }
    .border-bottom {
        border-bottom: 2px solid #eee;
    }
    .list img {
        width: 40px;
        height: 40px;
    }
    .list-details {
        margin-left: 10px;
        font-size: 16px;
        font-weight: bold;
    }
    .list-details span {
        display: block;
    }
    .list-details small {
        color: #dedddd;
    }
</style>

@if($search_products->isEmpty())
    <h4 class="text-center text-danger">Product Not Found</h4>
@else
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    @foreach($search_products as $item)
                        <a href="{{ url('/product/detail/'.$item->id.'/'.$item->product_slug) }}">
                            <div class="list border-bottom">
                                <img src="{{ asset('upload/products/thumbnails/'.$item->product_thumbnail) }}" alt="{{ $item->product_name }}">
                                <div class="list-details">
                                    <span>{{ $item->product_name }}</span>
                                    <small>${{ $item->selling_price }}</small>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
