<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

/* ========================
   SEARCH
======================== */
$search = $_GET['search'] ?? '';
$consent_filter = $_GET['consent_filter'] ?? ''; // Consent filter
$location_filter = $_GET['location_filter'] ?? ''; // NEW: Location filter
$status_filter = $_GET['status_filter'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$where = "WHERE 1";
$params = [];
$types = "";


// Status filter
if (!empty($status_filter)) {
    $where .= " AND status = ?";
    $types .= "s";
    $params[] = $status_filter;
}

if ($search != '') {
    $where .= " AND (
        name LIKE ? OR
        email LIKE ? OR
        mobile LIKE ? OR
        location LIKE ? OR
        product LIKE ? OR
        product_category LIKE ? OR
        material LIKE ? OR
        ladder_usage LIKE ? OR
        categories LIKE ? OR
        overlay_location LIKE ? OR
        message LIKE ?
    )";
    $like = "%$search%";
    array_push($params, $like, $like, $like, $like, $like, $like, $like, $like, $like, $like, $like);
    $types = "sssssssssss";
}

// NEW: Location Filter
if ($location_filter != '') {
    $where .= " AND (location = ? OR overlay_location = ?)";
    array_push($params, $location_filter, $location_filter);
    $types .= "ss";
}

// Consent Filter Logic
if ($consent_filter != '') {
    if ($consent_filter == 'custom') {
        // Custom date range
        if ($start_date && $end_date) {
            $where .= " AND DATE(submitted_at) BETWEEN ? AND ?";
            array_push($params, $start_date, $end_date);
            $types .= "ss";
        }
    } else {
        switch($consent_filter) {
            case '24_hours':
                $where .= " AND submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
                break;
            case '7_days':
                $where .= " AND submitted_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
                break;
            case '28_days':
                $where .= " AND submitted_at >= DATE_SUB(NOW(), INTERVAL 28 DAY)";
                break;
        }
    }
}




/* ========================
   PAGINATION
======================== */
$limit = 15;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

/* Count */
$sqlCount = "SELECT COUNT(*) total FROM enquiries $where";
$stmt = $conn->prepare($sqlCount);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$totalPages = ceil($count / $limit);

/* Fetch data */
$params2 = $params;
$params2[] = $offset;
$params2[] = $limit;
$types2 = $types . "ii";

$sqlData = "
    SELECT * FROM enquiries
    $where
    ORDER BY submitted_at DESC
    LIMIT ?,?
";
$stmt = $conn->prepare($sqlData);
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$data = $stmt->get_result();

/* ========================
   STATUS COUNTS
======================== */
$stats = [];
$res = $conn->query("SELECT status, COUNT(*) cnt FROM enquiries GROUP BY status");
while ($row = $res->fetch_assoc()) {
    $stats[$row['status']] = $row['cnt'];
}
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Serif:ital,opsz,wght@0,8..144,100..900;1,8..144,100..900&display=swap" rel="stylesheet"> 

