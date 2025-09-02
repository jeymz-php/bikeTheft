<?php
session_start();
require 'db_helper.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['toggle_visibility'])) {
        $id = $_GET['toggle_visibility'];
        // First get current visibility status
        $stmt = $conn->prepare("SELECT is_visible FROM feedbacks WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $current = $result->fetch_assoc();
        
        // Toggle visibility
        $new_visibility = $current['is_visible'] ? 0 : 1;
        $stmt = $conn->prepare("UPDATE feedbacks SET is_visible = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_visibility, $id);
        $stmt->execute();
    } 
    elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $conn->prepare("DELETE FROM feedbacks WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    elseif (isset($_GET['generate_pdf'])) {
        // Generate PDF using your existing FPDF
        require_once('fpdf1860/fpdf.php');
        
        // Fetch all testimonials
        $testimonials = $conn->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
        
        // Create new PDF document
        $pdf = new FPDF();
        $pdf->AddPage('L'); // Landscape orientation for better fit
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'Bike Alert - User Testimonials Report',0,1,'C');
        $pdf->Ln(5);
        $pdf->SetFont('Arial','',10);
        
        // Set Manila timezone and get current date
        date_default_timezone_set('Asia/Manila');
        $pdf->SetFont('Arial','I',8);
        $pdf->Cell(0,5,'Generated on: '.date('F j, Y, g:i a'),0,1,'R');
        $pdf->Ln(5);
        $pdf->SetFont('Arial','',10);
        
        // Add headers
        $header = array('ID', 'Name', 'Email', 'Rating', 'Comments', 'Date', 'Status');
        $widths = array(10, 35, 45, 15, 70, 20, 15);
        
        $pdf->SetFillColor(200,220,255);
        for($i=0;$i<count($header);$i++) {
            $pdf->Cell($widths[$i],7,$header[$i],1,0,'C',true);
        }
        $pdf->Ln();
        
        // Add data
        $pdf->SetFillColor(255,255,255);
        while ($testimonial = $testimonials->fetch_assoc()) {
            $status = $testimonial['is_visible'] ? 'Visible' : 'Hidden';
            $rating = str_repeat('★', (int)$testimonial['satisfaction']);
            $comments = substr($testimonial['comments'], 0, 100); // Limit comment length
            
            $pdf->Cell($widths[0],6,$testimonial['id'],'LR',0,'C');
            $pdf->Cell($widths[1],6,$testimonial['first_name'].' '.$testimonial['last_name'],'LR',0,'L');
            $pdf->Cell($widths[2],6,$testimonial['email'],'LR',0,'L');
            $pdf->Cell($widths[3],6,$rating,'LR',0,'C');
            $pdf->Cell($widths[10],6,$comments,'LR',0,'L');
            $pdf->Cell($widths[5],6,date('M j, Y', strtotime($testimonial['created_at'])),'LR',0,'C');
            $pdf->Cell($widths[6],6,$status,'LR',0,'C');
            $pdf->Ln();
        }
        
        // Closing line
        $pdf->Cell(array_sum($widths),0,'','T');
        
        // Output PDF
        $pdf->Output('D', 'bike_alert_testimonials_'.date('Ymd_His').'.pdf');
        exit();
    }
}

// Fetch all testimonials
$testimonials = $conn->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings</title>
    <link rel="stylesheet" href="style/admin_edit_testimonials.css">
    <link rel="stylesheet" href="style/darkmode.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .settings-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .settings-option {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .settings-option:hover {
            transform: translateY(-5px);
        }
        .settings-option a {
            text-decoration: none;
            color: var(--text-color);
            font-size: 18px;
            font-weight: bold;
            display: block;
            height: 100%;
        }
        .settings-option i {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
        .export-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
            display: inline-flex;
            align-items: center;
        }
        .export-btn i {
            margin-right: 5px;
        }
        .export-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4><a href="index.php">Bike Alert</a></h4>
        <div class="dark-mode-toggle">
            <label class="switch">
                <input type="checkbox" id="darkModeToggle">
                <span class="slider round"></span>
            </label>
            <span>Dark Mode</span>
        </div>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="admin_accounts.php">👥 Accounts</a>
        <a href="admin_messages.php">📧 Contact Us</a>
        <a href="admin_summary_of_reports.php">📝 Reports</a>
        <a href="plans.php">📋 Plans</a>
        <a href="admin_settings.php">⚙ Settings</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <div class="testimonials-container">
        <div class="testimonials-header">
            <h1 class="testimonials-title">User Testimonials Management</h1>
            <div>
                <a href="admin_settings.php" class="back-button">← Back to Settings</a>
                <button class="export-btn" onclick="window.location.href='admin_edit_testimonials.php?generate_pdf=1'">
                    <i class="fas fa-file-pdf"></i> Export to PDF
                </button>
            </div>
        </div>

        <?php if ($testimonials->num_rows > 0): ?>
            <table class="testimonials-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Satisfaction</th>
                        <th>Comments</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($testimonial = $testimonials->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($testimonial['id']) ?></td>
                            <td><?= htmlspecialchars($testimonial['first_name']) ?> <?= htmlspecialchars($testimonial['last_name']) ?></td>
                            <td><?= htmlspecialchars($testimonial['email']) ?></td>
                            <td class="star-rating">
                                <span class="active"><?= str_repeat('⭐', (int)$testimonial['satisfaction']) ?></span>
                                <span class="inactive"><?= str_repeat('⭐', 5 - (int)$testimonial['satisfaction']) ?></span>
                            </td>
                            <td><?= nl2br(htmlspecialchars($testimonial['comments'])) ?></td>
                            <td><?= date('M j, Y', strtotime($testimonial['created_at'])) ?></td>
                            <td>
                                <span class="status-badge <?= $testimonial['is_visible'] ? 'status-visible' : 'status-hidden' ?>">
                                    <?= $testimonial['is_visible'] ? 'Visible' : 'Hidden' ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($testimonial['is_visible']): ?>
                                        <button class="action-btn btn-hide" onclick="window.location.href='admin_edit_testimonials.php?toggle_visibility=<?= $testimonial['id'] ?>'">
                                            <i class="fas fa-eye-slash"></i> Hide
                                        </button>
                                    <?php else: ?>
                                        <button class="action-btn btn-show" onclick="window.location.href='admin_edit_testimonials.php?toggle_visibility=<?= $testimonial['id'] ?>'">
                                            <i class="fas fa-eye"></i> Show
                                        </button>
                                    <?php endif; ?>
                                    <button class="action-btn btn-delete" onclick="if(confirm('Are you sure?')) window.location.href='admin_edit_testimonials.php?delete=<?= $testimonial['id'] ?>'">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="far fa-comment-dots"></i>
                <h3>No Testimonials Found</h3>
                <p>There are no user testimonials to display at this time.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Dark Mode Toggle
        const toggleSwitch = document.getElementById('darkModeToggle');
        const body = document.body;

        // Check Local Storage for Dark Mode Preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            toggleSwitch.checked = true;
        }

        toggleSwitch.addEventListener('change', () => {
            if (toggleSwitch.checked) {
                body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', 'disabled');
            }
        });
    </script>
</body>
</html>