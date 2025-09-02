<?php
// Set timezone to Manila
date_default_timezone_set('Asia/Manila');

// Database connection configuration
$host = 'localhost';
$username = 'oubomnof_bikeTheft';
$password = 'F.zsydd]wvl9';
$database = 'oubomnof_bikeTheft';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize output
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Determine filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$whereClause = '';

switch ($filter) {
    case 'today':
        $whereClause = " WHERE DATE(payment_date) = CURDATE()";
        break;
    case 'week':
        $whereClause = " WHERE YEARWEEK(payment_date, 1) = YEARWEEK(CURDATE(), 1)";
        break;
    case 'month':
        $whereClause = " WHERE MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE())";
        break;
    case 'year':
        $whereClause = " WHERE YEAR(payment_date) = YEAR(CURDATE())";
        break;
    case 'custom':
        if (!empty($dateFrom) && !empty($dateTo)) {
            $whereClause = " WHERE DATE(payment_date) BETWEEN '$dateFrom' AND '$dateTo'";
        }
        break;
    default:
        $whereClause = "";
}

// Query to fetch payment data
$sql = "SELECT 
            plan_name,
            amount, 
            payment_date, 
            status
        FROM payments 
        $whereClause
        ORDER BY payment_date DESC";

$result = $conn->query($sql);

// Calculate totals and prepare data for charts
$totalAmount = 0;
$approvedAmount = 0;
$chartData = [];
$statusData = ['APPROVED' => 0, 'PENDING' => 0, 'REJECTED' => 0];
$planData = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $totalAmount += $row['amount'];
        $status = strtoupper($row['status']);
        $statusData[$status] += $row['amount'];
        
        if ($status == 'APPROVED') {
            $approvedAmount += $row['amount'];
        }
        
        // Group by plan for chart
        $planName = $row['plan_name'];
        if (!isset($planData[$planName])) {
            $planData[$planName] = 0;
        }
        $planData[$planName] += $row['amount'];
        
        // Group by date for chart
        $date = date('Y-m-d', strtotime($row['payment_date']));
        if (!isset($chartData[$date])) {
            $chartData[$date] = 0;
        }
        $chartData[$date] += $row['amount'];
    }
    // Reset pointer to beginning for the display loop
    $result->data_seek(0);
}

// Prepare data for JavaScript charts
$chartLabels = json_encode(array_keys($chartData));
$chartValues = json_encode(array_values($chartData));
$statusLabels = json_encode(array_keys($statusData));
$statusValues = json_encode(array_values($statusData));
$planLabels = json_encode(array_keys($planData));
$planValues = json_encode(array_values($planData));

