@extends('dashboard.layout.main') ;

@section('body')
    <div class="table-wrap">
        <table class="table table-pro js-table mb-0" id="productsTable" data-page-size="6">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>quantity</th>
                    <th>total</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($products as $product)
                    <tr class="js-row" data-status="in-stock">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img class="product-thumb"
                                    src={{ asset('storage/' . $product->product['img'][0]['ImgName']) }}
                                    alt="AeroPulse Headphones">
                                <div>
                                    <div class="fw-bold">{{ $product->product->name }}</div>
                                    <div class="small text-secondary">Noise-cancelling over-ear</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->product->sku }}</td>
                        <td>{{ $product->product->category->name }}</td>
                        <td>{{ $product->product->price }}</td>
                        <td>
                            {{$product->quantity}}
                        </td>
                        <td>{{ $product->product->price * $product['quantity'] }}</td>
                        <td class="text-nowrap d-flex">
                            <button class="btn btn-ghost icon-btn"
                                data-view='{"title":"AeroPulse Headphones","html":"<p>Wireless ANC headphones with 32-hour battery and USB-C fast charge.</p><p><strong>$189.00</strong> · 86 units on hand.</p>"}'><i
                                    class="bi bi-eye"></i></button>
                            <a href="" class="btn btn-ghost icon-btn"
                                data-edit='{"name":"AeroPulse Headphones","sku":"HK-HP-204","price":"189","stock":"86"}'><i
                                    class="bi bi-pencil"></i></a>
                            <form action={{route("cart.destroy" , $product->id )}} method="post">
                                @csrf
                                @method('delete')
                                <button class="btn btn-ghost icon-btn" data-delete-row><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
@endsection
