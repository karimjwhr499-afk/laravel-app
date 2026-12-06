@extends('dashboard.layout.main')

@section("body")
 <div class="content">
      <form action={{route("category.store")}} method="POST" class="js-validate" novalidate>
        @csrf

        <div class="row g-3">
          <div class="col-xl-8">
            <div class="card-soft p-4 mb-3">
              <h2 class="h5 fw-bold mb-3">category details</h2>
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="form-label required">Product name</label>
                  <input name="name" class="form-control" required minlength="3" placeholder="AeroPulse Headphones">
                  @error("name")
                  <p style="color: red">{{$message}}</p>

                  @enderror
                  <div class="invalid-feedback">Name must be at least 3 characters.</div>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">SKU</label>
                  <input name="sku" class="form-control" required pattern="^[A-Z0-9-]{4,}$" placeholder="HK-HP-204">
                   @error("sku")
                  <p style="color: red">{{$message}}</p>

                  @enderror
                  <div class="invalid-feedback">Use 4+ letters, numbers, or dashes.</div>
                </div>
              </div>
            </div>

          </div>
          <div class="col-xl-4">
            <div class="card-soft p-4">

              <input class="form-control" type="file" id="productImage" accept="image/*">
              <p class="form-hint mt-2 mb-0">Use a square photo, at least 1000px. This demo never uploads the file.</p>
              <button class="btn btn-primary w-100 mt-4" type="submit">Publish category</button>
              <a class="btn btn-ghost w-100 mt-2" href="products.html">Cancel</a>
            </div>
          </div>
        </div>
      </form>
    </div>
     <div class="content">

      <div class="card-soft js-table-card">
        <div class="table-wrap">
          <table class="table table-pro js-table mb-0" id="productsTable" data-page-size="6">
            <thead>
              <tr>
                <th>category</th>
                <th>SKU</th>
                <th>N.OF.Products</th>
                <th>method</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category )

              <tr class="js-row" data-status="in-stock">
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img class="product-thumb" src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=200&q=80" alt="AeroPulse Headphones">
                    <div><div class="fw-bold">{{$category["name"]}}</div><div class="small text-secondary">Noise-cancelling over-ear</div></div>
                  </div>
                </td>
                <td>{{$category["sku"]}}</td>
                <td>{{$category->product_count}}</td>
                <td class="text-nowrap d-flex">
                  <button class="btn btn-ghost icon-btn" data-view='{"title":"AeroPulse Headphones","html":"<p>Wireless ANC headphones with 32-hour battery and USB-C fast charge.</p><p><strong>$189.00</strong> · 86 units on hand.</p>"}'><i class="bi bi-eye"></i></button>
                  <button class="btn btn-ghost icon-btn" data-edit='{"name":"AeroPulse Headphones","sku":"HK-HP-204","price":"189","stock":"86"}'><i class="bi bi-pencil"></i></button>
                  <form action={{route("category.destroy" , $category["id"])}} method="post">
                    @csrf
                    @method("delete")
                      <button class="btn btn-ghost icon-btn" data-delete-row><i class="bi bi-trash"></i></button>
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
