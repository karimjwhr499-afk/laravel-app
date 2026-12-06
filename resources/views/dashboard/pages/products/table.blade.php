@extends('dashboard.layout.main') ;

@section("body")
     <div class="content">

      <div class="card-soft js-table-card">

        <div class="table-wrap">
          <table class="table table-pro js-table mb-0" id="productsTable" data-page-size="6">
            <thead>
              <tr><th>Product</th><th>SKU</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ( $products as $product )

              <tr class="js-row" data-status="in-stock">
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img class="product-thumb" src={{asset("storage/" .$product["img"][0]["ImgName"])}} alt="AeroPulse Headphones">
                    <div><div class="fw-bold">{{$product["name"]}}</div><div class="small text-secondary">Noise-cancelling over-ear</div></div>
                  </div>
                </td>
                <td>{{$product["sku"]}}</td><td>{{$product["category"]["name"]}}</td><td>{{$product["price"]}}</td><td>{{$product["stock"]}}</td>
                <td><span class="badge-soft badge-in-stock">{{$product["status"]}}</span></td>
                <td class="text-nowrap d-flex">
                  <button class="btn btn-ghost icon-btn" data-view='{"title":"AeroPulse Headphones","html":"<p>Wireless ANC headphones with 32-hour battery and USB-C fast charge.</p><p><strong>$189.00</strong> · 86 units on hand.</p>"}'><i class="bi bi-eye"></i></button>
                  <a href={{route("product.edit" , $product->id)}} class="btn btn-ghost icon-btn" data-edit='{"name":"AeroPulse Headphones","sku":"HK-HP-204","price":"189","stock":"86"}'><i class="bi bi-pencil"></i></a>
                  <form action={{route("product.destroy" , $product->id ) }} method="post">
                    @csrf
                    @method("delete")
                      <button class="btn btn-ghost icon-btn" data-delete-row><i class="bi bi-trash"></i></button>
                  </form>
                </td>
                <td>
                    <form action={{route("cart.store")}} method="POST">
                        @csrf
                        <input type="hidden" name="id" value={{$product->id}} >
                        <button class="btn btn-primary">Add to cart</button>
                    </form>
                </td>
              </tr>
                @endforeach

            </tbody>
          </table>
        </div>
        <div class="js-empty empty-state d-none">
          <i class="bi bi-bag"></i>
          <h3 class="h5">No products found</h3>
          <p>Adjust your search or stock filter, or add a new SKU.</p>
          <a class="btn btn-primary" href="add-product.html">Add product</a>
        </div>
        <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <span class="js-page-info small text-secondary"></span>
          <ul class="pagination js-pagination mb-0"></ul>
        </div>
      </div>
    </div>
@endsection
