<?php
session_start();
require_once 'db_helper.php';

// Display success message
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}

// Display error message
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
// Redirect if not logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Fetch user details if logged in
$user_details = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT full_name, email, phone_number FROM ba_users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_details = $result->fetch_assoc();
    $stmt->close();
}

// Fetch plans based on role and search input
$plans = getAllPlans($search);
$page_title = ($user_role === 'admin') ? "Plans Management" : "Subscription Plans";

// Fetch all plans securely
function getAllPlans($search = "") {
    global $conn;
    $sql = "SELECT id, name, amount, image, features, info FROM ba_plans";

    if (!empty($search)) {
        $sql .= " WHERE name LIKE ?";
        $stmt = $conn->prepare($sql);
        $search_param = "%" . $search . "%";
        $stmt->bind_param("s", $search_param);
    } else {
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $plans = [];
    while ($row = $result->fetch_assoc()) {
        $plans[] = $row;
    }

    $stmt->close(); // Close the prepared statement
    return $plans;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style/plans.css">
    <link rel="stylesheet" href="style/darkmode.css">
</head>
<body>
<div class="hamburger" onclick="toggleSidebar()">
  <span></span>
  <span></span>
  <span></span>
</div>
<div class="overlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar">
    <h4><a href="index.php" style="text-decoration: none; color: inherit;">Bike Alert</a></h4>
    <div class="dark-mode-toggle">
        <label class="switch">
            <input type="checkbox" id="darkModeToggle">
            <span class="slider round"></span>
        </label>
        <span>Dark Mode</span>
    </div>
    <a href="<?php echo ($user_role === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">📊 Dashboard</a>
    <a href="<?php echo ($user_role === 'admin') ? 'admin_accounts.php' : 'user_profile.php'; ?>">
    <?php echo ($user_role === 'admin') ? '👥 Accounts' : '👤 My Account'; ?></a>
    <?php if ($user_role === 'admin'): ?>
        <a href="admin_payment_lists.php">📃 Payments</a>
    <?php endif; ?>
    <?php if ($user_role === 'admin'): ?>
        <a href="admin_messages.php">📧 Contact Us</a>
    <?php endif; ?>
    <?php if ($user_role === 'admin'): ?>
        <a href="admin_summary_of_reports.php">📝 Reports</a>
    <?php endif; ?>
    <a href="plans.php">📋 Plans</a>
    <?php if ($user_role === 'admin'): ?>
        <a href="admin_settings.php">⚙ Settings</a>
    <?php endif; ?>

    <!-- Display Controls link only for users -->
    <?php if ($user_role === 'user'): ?>
        <a href="controls.php">⚙️ Controls</a>
    <?php endif; ?>

    <a href="logout.php" class="text-danger">🚪 Logout</a>
</div>

<!-- Main Content -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="header-bar">
                    <h3 class="fw-bold m-0"><?php echo $page_title; ?></h3>

                    <div class="d-flex align-items-center">
                        <!-- Add Plan Button (Admin Only) -->
                        <?php if ($user_role === 'admin'): ?>
                            <button class="btn btn-success" onclick="openAddPlanModal()">Add Plan</button>
                        <?php endif; ?>
                    </div>
                </div>

    <div class="plans-grid">
      <?php if (!empty($plans)): ?>
          <?php foreach ($plans as $plan): ?>
              <div class="plan">
                  <div class="inner">
                      <span class="pricing">
                          <span>
                              ₱<?php echo htmlspecialchars($plan['amount']); ?> <small>/ m</small>
                          </span>
                      </span>
                      <p class="title"><?php echo htmlspecialchars($plan['name']); ?></p>
                      <p class="info"><?php echo htmlspecialchars($plan['info']); ?></p>
                      <ul class="features">
                          <?php
                          $features = explode("\n", $plan['features']);
                          foreach ($features as $feature): ?>
                              <li>
                                  <span class="icon">
                                      <svg height="24" width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M0 0h24v24H0z" fill="none"></path>
                                          <path fill="currentColor" d="M10 15.172l9.192-9.193 1.415 1.414L10 18l-6.364-6.364 1.414-1.414z"></path>
                                      </svg>
                                  </span>
                                  <span><?php echo htmlspecialchars(trim($feature)); ?></span>
                              </li>
                          <?php endforeach; ?>
                      </ul>
                      <div class="action">
                        <a class="button" href="javascript:void(0)"
                       onclick="openPaymentModal(
                           '<?php echo htmlspecialchars($plan['name'], ENT_QUOTES); ?>',
                           '<?php echo htmlspecialchars($plan['amount'], ENT_QUOTES); ?>'
                       )">
                       Choose plan
                    </a>

      <!-- Edit Plan Button (Admin Only) -->
      <?php if ($user_role === 'admin'): ?>
          <button class="btn btn-warning btn-sm"
              onclick="openEditPlanModal(
                  '<?php echo htmlspecialchars($plan['id'], ENT_QUOTES); ?>',
                  '<?php echo htmlspecialchars($plan['name'], ENT_QUOTES); ?>',
                  '<?php echo htmlspecialchars($plan['amount'], ENT_QUOTES); ?>',
                  `<?php echo htmlspecialchars($plan['features'], ENT_QUOTES); ?>`,
                  `<?php echo htmlspecialchars($plan['info'], ENT_QUOTES); ?>`)">
                  ✏️</button>

          <!-- Delete Plan Button -->
          <form action="delete_plans.php" method="POST" style="display:inline;">
              <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
              <button type="submit" name="delete_plan" class="btn btn-danger btn-sm"
                  onclick="return confirm('Are you sure you want to delete this plan?');">
                  ❌</button>
          </form>
      <?php endif; ?>
  </div>

                  </div>
              </div>
          <?php endforeach; ?>
      <?php else: ?>
          <p>No plans found.</p>
      <?php endif; ?>
  </div>