// Handle PDF generation
if (isset($_GET['generate_pdf'])) {
    require('fpdf1860/fpdf.php');
    
    class PDF extends FPDF {
        function Header() {
            // Add Bike Alert logo
            if (file_exists('uploads/logo.png')) {
                $this->Image('uploads/logo.png', 10, 10, 30);
            }
            
            // Set font for title
            $this->SetFont('Arial','B',16);
            
            // Move to the right
            $this->Cell(40);
            
            // Title
            $this->Cell(110,10,'Bike Alert',0,0,'C');
            $this->Ln(8);
            $this->SetFont('Arial','B',14);
            $this->Cell(190,10,'Audit Reports',0,1,'C');
            
            // Set font for contact info
            $this->SetFont('Arial','',9);
            
            // Address
            $this->Cell(0,5,'155 Gen. San Miguel I. Rod St., Sangandaan, Caloocan City',0,1,'C');
            
            // Phone number
            $this->Cell(0,5,'Phone: +63 916 9253 995',0,1,'C');
            
            // Email
            $this->Cell(0,5,'Email: nicolaskenzbruno.bsit@gmail.com',0,1,'C');
            
            // Line break
            $this->Ln(5);
            
            // Report title and date
            $this->SetFont('Arial','B',12);
            $this->Cell(0,5,'Audit Report',0,1,'C');
            $this->SetFont('Arial','',10);
            $this->Cell(0,5,'Generated on: ' . date('F j, Y, g:i a'),0,1,'C');
            $this->Cell(0,5,'Filter: ' . $this->getFilterText(),0,1,'C');
            
            // Line break
            $this->Ln(10);
        }
        
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
        }
        
        function getFilterText() {
            global $filter, $dateFrom, $dateTo;
            switch ($filter) {
                case 'today': return 'Today';
                case 'week': return 'This Week';
                case 'month': return 'This Month';
                case 'year': return 'This Year';
                case 'custom': return "Custom: $dateFrom to $dateTo";
                default: return 'All Time';
            }
        }
    }

    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    
    // Summary section
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,10,'Summary',0,1);
    $pdf->SetFont('Arial','',10);
    
    $pdf->Cell(95,7,'Total Payments:',1,0);
    $pdf->Cell(95,7,'PHP '.number_format($totalAmount, 2),1,1);
    $pdf->Cell(95,7,'Approved Payments:',1,0);
    $pdf->Cell(95,7,'PHP '.number_format($approvedAmount, 2),1,1);
    $pdf->Ln(10);
    
    // Table header
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(70,7,'Plan Name',1,0);
    $pdf->Cell(30,7,'Amount',1,0);
    $pdf->Cell(50,7,'Payment Date',1,0);
    $pdf->Cell(40,7,'Status',1,1);
    
    // Table data
    $pdf->SetFont('Arial','',9);
    if ($result->num_rows > 0) {
        $result->data_seek(0); // Reset pointer
        while($row = $result->fetch_assoc()) {
            $pdf->Cell(70,7,$row['plan_name'],1,0);
            $pdf->Cell(30,7,'PHP '.number_format($row['amount'], 2),1,0);
            $pdf->Cell(50,7,date('M j, Y', strtotime($row['payment_date'])),1,0);
            $pdf->Cell(40,7,$row['status'],1,1);
        }
    } else {
        $pdf->Cell(190,7,'No payment records found',1,1,'C');
    }
    
    // Set filename with current date and time in Y-m-d_H-i-s format
    $filename = 'BikeAlert_AuditReport_' . date('Y-m-d_H-i-s') . '.pdf';
    $pdf->Output('D', $filename);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments Audit Report</title>
    <link rel="stylesheet" href="style/reports.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
        <h4><a href="index.php">Bike Alert</a></h4>
        <!-- Dark Mode Toggle -->
        <div class="dark-mode-toggle">
            <label class="switch">
                <input type="checkbox" id="darkModeToggle">
                <span class="slider round"></span>
            </label>
            <span>Dark Mode</span>
        </div>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="admin_accounts.php">👥 Accounts</a>
        <a href="admin_payment_lists.php">📃 Payments</a>
        <a href="admin_messages.php">📧 Contact Us</a>
        <a href="admin_summary_of_reports.php">📝 Reports</a>
        <a href="plans.php">📋 Plans</a>
        <a href="admin_settings.php">⚙ Settings</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>
    <div class="report-container">
        <div class="header">
            <h1>Payments Audit Report</h1>
            <p>Generated on: <?php echo date('F j, Y, g:i a'); ?> (Manila Time)</p>
        </div>
        
        <div class="controls">
            <div class="filter-section">
                <div class="filter-buttons">
                    <a href="?filter=all" class="filter-btn <?php echo $filter == 'all' ? 'active' : ''; ?>">All</a>
                    <a href="?filter=today" class="filter-btn <?php echo $filter == 'today' ? 'active' : ''; ?>">Today</a>
                    <a href="?filter=week" class="filter-btn <?php echo $filter == 'week' ? 'active' : ''; ?>">This Week</a>
                    <a href="?filter=month" class="filter-btn <?php echo $filter == 'month' ? 'active' : ''; ?>">This Month</a>
                    <a href="?filter=year" class="filter-btn <?php echo $filter == 'year' ? 'active' : ''; ?>">This Year</a>
                    <a href="?filter=custom" class="filter-btn <?php echo $filter == 'custom' ? 'active' : ''; ?>">Custom</a>
                </div>
                
                <?php if ($filter == 'custom'): ?>
                <div class="date-range">
                    <input type="date" id="date_from" name="date_from" class="date-input" value="<?php echo $dateFrom; ?>">
                    <span>to</span>
                    <input type="date" id="date_to" name="date_to" class="date-input" value="<?php echo $dateTo; ?>">
                    <button id="apply_date" class="apply-btn">Apply</button>
                </div>
                <?php endif; ?>
            </div>
            
            <a href="?generate_pdf=1&filter=<?php echo $filter; ?>&date_from=<?php echo $dateFrom; ?>&date_to=<?php echo $dateTo; ?>" class="pdf-btn">Generate PDF</a>
        </div>
        
        <div class="summary-cards">
            <div class="card total">
                <h3>Total Payments</h3>
                <p class="amount">₱<?php echo number_format($totalAmount, 2); ?></p>
            </div>
            <div class="card approved">
                <h3>Approved</h3>
                <p class="amount">₱<?php echo number_format($approvedAmount, 2); ?></p>
            </div>
        </div>
        
        <div class="chart-container">
            <div class="chart-box">
                <h3 class="chart-title">Payments Over Time</h3>
                <canvas id="paymentsChart"></canvas>
            </div>
            <div class="chart-box">
                <h3 class="chart-title">Payments by Status</h3>
                <canvas id="statusChart"></canvas>
            </div>
            <div class="chart-box">
                <h3 class="chart-title">Payments by Plan</h3>
                <canvas id="planChart"></canvas>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Plan Name</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . sanitize($row['plan_name']) . "</td>";
                        echo "<td class='amount'>₱" . number_format($row['amount'], 2) . "</td>";
                        echo "<td>" . date('M j, Y h:i A', strtotime($row['payment_date'])) . "</td>";
                        echo "<td><span class='status " . strtolower($row['status']) . "'>" . sanitize($row['status']) . "</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center;'>No payment records found for this filter</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <div class="footer">
            BikeAlert Payment Audit Report | <?php echo date('Y'); ?>
        </div>
    </div>
    
    <?php
    // Close connection
    $conn->close();
    ?>
    <script>
        // Dark Mode Toggle
        document.addEventListener("DOMContentLoaded", function () {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const body = document.body;
            if (localStorage.getItem('darkMode') === 'enabled') {
                body.classList.add('dark-mode');
                darkModeToggle.checked = true;
            }
            darkModeToggle.addEventListener('change', function () {
                if (this.checked) {
                    body.classList.add('dark-mode');
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    body.classList.remove('dark-mode');
                    localStorage.setItem('darkMode', 'disabled');
                }
            });
            
            // Apply date range filter
            if (document.getElementById('apply_date')) {
                document.getElementById('apply_date').addEventListener('click', function() {
                    const dateFrom = document.getElementById('date_from').value;
                    const dateTo = document.getElementById('date_to').value;
                    if (dateFrom && dateTo) {
                        window.location.href = `?filter=custom&date_from=${dateFrom}&date_to=${dateTo}`;
                    }
                });
            }
            
            // Initialize charts
            const paymentsCtx = document.getElementById('paymentsChart').getContext('2d');
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const planCtx = document.getElementById('planChart').getContext('2d');
            
            // Payments Over Time Chart
            new Chart(paymentsCtx, {
                type: 'line',
                data: {
                    labels: <?php echo $chartLabels; ?>,
                    datasets: [{
                        label: 'Payment Amount',
                        data: <?php echo $chartValues; ?>,
                        backgroundColor: 'rgba(52, 152, 219, 0.2)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 2,
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '₱' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Status Chart
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo $statusLabels; ?>,
                    datasets: [{
                        data: <?php echo $statusValues; ?>,
                        backgroundColor: [
                            'rgba(46, 204, 113, 0.7)',
                            'rgba(243, 156, 18, 0.7)',
                            'rgba(231, 76, 60, 0.7)'
                        ],
                        borderColor: [
                            'rgba(46, 204, 113, 1)',
                            'rgba(243, 156, 18, 1)',
                            'rgba(231, 76, 60, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ₱' + context.raw.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Plan Chart
            new Chart(planCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo $planLabels; ?>,
                    datasets: [{
                        label: 'Amount',
                        data: <?php echo $planValues; ?>,
                        backgroundColor: 'rgba(155, 89, 182, 0.7)',
                        borderColor: 'rgba(155, 89, 182, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '₱' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>