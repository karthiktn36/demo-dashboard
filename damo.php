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
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$where = "WHERE 1";
$params = [];
$types = "";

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
<title>GKM Ladders - Admin Dashboard</title>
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
        <h1><i class="fas fa-tachometer-alt"></i> GKM Ladders Admin</h1>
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
            <button type="button" class="time-btn <?= $consent_filter=='24_hours'?'active':'' ?>" onclick="setConsentFilter('24_hours')">Last 24 hours</button>
            <button type="button" class="time-btn <?= $consent_filter=='7_days'?'active':'' ?>" onclick="setConsentFilter('7_days')">Last 7 days</button>
            <button type="button" class="time-btn <?= $consent_filter=='28_days'?'active':'' ?>" onclick="setConsentFilter('28_days')">Last 28 days</button>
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
// At the top of your PHP code
/* ========================
   PAGINATION
======================== */
// Get limit from URL, default to 15
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 15;
$allowed_limits = [15, 20, 50, 100, 2500];
if (!in_array($limit, $allowed_limits)) {
    $limit = 15;
}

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

// Force show pagination even with few records for testing
$showPagination = true; // Change this based on your needs
?>

<!-- PAGINATION SECTION -->
<div class="pagination-section">
    <!-- Records per page selector -->
    <div class="records-per-page">
        <span>Show: </span>
        <select name="limit" onchange="changeRecordsPerPage(this.value)" class="limit-select">
            <option value="15" <?= $limit==15?'selected':'' ?>>15</option>
            <option value="20" <?= $limit==20?'selected':'' ?>>20</option>
            <option value="50" <?= $limit==50?'selected':'' ?>>50</option>
            <option value="100" <?= $limit==100?'selected':'' ?>>100</option>
            <option value="2500" <?= $limit==2500?'selected':'' ?>>2500</option>
        </select>
        <!-- <span> records per page</span> -->
    </div>
    
    <!-- Always show pagination controls for testing -->
    <div class="pagination">
        <!-- Prev button - show if not on first page OR always for testing -->
        <?php if ($page > 1): ?>
        <a class="page-btn" href="?search=<?= urlencode($search) ?>&location_filter=<?= urlencode($location_filter) ?>&consent_filter=<?= urlencode($consent_filter) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&limit=<?= $limit ?>&page=<?= $page-1 ?>">
            &laquo; Prev
        </a>
        <?php else: ?>
        <span class="page-btn disabled">&laquo; Prev</span>
        <?php endif; ?>
        
        <!-- Page numbers -->
        <?php 
        // Always show at least page 1
        $startPage = max(1, $page - 2);
        $endPage = min($totalPages, $page + 2);
        
        // If only 1 page, still show it
        if ($totalPages == 0) {
            $totalPages = 1;
        }
        
        for ($i = $startPage; $i <= $endPage; $i++): 
        ?>
        <a class="page-btn <?= ($i==$page)?'active':'' ?>" 
           href="?search=<?= urlencode($search) ?>&location_filter=<?= urlencode($location_filter) ?>&consent_filter=<?= urlencode($consent_filter) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&limit=<?= $limit ?>&page=<?= $i ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>
        
        <!-- Next button - show if not on last page OR always for testing -->
        <?php if ($page < $totalPages): ?>
        <a class="page-btn" href="?search=<?= urlencode($search) ?>&location_filter=<?= urlencode($location_filter) ?>&consent_filter=<?= urlencode($consent_filter) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&limit=<?= $limit ?>&page=<?= $page+1 ?>">
            Next &raquo;
        </a>
        <?php else: ?>
        <span class="page-btn disabled">Next &raquo;</span>
        <?php endif; ?>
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
// Change records per page
function changeRecordsPerPage(limit) {
    const url = new URL(window.location);
    url.searchParams.set('limit', limit);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}

// Load More functionality (optional)
let currentPage = <?= $page ?>;
let isLoading = false;

function loadMoreRecords() {
    if (isLoading) return;
    
    isLoading = true;
    const loadMoreBtn = document.querySelector('.load-more-btn');
    if (!loadMoreBtn) return;
    
    const originalText = loadMoreBtn.innerHTML;
    loadMoreBtn.innerHTML = 'Loading...';
    loadMoreBtn.disabled = true;
    
    // Get current URL parameters
    const url = new URL(window.location);
    const nextPage = currentPage + 1;
    url.searchParams.set('page', nextPage);
    
    // Fetch next page
    fetch(url.toString())
        .then(response => response.text())
        .then(html => {
            // Parse the response to get only the table rows
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newRows = doc.querySelectorAll('.data-table tbody tr');
            
            // Append new rows to current table
            const tbody = document.querySelector('.data-table tbody');
            newRows.forEach(row => {
                if (!row.querySelector('td') || row.textContent.includes('No records found')) {
                    return;
                }
                tbody.appendChild(row.cloneNode(true));
            });
            
            // Update current page
            currentPage = nextPage;
            
            // Update Load More button or hide if no more pages
            const totalPages = <?= $totalPages ?>;
            if (nextPage >= totalPages) {
                document.querySelector('.load-more-section').style.display = 'none';
            }
            
            // Update showing records count
            const limit = <?= $limit ?>;
            const totalCount = <?= $count ?>;
            const showing = Math.min(nextPage * limit, totalCount);
            document.querySelector('.records-info').textContent = `Showing ${showing} of ${totalCount} records`;
            
            // Update URL without reloading
            window.history.pushState({}, '', url.toString());
        })
        .catch(error => {
            console.error('Error loading more records:', error);
            alert('Error loading more records. Please try again.');
        })
        .finally(() => {
            isLoading = false;
            loadMoreBtn.innerHTML = originalText;
            loadMoreBtn.disabled = false;
        });
}

// Update all pagination links to include limit parameter
document.addEventListener('DOMContentLoaded', function() {
    const limit = <?= $limit ?>;
    const pageLinks = document.querySelectorAll('.page-btn');
    
    pageLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && !href.includes('limit=')) {
            // Add limit parameter if not already present
            const separator = href.includes('?') ? '&' : '?';
            link.setAttribute('href', href + separator + 'limit=' + limit);
        }
    });
});
</script>



</body>
</html>