<style>
    .custom-date-fields {
    display: <?= $consent_filter == 'custom' ? 'flex' : 'none' ?>;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    background: #f5f5f5;
    padding: 10px;
    border-radius: 4px;
    margin-top: 5px;
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

</style>

</head>
<body>

<header class="dashboard-header">
    <div class="header-top">
<<<<<<< HEAD
        <h1><i class="fas fa-tachometer-alt"></i>Dashboard Admin</h1>
=======
        <h1><i class="fas fa-tachometer-alt"></i>Admin</h1>
>>>>>>> dad1a0b (Updated dashboard UI)
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- STATUS COUNTS -->
    <div class="stats-summary">
        <div class="stat-card"><h3>New</h3><div class="count"><?= $stats['new'] ?? 0 ?></div></div>
        <div class="stat-card"><h3>In Progress</h3><div class="count"><?= $stats['in_progress'] ?? 0 ?></div></div>
        <div class="stat-card"><h3>Follow Up</h3><div class="count"><?= $stats['follow_up'] ?? 0 ?></div></div>
        <div class="stat-card"><h3>Converted</h3><div class="count"><?= $stats['converted'] ?? 0 ?></div></div>
        <div class="stat-card"><h3>Not Interested</h3><div class="count"><?= $stats['not_interested'] ?? 0 ?></div></div>
    </div>
</header>

<main class="main-container">

<!-- SEARCH -->
<section class="search-section">
<form method="get" class="search-form" id="searchForm">
    <input type="hidden" name="page" value="1">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="search-input" placeholder="Search enquiries">
    
   
    
    <button class="search-btn"><i class="fas fa-search"></i> Search</button>
    
    <!-- Consent Filter Container -->
    <div class="consent-filter-container">
        <div class="consent-time-buttons">
    <select class="time-select" onchange="setConsentFilter(this.value)">
        <option value="" ?>Time Select</option>
        <option value="24_hours" <?= $consent_filter=='24_hours'?'selected':'' ?>>Last 24 hours</option>
        <option value="7_days" <?= $consent_filter=='7_days'?'selected':'' ?>>Last 7 days</option>
        <option value="28_days" <?= $consent_filter=='28_days'?'selected':'' ?>>Last 28 days</option>
    </select>
</div>

<!-- Status Filter -->
   <div class="statu-select-filter">
        <select name="status_filter" class="statu-select" onchange="this.form.submit()">
            <option value="">Status Select</option>
            <option value="new" <?= $status_filter=='new'?'selected':'' ?>>New</option>
            <option value="in_progress" <?= $status_filter=='in_progress'?'selected':'' ?>>In Progress</option>
            <option value="follow_up" <?= $status_filter=='follow_up'?'selected':'' ?>>Follow Up</option>
            <option value="converted" <?= $status_filter=='converted'?'selected':'' ?>>Converted</option>
            <option value="not_interested" <?= $status_filter=='not_interested'?'selected':'' ?>>Not Interested</option>
        </select>
    </div>



        <!-- Custom Dropdown -->
        <div class="custom-dropdown-container">
            <select name="consent_filter" class="filter-select" id="consentFilter" onchange="handleCustomSelect()">
                <option value="">More</option>
                <option value="custom" <?= $consent_filter=='custom'?'selected':'' ?>>More</option>
            </select>
            
            <!-- Custom Date Fields (hidden by default) -->
            <div class="custom-date-fields" id="customDateFields">
                <div class="date-input-group">
                    <label>Start date</label>
                    <input type="date" name="start_date" class="date-input" value="<?= htmlspecialchars($start_date) ?>" placeholder="YYYY-MM-DD">
                    <div class="date-hint">YYYY-MM-DD</div>
                </div>
                <div class="date-input-group">
                    <label>End date</label>
                    <input type="date" name="end_date" class="date-input" value="<?= htmlspecialchars($end_date) ?>" placeholder="YYYY-MM-DD">
                    <div class="date-hint">YYYY-MM-DD</div>
                </div>
                <div class="date-action-buttons">
                    <button type="button" class="date-btn cancel" onclick="clearCustomDates()">Cancel</button>
                    <button type="submit" class="date-btn apply">Apply</button>
                </div>
            </div>

 <!-- LOCATION FILTER -->
    <select name="location_filter" class="location-select" onchange="this.form.submit()">
        <option value="">All Locations</option>
        <option value="Coimbatore" <?= $location_filter=='Coimbatore'?'selected':'' ?>>Coimbatore</option>
        <option value="Tirupur" <?= $location_filter=='Tirupur'?'selected':'' ?>>Tirupur</option>
        <option value="Erode" <?= $location_filter=='Erode'?'selected':'' ?>>Erode</option>
        <option value="Salem" <?= $location_filter=='Salem'?'selected':'' ?>>Salem</option>
        <option value="Vellore" <?= $location_filter=='Vellore'?'selected':'' ?>>Vellore</option>
        <option value="Madurai" <?= $location_filter=='Madurai'?'selected':'' ?>>Madurai</option>
        <option value="Hosur" <?= $location_filter=='Hosur'?'selected':'' ?>>Hosur</option>
        <option value="Thoothukudi" <?= $location_filter=='Thoothukudi'?'selected':'' ?>>Thoothukudi</option>
        <option value="Bangalore" <?= $location_filter=='Bangalore'?'selected':'' ?>>Bangalore</option>
        <option value="Mangalore" <?= $location_filter=='Mangalore'?'selected':'' ?>>Mangalore</option>
        <option value="Hyderabad" <?= $location_filter=='Hyderabad'?'selected':'' ?>>Hyderabad</option>
        <option value="Vishakapatnam" <?= $location_filter=='Vishakapatnam'?'selected':'' ?>>Vishakapatnam</option>
        <option value="Trichy" <?= $location_filter=='Trichy'?'selected':'' ?>>Trichy</option>
        <option value="Kochi" <?= $location_filter=='Kochi'?'selected':'' ?>>Kochi</option>
        <option value="Vijayawada" <?= $location_filter=='Vijayawada'?'selected':'' ?>>Vijayawada</option>
    </select>

        </div>
    </div>
</form>
<div class="records-count"><?= number_format($count) ?> records found</div>
</section>

<!-- TABLE -->
<section class="data-table-container">
<table class="data-table">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Location</th>
<th>Status</th>
<th>Product</th>
<th>Product Category</th>
<th>Material</th>
<th>Ladder Usage</th>
<th>Categories</th>
<th>Overlay Location</th>
<th>Message</th>

<th>Date</th>
</tr>
</thead>
<tbody>

<?php if ($data->num_rows): while ($row = $data->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= !empty($row['name']) ? htmlspecialchars($row['name']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['email']) ? htmlspecialchars($row['email']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['mobile']) ? htmlspecialchars($row['mobile']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['location']) ? htmlspecialchars($row['location']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>

<!-- STATUS DROPDOWN -->
<td>
<form method="post" action="update-status.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <select name="status" onchange="this.form.submit()" data-status="<?= $row['status'] ?>">
        <option value="new" <?= $row['status']=='new'?'selected':'' ?>>New</option>
        <option value="in_progress" <?= $row['status']=='in_progress'?'selected':'' ?>>In Progress</option>
        <option value="follow_up" <?= $row['status']=='follow_up'?'selected':'' ?>>Follow Up</option>
        <option value="converted" <?= $row['status']=='converted'?'selected':'' ?>>Converted</option>
        <option value="not_interested" <?= $row['status']=='not_interested'?'selected':'' ?>>Not Interested</option>
    </select>
</form>
</td>


<td><?= !empty($row['product']) ? htmlspecialchars($row['product']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['product_category']) ? htmlspecialchars($row['product_category']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['material']) ? htmlspecialchars($row['material']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['ladder_usage']) ? htmlspecialchars($row['ladder_usage']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['categories']) ? htmlspecialchars($row['categories']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['overlay_location']) ? htmlspecialchars($row['overlay_location']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>
<td><?= !empty($row['message']) ? htmlspecialchars($row['message']) : '<span style="color:#999;font-style:italic">---</span>' ?></td>


<td><?= date('d M Y h:i A', strtotime($row['submitted_at'])) ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="14">No records found</td></tr>
<?php endif; ?>

</tbody>
</table>
</section>

<?php
/* ========================
   PAGINATION SETUP
======================== */

// Limit
$allowed_limits = [10, 15, 20, 50, 100, 2500];
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 15;
if (!in_array($limit, $allowed_limits)) {
    $limit = 15;
}

// Page
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

/* COUNT QUERY */
$sqlCount = "SELECT COUNT(*) AS total FROM enquiries $where";
$stmt = $conn->prepare($sqlCount);

if (!empty($types)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$count = $result['total'] ?? 0;
$stmt->close();

$totalPages = max(1, ceil($count / $limit));
?>


<!-- PAGINATION SECTION -->
<div class="crm-pagination-wrap">
    <div class="crm-pagination-bar">

        <!-- Rows per page -->
        <div class="crm-rows-per-page">
            <span>Rows per page:</span>
            <select onchange="changeRecordsPerPage(this.value)" class="crm-limit-select">
                <option value="10" <?= $limit==10?'selected':'' ?>>10</option>
                <option value="15" <?= $limit==15?'selected':'' ?>>15</option>
                <option value="20" <?= $limit==20?'selected':'' ?>>20</option>
                <option value="50" <?= $limit==50?'selected':'' ?>>50</option>
                <option value="100" <?= $limit==100?'selected':'' ?>>100</option>
                <option value="2500" <?= $limit==2500?'selected':'' ?>>2500</option>
            </select>
        </div>

        <!-- Records info -->
        <div class="crm-records-info">
            <?= ($count > 0) ? (($page - 1) * $limit + 1) : 0 ?> – 
            <?= min($page * $limit, $count) ?> 
            of <?= $count ?>
        </div>

        <!-- Pagination arrows -->
        <div class="crm-pagination-arrows">
            <?php if ($page > 1): ?>
                <a class="crm-arrow-btn" href="?limit=<?= $limit ?>&page=<?= $page-1 ?>">‹</a>
            <?php else: ?>
                <span class="crm-arrow-btn crm-disabled">‹</span>
            <?php endif; ?>

            <?php if ($page < $totalPages): ?>
                <a class="crm-arrow-btn" href="?limit=<?= $limit ?>&page=<?= $page+1 ?>">›</a>
            <?php else: ?>
                <span class="crm-arrow-btn crm-disabled">›</span>
            <?php endif; ?>
        </div>

    </div>
</div>



</main>

<script>
// Set consent filter for time buttons
function setConsentFilter(filterValue) {
    // Clear any custom date inputs
    document.querySelector('input[name="start_date"]').value = '';
    document.querySelector('input[name="end_date"]').value = '';
    
    // Hide custom date fields
    document.getElementById('customDateFields').style.display = 'none';
    
    // Reset dropdown to default
    document.getElementById('consentFilter').value = '';
    
    // Create a hidden input for the filter value
    let hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'consent_filter';
    hiddenInput.value = filterValue;
    
    // Add to form and submit
    document.getElementById('searchForm').appendChild(hiddenInput);
    document.getElementById('searchForm').submit();
}

// Handle custom dropdown selection
function handleCustomSelect() {
    const consentFilter = document.getElementById('consentFilter');
    const customDateFields = document.getElementById('customDateFields');
    
    if (consentFilter.value === 'custom') {
        customDateFields.style.display = 'flex';
    } else {
        customDateFields.style.display = 'none';
        // Clear date inputs when selecting default option
        document.querySelector('input[name="start_date"]').value = '';
        document.querySelector('input[name="end_date"]').value = '';
        
        // Submit form if going back to default
        if (consentFilter.value === '') {
            document.getElementById('searchForm').submit();
        }
    }
}

function clearCustomDates() {
    // Clear date inputs
    document.querySelector('input[name="start_date"]').value = '';
    document.querySelector('input[name="end_date"]').value = '';
    
    // Switch back to default filter
    document.getElementById('consentFilter').value = '';
    
    // Hide custom date fields
    document.getElementById('customDateFields').style.display = 'none';
    
    // Submit form to refresh results
    document.getElementById('searchForm').submit();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Show custom date fields if custom is selected
    if (document.getElementById('consentFilter').value === 'custom') {
        document.getElementById('customDateFields').style.display = 'flex';
    }
});
</script>

<script>
function changeRecordsPerPage(limit) {
    const url = new URL(window.location.href);
    url.searchParams.set('limit', limit);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}
</script>

<script>
function applyStatusFilter(status) {
    const url = new URL(window.location);
    
    if (status) {
        url.searchParams.set('status_filter', status);
    } else {
        url.searchParams.delete('status_filter');
    }
    
    // Reset to page 1 when filtering
    url.searchParams.set('page', 1);
    
    window.location.href = url.toString();
}

// Preserve status filter in pagination links
document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.querySelector('[name="status_filter"]');
    if (statusFilter) {
        const currentStatus = new URLSearchParams(window.location.search).get('status_filter') || '';
        statusFilter.value = currentStatus;
    }
    
    // Update pagination links to include status_filter
    const pageLinks = document.querySelectorAll('.page-btn');
    pageLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href) {
            const url = new URL(href, window.location.origin);
            const currentStatus = new URLSearchParams(window.location.search).get('status_filter');
            
            if (currentStatus) {
                url.searchParams.set('status_filter', currentStatus);
            } else {
                url.searchParams.delete('status_filter');
            }
            
            link.setAttribute('href', url.toString());
        }
    });
});
</script>




</body>
</html>
