<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard · Hook Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="{{ asset('dashboard') }}/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="overlay"></div>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark">H</div>
            <div class="brand-name">Hook Commerce<small>Admin Console</small></div>
        </div>
        <div class="nav-section">Overview</div>
        <nav class="side-nav">
            <a class="side-link active" href=""><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="side-link " href={{ route('admin.index') }}><i class="bi bi-grid-1x2"></i> Admins</a>
            <a class="side-link " href={{ route('category.index') }}><i class="bi bi-grid-1x2"></i> Categories</a>
            <a class="side-link" href={{ route('user.index') }}><i class="bi bi-people"></i> Users</a>
            <a class="side-link" href="{{ route('product.index') }}"><i class="bi bi-bag"></i> Products</a>
            <a class="side-link" href="orders.html"><i class="bi bi-receipt"></i> Orders</a>
            <a class="side-link" href={{ route('cart.index') }}><i class="bi bi-receipt"></i> cart</a>
            <a class="side-link" href="messages.html"><i class="bi bi-chat-dots"></i> Messages <span
                    class="count">5</span></a>
            <div class="nav-section mt-3">Shortcuts</div>
            <a class="side-link" href="{{ route('admin.create') }}"><i class="bi bi-person-plus"></i> Add user</a>
            <a class="side-link" href="add-product.html"><i class="bi bi-plus-square"></i> Add product</a>
            <a class="side-link" href="{{ route('admin.logout') }}"><i class="bi bi-box-arrow-right"></i> Sign out</a>
        </nav>
        <div class="sidebar-user">
            <div class="avatar initials">
                <img class="rounded"
                    src={{ Auth::guard('hook')->user()->img
                        ? asset('storage/' . Auth::guard('hook')->user()->img)
                        : asset('storage/images/admins/user-2.jpg') }}
                    alt="">
            </div>
            <div><strong>{{ Auth::guard('hook')->user()->name }}</strong>
                <div class="small" style="opacity:.8">{{ Auth::guard('hook')->user()->role }}</div>
            </div>
        </div>
    </aside>
