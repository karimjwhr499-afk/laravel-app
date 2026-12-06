@extends('dashboard.layout.main') ;

@section("body")
 <div class="content">
      <form action={{route("product.update" , $product->id)}} method="POST" enctype="multipart/form-data" class="js-validate" novalidate>
        @csrf
        @method("put")
        <div class="row g-3">
          <div class="col-xl-8">
            <div class="card-soft p-4 mb-3">
              <h2 class="h5 fw-bold mb-3">Product details</h2>
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="form-label required">Product name</label>
                  <input value="{{$product->name}}" name="name" class="form-control" required minlength="3" placeholder="AeroPulse Headphones">
                  @error("name")
                    <p style="color: red">{{$message}}</p>
                  @enderror
                  <div class="invalid-feedback">Name must be at least 3 characters.</div>
                </div>
                <div class="col-md-4">
                  <label class="form-label required">SKU</label>
                  <input value="{{$product->sku}}" name="sku" class="form-control" required pattern="^[A-Z0-9-]{4,}$" placeholder="HK-HP-204">
                   @error("sku")
                    <p style="color: red">{{$message}}</p>
                  @enderror
                  <div class="invalid-feedback">Use 4+ letters, numbers, or dashes.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label required">Category</label>
                  <select  name="category_id" class="form-select" required>
                   @foreach ($category as $ele )
                        <option @selected($product["category_id"] == $ele["id"]) value={{$ele["id"]}}>{{$ele["name"]}}</option>
                   @endforeach
                  </select>
                   @error("category_id")
                    <p style="color: red">{{$message}}</p>
                  @enderror
                  <div class="invalid-feedback">Choose a category.</div>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Price (USD)</label>
                  <input value="{{$product->price}}" name="price" type="number" class="form-control" min="1" step="0.01" required placeholder="189.00">
                   @error("price")
                    <p style="color: red">{{$message}}</p>
                  @enderror
                  <div class="invalid-feedback">Enter a price greater than 0.</div>
                </div>
                <div class="col-md-3">
                  <label class="form-label required">Stock</label>
                  <input value="{{$product->stock}}" name="stock" type="number" class="form-control" min="0" required placeholder="50">
                   @error("stock")
                    <p style="color: red">{{$message}}</p>
                  @enderror
                  <div class="invalid-feedback">Stock cannot be negative.</div>
                </div>

              </div>
            </div>
            <div class="card-soft p-4">
              <h2 class="h5 fw-bold mb-3">Inventory flags</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select">
                    <option @selected( $product["status"] == "active") value="active">Active</option>
                    <option @selected( $product["status"] == "inactive") value="inactive">Inactive</option>
                  </select>
                   @error("status")
                    <p style="color: red">{{$message}}</p>
                  @enderror
                </div>

              </div>

            </div>
          </div>
          <div class="col-xl-4">
            <div class="card-soft p-4">
              <h2 class="h5 fw-bold mb-3">Imagery</h2>
              <div class="preview-box mb-3" id="imagePreview">
                <div class="text-center text-secondary"><i class="bi bi-image" style="font-size:32px"></i><div>Preview appears here</div></div>
              </div>
              <input name="img[]" multiple class="form-control" type="file" id="productImage" accept="image/*">
               @error("img")
                    <p style="color: red">{{$message}}</p>
                  @enderror
               @error("img.*")
                    <p style="color: red">{{$message}}</p>
                  @enderror
              <p class="form-hint mt-2 mb-0">Use a square photo, at least 1000px. This demo never uploads the file.</p>
              <button class="btn btn-primary w-100 mt-4" type="submit">update product</button>
              <a class="btn btn-ghost w-100 mt-2" href="products.html">Cancel</a>
            </div>
          </div>
        </div>
      </form>
    </div>
@endsection
