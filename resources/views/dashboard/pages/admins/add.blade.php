@extends("dashboard.layout.main")

@section("body")
     <div class="content">
      <div class="row g-3">
        <div class="col-xl-8">
          <div class="card-soft p-4">
            {{-- name - method - action - enctype --}}
            <form action={{route("admin.store")}} method="POST" enctype="multipart/form-data" class="js-validate" novalidate>
              @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label ">First name</label>
                        <input value="{{old("name")}}"  name="name" type="text" class="form-control"  minlength="2" placeholder="Amelia">
                        @error("name")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Enter a first name.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label ">Email</label>
                  <input value="{{old("email")}}" name="email" type="email" class="form-control" required placeholder="name@company.com">
                      @error("email")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Use a valid email address.</div>
                </div>
                 <div class="col-md-6">
                  <label class="form-label ">Password</label>
                  <input value="{{old("password")}}" name="password" type="password" class="form-control" id="userPassword"  placeholder="6+ characters">
                      @error("password")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Password must be at least 8 characters.</div>
                </div>

                 <div class="col-md-6">
                  <label class="form-label ">Confirm password</label>
                  <input value="{{old("confirm")}}" name="confirm" type="password" class="form-control" id="userPassword2" placeholder="Repeat password">
                      @error("password")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Passwords must match.</div>
                </div>


                <div class="col-md-6">
                  <label class="form-label ">Role</label>
                  <select name="role" class="form-select" >
                    <option value="">Select role</option>
                    <option>admin</option>
                    <option>super admin</option>
                    <option>owner</option>
                  </select>
                    @error("role")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Choose a role.</div>
                </div>

                  <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input value="{{old("phone")}}" name="phone" type="tel" class="form-control" placeholder="+1 415 555 0199">
                      @error("phone")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Enter a valid phone number or leave blank.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">age</label>
                  <input value="{{old("age")}}" name="age" type="tel" class="form-control">
                      @error("age")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">Enter a valid age number or leave blank.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label ">City</label>
                  <input value="{{old("city")}}" name="city" class="form-control"  placeholder="New York">
                      @error("city")
                        <p style="color: red">{{$message}}</p>
                        @enderror
                  <div class="invalid-feedback">City is .</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label ">img</label>
                  <input value="{{old("img")}}" name="img" type="file" class="form-control">
                      @error("img")
                        <p style="color: red">{{$message}}</p>
                        @enderror

                </div>

              </div>
              <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary" type="submit">Create user</button>
                <a class="btn btn-ghost" href="users.html">Cancel</a>
              </div>
            </form>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="card-soft panel">
            <div class="panel-title">Access rules</div>
            <p class="text-secondary mb-3">Admins can refund and export. Staff can fulfill. Customers see only their own orders.</p>
            <div class="timeline-item"><span class="dot"></span><div>Send a welcome email after activation.</div></div>
            <div class="timeline-item"><span class="dot"></span><div>Require 2FA for any Admin role.</div></div>
            <div class="timeline-item"><span class="dot"></span><div>Pending users cannot sign in until they accept the invite.</div></div>
          </div>
        </div>
      </div>
    </div>
@endsection