<!-- Add Plan Modal -->
<div id="addPlanModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Add New Plan</h2>
        <form id="addPlanForm" method="POST" action="process_plans.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Plan Name:</label>
                <input type="text" class="form-control" name="name" placeholder="Enter plan name" required>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" class="form-control" name="price" step="0.01" placeholder="Enter price" required>
            </div>
            <div class="form-group">
                <label for="info">Plan Description:</label>
                <textarea class="form-control" name="info" rows="3" placeholder="Describe the plan" required></textarea>
            </div>
            <div class="form-group">
                <label for="image">Plan Image:</label>
                <input type="file" class="form-control" name="image" accept="image/*" required>
            </div>
            <div class="form-group">
                <label for="features">Features (One per line):</label>
                <textarea class="form-control" name="features" rows="5" placeholder="List features here" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Add Plan</button>
        </form>
    </div>
</div>

<!-- Edit Plan Modal -->
<div id="editPlanModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Edit Plan</h2>
        <form id="editPlanForm" method="POST" action="process_plans.php" enctype="multipart/form-data">
            <input type="hidden" name="plan_id" id="plan_id">
            <div class="form-group">
                <label for="edit_name">Plan Name:</label>
                <input type="text" class="form-control" name="name" id="edit_name" placeholder="Enter plan name" required>
            </div>
            <div class="form-group">
                <label for="edit_price">Price:</label>
                <input type="number" class="form-control" name="price" id="edit_price" step="0.01" placeholder="Enter price" required>
            </div>
            <div class="form-group">
                <label for="edit_info">Plan Description:</label>
                <textarea class="form-control" name="info" id="edit_info" rows="3" placeholder="Describe the plan" required></textarea>
            </div>
            <div class="form-group">
                <label for="image">Plan Image:</label>
                <input type="file" class="form-control" name="image" accept="image/*">
            </div>
            <div class="form-group">
                <label for="edit_features">Features (One per line):</label>
                <textarea class="form-control" name="features" id="edit_features" rows="5" placeholder="List features here" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Update Plan</button>
        </form>
    </div>
