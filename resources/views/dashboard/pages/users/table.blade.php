@extends("dashboard.layout.main") ;

@section("body")
 <div class="content">
     <a href={{route("user.create")}} class="btn btn-primary mb-3">Add New User</a>
     <div class="card-soft js-table-card">
        <div class="p-3 toolbar">
          <div class="search-box">
            <i class="bi bi-search"></i>
            <input class="form-control js-search" data-target="#usersTable" placeholder="Search name, email, or city">
          </div>
          <select class="form-select js-filter" data-target="#usersTable" style="max-width:180px">
            <option value="">All statuses</option>
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div class="table-wrap">
          <table class="table table-pro js-table mb-0" id="usersTable" data-page-size="8">
            <thead>
              <tr>
                <th>User</th>
                <th>Role</th>
                <th>Location</th>
                <th>age</th>
                <th>phone</th>
                <th>Last seen</th>
                <th>actions</th>
              </tr>
            </thead>
            <tbody>
                @foreach ( $users as $user )
                @if ( $user->img == null )
                @php

                    $user->img = "images/users/user-2.jpg"
                @endphp

                @endif

                <tr class="js-row" data-status="active">
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <img class="avatar avatar-sm" src={{asset('storage/' . $user->img )}} alt="Maya Chen">
                      <div><div class="fw-bold">{{$user->name}}</div><div class="small text-secondary">{{$user->email}}</div></div>
                    </div>
                  </td>
                  <td><span class="badge-soft badge-customer">{{$user->role}}</span></td>
                  <td>{{$user->city}}</td><td>{{$user->age}}</td>
                  <td><span class="badge-soft badge-active">{{$user->phone}}</span></td>
                  <td>12 min ago</td>
                  <td class="text-nowrap d-flex">


                        <button class="btn btn-ghost icon-btn" data-view='{"title":"Maya Chen","html":"<p><strong>Email:</strong> maya.chen@example.com</p><p><strong>Role:</strong> Customer</p><p><strong>Lifetime value:</strong> $2,480</p><p>Prefers express shipping and restocks on ceramics.</p>"}'><i class="bi bi-eye"></i></button>
                        <a href={{route("user.edit" , $user->id)}} class="btn btn-ghost icon-btn" data-edit='{"name":"Maya Chen","email":"maya.chen@example.com","role":"Customer","status":"Active"}'><i class="bi bi-pencil"></i></a>
                        <form  action={{route("user.destroy" , $user->id)}} method="post" >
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
          <i class="bi bi-people"></i>
          <h3 class="h5">No users match this search</h3>
          <p>Try a different name, email, or status filter.</p>
        </div>
        <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <span class="js-page-info small text-secondary"></span>
          <ul class="pagination js-pagination mb-0"></ul>
        </div>
      </div>
    </div>
@endsection
