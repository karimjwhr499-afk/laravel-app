@extends("dashboard.layout.main")

@section("body")
  <div class="content">
      <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
          <div class="card-soft stat-card">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-label">Gross merchandise</div>
                <div class="stat-value">$248,410</div>
                <div class="stat-meta delta-up"><i class="bi bi-arrow-up-right"></i> 12.4% vs last week</div>
              </div>
              <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card-soft stat-card">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-label">Orders</div>
                <div class="stat-value">1,284</div>
                <div class="stat-meta delta-up"><i class="bi bi-arrow-up-right"></i> 6.1% conversion lift</div>
              </div>
              <div class="stat-icon" style="background:#0f9d58"><i class="bi bi-bag-check"></i></div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card-soft stat-card">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-label">Active customers</div>
                <div class="stat-value">8,942</div>
                <div class="stat-meta delta-up"><i class="bi bi-arrow-up-right"></i> 318 new this week</div>
              </div>
              <div class="stat-icon" style="background:#4285f4"><i class="bi bi-people"></i></div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card-soft stat-card">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-label">Refund rate</div>
                <div class="stat-value">1.8%</div>
                <div class="stat-meta delta-down"><i class="bi bi-arrow-down-right"></i> 0.3 pts improvement</div>
              </div>
              <div class="stat-icon" style="background:#db4437"><i class="bi bi-arrow-return-left"></i></div>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-xl-8">
          <div class="card-soft chart-card">
            <div class="panel-title">Revenue performance <span class="badge badge-soft badge-admin">Last 7 days</span></div>
            <canvas id="revenueChart" height="118"></canvas>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="card-soft panel">
            <div class="panel-title">Fulfillment mix</div>
            <canvas id="statusChart" height="180"></canvas>
            <div class="mt-3 small text-secondary">Delivered 64% · Shipped 21% · Processing 11% · Cancelled 4%</div>
          </div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-xl-8">
          <div class="card-soft js-table-card">
            <div class="p-3 pb-0 d-flex justify-content-between align-items-center">
              <h2 class="h5 fw-bold mb-0">Recent orders</h2>
              <a href="orders.html">View all</a>
            </div>
            <div class="table-wrap">
              <table class="table table-pro js-table mb-0" data-page-size="5">
                <thead>
                  <tr>
                    <th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Channel</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="js-row" data-status="paid"><td class="fw-bold">#HC-10428</td><td>Maya Chen</td><td>$186.00</td><td><span class="badge-soft badge-paid">Paid</span></td><td>Web</td></tr>
                  <tr class="js-row" data-status="shipped"><td class="fw-bold">#HC-10427</td><td>Jonah Blake</td><td>$94.50</td><td><span class="badge-soft badge-shipped">Shipped</span></td><td>iOS</td></tr>
                  <tr class="js-row" data-status="processing"><td class="fw-bold">#HC-10426</td><td>Priya Nair</td><td>$242.10</td><td><span class="badge-soft badge-processing">Processing</span></td><td>Web</td></tr>
                  <tr class="js-row" data-status="delivered"><td class="fw-bold">#HC-10425</td><td>Luis Ortega</td><td>$58.00</td><td><span class="badge-soft badge-delivered">Delivered</span></td><td>Store</td></tr>
                  <tr class="js-row" data-status="cancelled"><td class="fw-bold">#HC-10424</td><td>Elena Rossi</td><td>$129.00</td><td><span class="badge-soft badge-cancelled">Cancelled</span></td><td>Web</td></tr>
                  <tr class="js-row" data-status="paid"><td class="fw-bold">#HC-10423</td><td>Noah Patel</td><td>$76.40</td><td><span class="badge-soft badge-paid">Paid</span></td><td>Android</td></tr>
                </tbody>
              </table>
            </div>
            <div class="js-empty empty-state d-none"><i class="bi bi-inbox"></i><h3 class="h6">No recent orders</h3></div>
            <div class="p-3 d-flex justify-content-between align-items-center">
              <span class="js-page-info small text-secondary"></span>
              <ul class="pagination js-pagination mb-0"></ul>
            </div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="card-soft panel mb-3">
            <div class="panel-title">Top products</div>
            <div class="d-flex gap-3 mb-3">
              <img class="product-thumb" src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=200&q=80" alt="AeroPulse headphones">
              <div class="flex-grow-1">
                <div class="fw-bold">AeroPulse Headphones</div>
                <div class="small text-secondary">218 sold</div>
                <div class="progress progress-thin mt-2"><div class="progress-bar" style="width:86%;background:#1a73e8"></div></div>
              </div>
            </div>
            <div class="d-flex gap-3 mb-3">
              <img class="product-thumb" src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=200&q=80" alt="Northwatch">
              <div class="flex-grow-1">
                <div class="fw-bold">Northwatch Classic</div>
                <div class="small text-secondary">164 sold</div>
                <div class="progress progress-thin mt-2"><div class="progress-bar" style="width:71%;background:#1a73e8"></div></div>
              </div>
            </div>
            <div class="d-flex gap-3">
              <img class="product-thumb" src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=200&q=80" alt="Sprint runner">
              <div class="flex-grow-1">
                <div class="fw-bold">Sprint Runner 2</div>
                <div class="small text-secondary">141 sold</div>
                <div class="progress progress-thin mt-2"><div class="progress-bar" style="width:63%;background:#1a73e8"></div></div>
              </div>
            </div>
          </div>
          <div class="card-soft panel">
            <div class="panel-title">Live activity</div>
            <div class="timeline-item"><span class="dot"></span><div><strong>Inventory alert</strong><div class="small text-secondary">Lumen Desk Lamp is below 8 units.</div></div></div>
            <div class="timeline-item"><span class="dot" style="background:#0f9d58"></span><div><strong>Payout sent</strong><div class="small text-secondary">$18,240 settled to Chase · 8821.</div></div></div>
            <div class="timeline-item"><span class="dot" style="background:#f4b400"></span><div><strong>VIP ticket</strong><div class="small text-secondary">Maya Chen asked about express shipping.</div></div></div>
          </div>
        </div>
      </div>
    </div>

@endsection