</div>
<!-- Payment Modal -->
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Payment Details</h2>
        <form id="paymentForm" method="POST" action="process_payment.php">
            <!-- Hidden field for PayPal transaction ID (fallback) -->
            <input type="hidden" name="paypal_transaction_id" id="paypalTransactionId">
            <!-- User Details -->
            <div class="form-group">
                <label for="user_name">Full Name:</label>
                <input type="text" class="form-control" name="user_name" id="user_name"
                       value="<?php echo isset($user_details['full_name']) ? htmlspecialchars($user_details['full_name']) : ''; ?>"
                       required>
            </div>
            <div class="form-group">
                <label for="user_email">Email:</label>
                <input type="email" class="form-control" name="user_email" id="user_email"
                       value="<?php echo isset($user_details['email']) ? htmlspecialchars($user_details['email']) : ''; ?>"
                       required>
            </div>
            <div class="form-group">
                <label for="user_contact">Contact Number:</label>
                <input type="tel" class="form-control" name="user_contact" id="user_contact"
                       value="<?php echo isset($user_details['phone_number']) ? htmlspecialchars($user_details['phone_number']) : ''; ?>"
                       required>
            </div>
            <!-- <div class="form-group">
                <label for="user_address">Address:</label>
                <input type="text" class="form-control" name="user_address" id="user_address"
                       value="<?php echo isset($user_details['address']) ? htmlspecialchars($user_details['address']) : ''; ?>"
                       required>
            </div> -->

            <!-- Chosen Plan Details -->
            <div class="form-group">
                <label>Chosen Plan:</label>
                <p id="chosen_plan_name" class="fw-bold"></p>
                <p id="chosen_plan_price" class="fw-bold"></p>
            </div>
            <div id="paypal-button-container"></div>
        </form>
    </div>
</div>

<script src="https://www.paypal.com/sdk/js?client-id=AcAqmV-Wul7z2R_e1nso3zwtu4Xhvq8pSH1eag0TCfceBJX2K_2xKJtEWnDFdKL7sFNxrIPTRPHmDwe8&currency=PHP"></script>
<!-- Add this script section right before the closing </body> tag -->
<script>
// Modal Handling Functions
function openAddPlanModal() {
    document.getElementById("addPlanModal").style.display = "block";
}

function openEditPlanModal(id, name, price, features, info) {
    document.getElementById("plan_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_price").value = price;
    document.getElementById("edit_features").value = features;
    document.getElementById("edit_info").value = info;
    document.getElementById("editPlanModal").style.display = "block";
}

function closeModal() {
    document.getElementById("addPlanModal").style.display = "none";
    document.getElementById("editPlanModal").style.display = "none";
    document.getElementById("paymentModal").style.display = "none";
}

// Event listener for closing modals when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains("modal")) {
        closeModal();
    }
};

// Initialize modals on page load
document.addEventListener("DOMContentLoaded", function() {
    // Close all modals initially
    closeModal();

    // Dark Mode Toggle
    const toggleSwitch = document.getElementById('darkModeToggle');
    const body = document.body;

    if (localStorage.getItem('darkMode') === 'enabled') {
        body.classList.add('dark-mode');
        toggleSwitch.checked = true;
    }

    toggleSwitch.addEventListener('change', function() {
        if (this.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    });
});


// PayPal Button Handling
let currentPlanName = '';
let currentPlanPrice = 0;

function initializePayPalButton(planPrice) {
    if (window.paypalButtons) {
        window.paypalButtons.close();
    }

    window.paypalButtons = paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: planPrice.toString(),
                        currency_code: "PHP"
                    },
                    description: currentPlanName
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                const paypal_transaction_id = details.purchase_units[0].payments.captures[0].id;

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'process_payment.php';

                const fields = {
                    'plan_name': currentPlanName,
                    'amount': currentPlanPrice,
                    'paypal_transaction_id': paypal_transaction_id
                };

                for (const [name, value] of Object.entries(fields)) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    input.value = value;
                    form.appendChild(input);
                }

                document.body.appendChild(form);
                form.submit();
            });
        },
        onError: function(err) {
            alert("Payment failed. Please try again.");
            console.error("PayPal error:", err);
        }
    }).render("#paypal-button-container");
}

function openPaymentModal(planName, planPrice) {
    currentPlanName = planName;
    currentPlanPrice = planPrice;

    document.getElementById("chosen_plan_name").textContent = "Plan: " + planName;
    document.getElementById("chosen_plan_price").textContent = "Price: ₱" + planPrice;

    initializePayPalButton(planPrice);
    document.getElementById("paymentModal").style.display = "block";
}

function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('open');
    document.querySelector('.overlay').classList.toggle('active');
  }

</script>
</body>
</html>
