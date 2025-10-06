<?php
session_start();

// Require admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.html');
    exit;
}

$admin_name = htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator', ENT_QUOTES, 'UTF-8');

/* --- DB connection (optional, non-fatal) --- */
$dbHost = '127.0.0.1';
$dbPort = 8889;
$dbUser = 'root';
$dbPass = 'root';
$dbName = 'schema';

$totals = [
    'reservations' => '—',
    'users' => '—',
    'revenue' => '—'
];
$recent = [];

$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
$dbError = null;
if ($conn->connect_error) {
    $dbError = $conn->connect_error;
} else {
    try {
        // totals
        $r = @$conn->query("SELECT COUNT(*) AS c FROM reservations");
        if ($r) { $row = $r->fetch_assoc(); $totals['reservations'] = (int)$row['c']; $r->free(); }

        $u = @$conn->query("SELECT COUNT(*) AS c FROM customer");
        if ($u) { $row = $u->fetch_assoc(); $totals['users'] = (int)$row['c']; $u->free(); }

        $p = @$conn->query("SELECT IFNULL(SUM(amount),0) AS s FROM payments");
        if ($p) { $row = $p->fetch_assoc(); $totals['revenue'] = number_format((float)$row['s'], 2); $p->free(); }

        // Determine reservation columns safely
        $cols = [];
        $colRes = @$conn->query("SHOW COLUMNS FROM reservations");
        if ($colRes) {
            while ($c = $colRes->fetch_assoc()) $cols[] = $c['Field'];
            $colRes->free();
        }

        $guestExprCandidates = [];
        if (in_array('guest_name', $cols, true)) $guestExprCandidates[] = "NULLIF(r.`guest_name`,'')";
        if (in_array('name', $cols, true)) $guestExprCandidates[] = "NULLIF(r.`name`,'')";
        if (in_array('email', $cols, true)) $guestExprCandidates[] = "NULLIF(r.`email`,'')";
        if (in_array('first_name', $cols, true) && in_array('last_name', $cols, true)) {
            $guestExprCandidates[] = "NULLIF(CONCAT_WS(' ', r.`first_name`, r.`last_name`),'')";
        }
        if (empty($guestExprCandidates)) $guestExprCandidates[] = "'N/A'";

        $guestCoalesce = "COALESCE(" . implode(", ", $guestExprCandidates) . ", 'N/A') AS guest_name";

        // Fetch latest 10 reservations
        $sql = "
            SELECT
              r.id,
              r.booking_reference,
              {$guestCoalesce},
              -- alias DB columns to match the template keys used below
              " . (in_array('check_in', $cols, true) ? "r.check_in  AS checkin," : (in_array('checkin', $cols, true) ? "r.checkin AS checkin," : "NULL AS checkin,")) . "
              " . (in_array('check_out', $cols, true) ? "r.check_out AS checkout," : (in_array('checkout', $cols, true) ? "r.checkout AS checkout," : "NULL AS checkout,")) . "
              " . (in_array('room_type', $cols, true) ? "r.room_type," : "NULL AS room_type,") . "
              " . (in_array('total_price', $cols, true) ? "r.total_price," : "NULL AS total_price,") . "
              r.status
            FROM reservations r
            ORDER BY r.id DESC
            LIMIT 7
        ";
        $res = @$conn->query($sql);
        $reservations = [];
        $ids = [];
        $refs = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $reservations[] = $row;
                if (!empty($row['id'])) $ids[] = (int)$row['id'];
                if (!empty($row['booking_reference'])) $refs[] = $conn->real_escape_string($row['booking_reference']);
            }
            $res->free();
        }

        // Get latest payment per reservation (by reservation_id or booking_reference)
        $paymentsMap = [];
        if (!empty($ids) || !empty($refs)) {
            $whereParts = [];
            if (!empty($ids)) $whereParts[] = 'reservation_id IN (' . implode(',', array_map('intval', $ids)) . ')';
            if (!empty($refs)) {
                $quoted = array_map(function($v){ return "'".$v."'"; }, $refs);
                $whereParts[] = 'booking_reference IN (' . implode(',', $quoted) . ')';
            }
            $whereSql = implode(' OR ', $whereParts);
            $paySql = "SELECT * FROM payments WHERE ($whereSql) ORDER BY COALESCE(created_at, id) DESC";
            $pr = @$conn->query($paySql);
            if ($pr) {
                while ($pRow = $pr->fetch_assoc()) {
                    if (!empty($pRow['reservation_id'])) $key = 'rid_'.$pRow['reservation_id'];
                    elseif (!empty($pRow['booking_reference'])) $key = 'ref_'.$pRow['booking_reference'];
                    else continue;
                    if (!isset($paymentsMap[$key])) $paymentsMap[$key] = $pRow;
                }
                $pr->free();
            }
        }

        // Compose $recent array for the template
        foreach ($reservations as $row) {
            $payment = null;
            if (!empty($row['id']) && isset($paymentsMap['rid_'.$row['id']])) {
                $payment = $paymentsMap['rid_'.$row['id']];
            } elseif (!empty($row['booking_reference']) && isset($paymentsMap['ref_'.$row['booking_reference']])) {
                $payment = $paymentsMap['ref_'.$row['booking_reference']];
            }

            $recent[] = [
                'id'            => $row['id'] ?? null,
                'guest_email'   => $row['email'] ?? $row['guest_email'] ?? null,
                'guest_name'    => $row['guest_name'] ?? 'N/A',
                'checkin'       => $row['checkin'] ?? '-',
                'checkout'      => $row['checkout'] ?? '-',
                'status'        => $row['status'] ?? '-',
                'payment_amount'=> $payment['amount'] ?? null,
                'payment_status'=> $payment['status'] ?? null,
                'payment_method'=> $payment['method'] ?? $payment['payment_method'] ?? null,
                'payment_at'    => $payment['created_at'] ?? $payment['paid_at'] ?? $payment['id'] ?? null,
                'booking_reference' => $row['booking_reference'] ?? '-',
                'room_type' => $row['room_type'] ?? '-',
                'total_price' => $row['total_price'] ?? null
            ];
        }

    } catch (Throwable $e) {
        $dbError = $e->getMessage();
    }
    $conn->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard — Tadra Holiday Villas</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root{--sidebar:#142033;--accent:#d4af37;--muted:#8b98a6;}
    body{min-height:100vh;background:#f3f6f9;color:#24323b;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial}
    /* sidebar */
    #sidebar{width:260px;background:var(--sidebar);min-height:100vh;color:#e6eef7;padding:22px 18px}
    #sidebar .nav-link{color:rgba(230,238,247,.95);padding:.55rem .6rem;border-radius:6px}
    #sidebar .nav-link.active{background:rgba(255,255,255,0.04);color:var(--accent);font-weight:600}
    #sidebar .fa-lg{opacity:.95}

    /* topbar: space between title (left) and controls (right) */
    .topbar{height:68px;background:#ffffff;border-bottom:1px solid #eef2f6;display:flex;align-items:center;justify-content:space-between;padding:0 22px}
    .topbar h5{margin:0 12px 0 0;font-weight:600;color:#0f1724}
    .stat-card{border-radius:10px;background:#fff;padding:18px}
    .small-muted{color:var(--muted);font-size:.92rem}

    /* card/table styles */
    .card.shadow-sm{border:none;border-radius:12px;overflow:hidden}
    .card .card-header{background:#fff;font-weight:700;border-bottom:0;padding:14px 18px}
    .table thead th{background:#fbfcfe;border-bottom:1px solid #eef2f6;font-weight:600;color:#425466}
    .table tbody tr:hover{background:#fcfdff}
    .avatar {
      width:40px;height:40px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e6edf5,#dcebf6);color:#083049;font-weight:700;margin-right:10px;
      border:1px solid rgba(10,20,30,0.04)
    }
    .badge-status {padding:.45em .6em;border-radius:999px;font-weight:600;font-size:.78rem}
    .badge-pending{background:#fff8e6;color:#9b6b00;border:1px solid rgba(155,107,0,.06)}
    .badge-confirmed{background:#e9fbf5;color:#0a7a53;border:1px solid rgba(10,122,83,.06)}
    .badge-cancelled{background:#fff0f1;color:#9b2b2b;border:1px solid rgba(155,43,43,.06)}

    .table td, .table th { vertical-align: middle; white-space:nowrap; }
    .table td.guest-col { max-width: 380px; }
    .table td.date-col { max-width: 160px; color:#536574; }
    .text-muted-small{color:#6b7785;font-size:.89rem}

    /* responsive */
    @media (max-width: 1100px) {
      #sidebar{width:220px}
      .table td.guest-col { max-width: 260px; white-space:nowrap; }
    }
    @media (max-width: 768px){
      #sidebar{position:fixed;left:-320px;z-index:1030}
      #sidebar.show{left:0}
      .table { min-width: 1100px; }
      .topbar { padding: 8px 12px; height: auto; }
    }
  </style>
</head>
<body>
  <div class="d-flex">
    <!-- Sidebar -->
    <nav id="sidebar" class="d-flex flex-column">
      <a class="navbar-brand d-flex align-items-center mb-3" href="admin_dashboard.php">
        <i class="fas fa-hotel fa-lg" style="color:var(--accent)"></i>
        <span class="font-weight-bold ml-2" style="color:var(--accent)">Tadra Admin</span>
      </a>

      <ul class="nav flex-column mb-3">
        <li class="nav-item">
          <a class="nav-link active d-flex align-items-center" href="admin_dashboard.php">
            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
  </a>
      </ul>

      <div class="mt-auto">
        <hr style="border-color:rgba(255,255,255,0.04)">
        <div class="d-flex align-items-center">
          <div class="mr-2">
            <i class="fas fa-user-circle fa-2x" style="color:#fff"></i>
          </div>
          <div>
            <div class="font-weight-bold"><?php echo $admin_name; ?></div>
            <div class="small-muted">Administrator</div>
          </div>
        </div>
        <div class="mt-3">
          <a href="admin-logout.php" class="btn btn-sm btn-outline-light btn-block">Logout</a>
        </div>
      </div>
    </nav>

    <!-- Content area -->
    <div class="flex-grow-1">
      <header class="topbar">
        <div class="d-flex align-items-center" style="gap:.8rem">
          <button id="sidebarToggle" class="btn btn-sm btn-outline-secondary d-md-none"><i class="fas fa-bars"></i></button>
          <div>
            <h5 class="mb-0">Dashboard</h5>
            <div class="small-muted">Overview & recent activity</div>
          </div>
        </div>

        <div class="d-flex align-items-center" style="gap:.8rem">
          <div class="input-group input-group-sm" style="max-width:420px">
            <input id="searchInput" class="form-control form-control-sm" placeholder="Search reservations, guest or booking ref" aria-label="Search">
            <div class="input-group-append">
              <button id="clearSearch" class="btn btn-sm btn-outline-secondary" type="button"><i class="fas fa-times"></i></button>
            </div>
          </div>
        </div>
      </header>

      <main class="p-4">
        <div class="container-fluid">
          <!-- stats -->
          <div class="row mb-3">
            <div class="col-md-4 mb-3">
              <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center">
                  <div class="mr-3"><i class="fas fa-calendar-check fa-2x text-primary"></i></div>
                  <div>
                    <div class="small-muted">Total Reservations</div>
                    <div class="h4 mb-0"><?php echo $totals['reservations']; ?></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center">
                  <div class="mr-3"><i class="fas fa-users fa-2x text-success"></i></div>
                  <div>
                    <div class="small-muted">Active Users</div>
                    <div class="h4 mb-0"><?php echo $totals['users']; ?></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center">
                  <div class="mr-3"><i class="fas fa-dollar-sign fa-2x text-warning"></i></div>
                  <div>
                    <div class="small-muted">Revenue</div>
                    <div class="h4 mb-0">$<?php echo $totals['revenue']; ?></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- latest reservations -->
          <div class="row">
            <div class="col-12">
              <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <strong>Latest 7 Reservations</strong>
                </div>

                <div class="card-body p-0">
                  <?php if (empty($recent)): ?>
                    <div class="p-4 small-muted">
                      No recent reservations to display.
                      <?php if (!empty($dbError)): ?>
                        <div class="mt-2 text-danger small">DB: <?php echo htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?></div>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <div class="table-responsive">
                      <table id="recentTable" class="table table-hover table-sm mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th>Guest</th>
                            <th>Booking Ref</th>
                            <th>Room</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <!-- Status column removed -->
                            <th class="text-right">Amount</th>
                            <th>Payment</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($recent as $r): ?>
                            <?php
                              // guest initials
                              $name = $r['guest_name'] ?? 'N/A';
                              $initials = implode('', array_filter(array_map(function($p){ return strtoupper(substr($p,0,1)); }, preg_split('/\s+/', $name))));
                              $initials = substr($initials,0,2);
                            ?>
                            <tr>
                               <td class="guest-col">
                                 <div class="d-flex align-items-center">
                                   <div class="avatar"><?php echo htmlspecialchars($initials ?: 'G', ENT_QUOTES); ?></div>
                                   <div>
                                     <div style="font-weight:600;"><?php echo htmlspecialchars($r['guest_name'] ?? 'N/A', ENT_QUOTES); ?></div>
                                     <div class="text-muted-small"><?php echo htmlspecialchars($r['booking_reference'] ?? '-', ENT_QUOTES); ?></div>
                                   </div>
                                 </div>
                               </td>
                               <td><?php echo htmlspecialchars($r['booking_reference'] ?? '-', ENT_QUOTES); ?></td>
                               <td><?php echo htmlspecialchars($r['room_type'] ?? '-', ENT_QUOTES); ?></td>
                               <td class="date-col"><?php echo htmlspecialchars($r['checkin'] ?? '-', ENT_QUOTES); ?></td>
                               <td class="date-col"><?php echo htmlspecialchars($r['checkout'] ?? '-', ENT_QUOTES); ?></td>
                               <!-- Status column removed from row display -->
                               <td class="text-right">
                                 <?php
                                   if (!empty($r['payment_amount']) || $r['payment_amount'] === '0' || $r['payment_amount'] === 0) {
                                     echo '$' . number_format((float)$r['payment_amount'], 2);
                                   } elseif (!empty($r['total_price'])) {
                                     echo '$' . number_format((float)$r['total_price'], 2);
                                   } else {
                                     echo '-';
                                   }
                                 ?>
                               </td>
                               <td>
                                 <div style="font-weight:600"><?php echo htmlspecialchars($r['payment_status'] ?? '-', ENT_QUOTES); ?></div>
                                 <div class="text-muted-small"><?php echo htmlspecialchars($r['payment_method'] ?? '-', ENT_QUOTES); ?> <?php if(!empty($r['payment_at'])) echo ' • '.htmlspecialchars($r['payment_at'], ENT_QUOTES); ?></div>
                               </td>
                             </tr>
                           <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

          <footer class="mt-4 small text-muted">© <?php echo date('Y'); ?> Tadra Holiday Villas — Admin Panel</footer>
        </div>
      </main>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // sidebar toggle for small screens
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
      document.getElementById('sidebar')?.classList.toggle('show');
    });

    // simple client-side search/filter
    (function(){
      const input = document.getElementById('searchInput');
      const clear = document.getElementById('clearSearch');
      const tbody = document.querySelector('#recentTable tbody');
      if (!input || !tbody) return;
      input.addEventListener('input', function() {
        const q = input.value.trim().toLowerCase();
        Array.from(tbody.rows).forEach(row => {
          const txt = (row.textContent || '').toLowerCase();
          row.style.display = q === '' || txt.indexOf(q) !== -1 ? '' : 'none';
        });
      });
      clear?.addEventListener('click', function(){ input.value=''; input.dispatchEvent(new Event('input')); });
    })();
  </script>
</body>
</html>