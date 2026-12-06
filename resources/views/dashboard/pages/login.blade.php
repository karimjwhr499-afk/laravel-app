<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign in · Hook Commerce</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{asset("dashboard")}}/css/style.css" rel="stylesheet">
</head>
<body>
  <div class="login-page">
    <section class="login-art">
      <div>
        <div class="d-flex align-items-center gap-2 mb-5">
          <div class="brand-mark">H</div>
          <strong>Hook Commerce</strong>
        </div>
        <p class="mb-2 opacity-75">Operations console</p>
        <h1>Run your store with the clarity of a flagship brand.</h1>
        <p class="mt-3 mb-0" style="max-width:460px;opacity:.86">Track orders, inventory, customers, and support in one white-and-blue workspace built for daily commerce operations.</p>
      </div>
      <div class="metric-row">
        <div class="metric-tile"><div class="small opacity-75">Today’s GMV</div><strong>$48,920</strong></div>
        <div class="metric-tile"><div class="small opacity-75">Open tickets</div><strong>12</strong></div>
        <div class="metric-tile"><div class="small opacity-75">Fill rate</div><strong>97.4%</strong></div>
      </div>
    </section>
    <section class="login-form-wrap">
      <div class="login-card">
        <h2 class="fw-bold mb-1">Welcome back</h2>
        <p class="text-secondary mb-4">Sign in to continue to the Hook admin dashboard.</p>
        {{-- action - method - name --}}
        <form  action="{{route("admin.login.check")}}" method="POST">
            @csrf
          <div class="mb-3">
            <label class="form-label required" for="loginEmail">Work email</label>
            <input name="email" type="email" class="form-control" id="loginEmail" placeholder="ava@hookcommerce.com" required>
            <div class="invalid-feedback">Enter a valid email address.</div>
          </div>
          <div class="mb-3">
            <label class="form-label required" for="loginPassword">Password</label>
            <input name="password" type="password" class="form-control" id="loginPassword" placeholder="At least 6 characters" required minlength="6">
            <div class="invalid-feedback">Password must be at least 6 characters.</div>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember">
              <label class="form-check-label" for="remember">Keep me signed in</label>
            </div>
            <a href="#">Forgot password?</a>
          </div>
          <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
        </form>
        <p class="form-hint mt-4 mb-0">Demo: any valid email and a password of 6+ characters will open the dashboard.</p>
      </div>
    </section>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset("dashboard")}}/js/app.js"></script>
</body>
</html>
