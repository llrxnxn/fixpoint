
<?php
include("../includes/config.php");
include '../header/tech_header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    $_SESSION['error_message'] = "Access Denied! You must be an technician to access this page.";
    header("Location: ../users/login.php"); // Redirect to login if not admin
    exit();
}

// ✅ Fetch user role & technician ID
$user_id = $_SESSION['user_id'];
$sql = "SELECT u.role, u.name, t.technician_id 
        FROM users u 
        LEFT JOIN technicians t ON u.user_id = t.user_id 
        WHERE u.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($role, $name, $technician_id);
$stmt->fetch();
$stmt->close();

// ✅ Fetch all technicians for dropdown navigation
$technicians = [];
$sql = "SELECT technician_id, name FROM technicians";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $technicians[] = $row;
}

// ✅ Determine selected technician (default to logged-in technician)
$selected_technician_id = $_GET['technician_id'] ?? $technician_id;

// ✅ Fetch assigned service requests for the selected technician
$sql = "SELECT sr.request_id, sr.appliances, sr.service_type, sr.description, sr.location, sr.contact_number, sr.schedule, sa.status 
        FROM service_requests sr
        JOIN service_assignments sa ON sr.request_id = sa.request_id
        WHERE sa.technician_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selected_technician_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// ✅ Fetch customers with assigned service requests for the logged-in technician
$sql = "SELECT DISTINCT u.user_id, u.name 
        FROM service_requests sr
        JOIN users u ON sr.user_id = u.user_id
        JOIN service_assignments sa ON sr.request_id = sa.request_id
        WHERE sa.technician_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selected_technician_id);
$stmt->execute();
$customers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// ✅ Set the request_id for the chat widget
$request_id = $_GET['request_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
           body {
            background-color: #e3f2fd; /* Light Blue */
        font-family: 'Arial', sans-serif;
        color: #333;
    }

    .dashboard-container {
        background: #fff;
        max-width: 900px;
        margin: 50px auto;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #ffdd57; /* Light yellow */
        border-color: #ffdd57;
        color: #333;
    }

    .btn-primary:hover {
        background-color: #ffd43b;
        border-color: #ffd43b;
    }

    .btn-info {
        background-color: #a3cef1; /* Soft blue */
        border-color: #a3cef1;
        color: #333;
    }

    .btn-info:hover {
        background-color: #8bbbe4;
        border-color: #8bbbe4;
    }

    .table-dark {
        background-color: #ffebcd; /* Light peach */
        color: #333;
    }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .btn-status {
            width: 120px;
        }

        /* Chat Widget Container */
        #chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 300px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: none;
            /* Hidden by default */
            z-index: 1000;
        }

        /* Chat Header */
        #chat-header {
            background: #007bff;
            color: #fff;
            padding: 10px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* View Full Chat Link */
        #view-full-chat {
            color: #fff;
            text-decoration: none;
            margin-right: 10px;
            font-size: 12px;
        }

        #view-full-chat:hover {
            text-decoration: underline;
        }

        /* Customer List */
        #customer-list {
            max-height: 200px;
            overflow-y: auto;
            padding: 10px;
            background: #f9f9f9;
        }

        .customer {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #ddd;
        }

        .customer:hover {
            background: #e9e9e9;
        }

        /* Chat Body */
        #chat-body {
            display: none;
            /* Hidden by default */
            flex-direction: column;
            height: 300px;
        }

        /* Chat Header (Customer Name) */
        #chat-header-customer {
            background: #007bff;
            color: #fff;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Chat Messages */
        #chat-messages {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            background: #f9f9f9;
        }

        /* Message Styling */
        .message {
            margin-bottom: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            max-width: 80%;
            word-wrap: break-word;
        }

        .message.sender {
            background-color: #e3f2fd;
            margin-left: auto;
            text-align: right;
        }

        .message.receiver {
            background-color: #f1f1f1;
            margin-right: auto;
        }

        /* Chat Input Container */
        #chat-input-container {
            display: flex;
            border-top: 1px solid #ddd;
        }

        /* Chat Input */
        #chat-input {
            flex: 1;
            padding: 10px;
            border: none;
            outline: none;
        }

        /* Chat Send Button */
        #chat-send-btn {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
        }

        /* Chat Toggle Icon */
        #chat-toggle-icon {
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="dashboard-container">
        <h3 class="text-center">Welcome, <?= htmlspecialchars($name) ?></h3>

        <!-- ✅ Display error/success messages -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger text-center">
                <?= $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success text-center">
                <?= $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <!-- ✅ Technician Navigation Dropdown -->
        <form method="GET" class="mb-3 text-center">
            <label for="technician_id" class="form-label">View Technician:</label>
            <select name="technician_id" id="technician_id" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
                <?php foreach ($technicians as $tech): ?>
                    <option value="<?= $tech['technician_id'] ?>" <?= $selected_technician_id == $tech['technician_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tech['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <p class="text-center text-muted">Here are the assigned service requests.</p>

        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Appliance</th>
                        <th>Service Type</th>
                        <th>Description</th>
                        <th>Location</th>
                        <th>Contact</th>
                        <th>Schedule</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['appliances']) ?></td>
                            <td><?= htmlspecialchars($row['service_type']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td><?= htmlspecialchars($row['contact_number']) ?></td>
                            <td><?= htmlspecialchars($row['schedule'] ? date('Y-m-d H:i', strtotime($row['schedule'])) : 'Not scheduled') ?></td>
                            <td>
                            <form method="post" action="update_status.php">
                                <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
                                
                                <select name="status" class="form-select btn-status" <?= ($row['status'] === 'Completed') ? 'disabled' : '' ?>>
                                    <option value="Pending" <?= ($row['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="In Progress" <?= ($row['status'] === 'In Progress') ? 'selected' : '' ?>>In Progress</option>
                                    <option value="Completed" <?= ($row['status'] === 'Completed') ? 'selected' : '' ?>>Completed</option>
                                </select>

                                <?php if ($row['status'] !== 'Completed') : ?>
                                    <button type="submit" class="btn btn-primary btn-sm mt-1">Update</button>
                                <?php else : ?>
                                    <p class="text-success mt-1">Status: Completed</p>
                                <?php endif; ?>
                            </form>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-muted">No assigned service requests.</p>
        <?php endif; ?>
    </div>

    <!-- Chat Widget -->
    <div id="chat-widget">
        <!-- Chat Header -->
        <div id="chat-header" onclick="toggleChat()">
            <span>Chat with Customers</span>
            <span>
                <a href="chat.php?request_id=<?= $request_id ?>" id="view-full-chat" target="_blank">View Full Chat</a>
                <span id="chat-toggle-icon">▼</span>
            </span>
        </div>

        <!-- Customer List -->
        <div id="customer-list">
            <?php if (!empty($customers)): ?>
                <?php foreach ($customers as $customer): ?>
                    <?php
                    // Fetch the request_id for this customer
                    $stmt = $conn->prepare("SELECT request_id FROM service_requests WHERE user_id = ? AND request_id IN (SELECT request_id FROM service_assignments WHERE technician_id = ?)");
                    $stmt->bind_param("ii", $customer['user_id'], $selected_technician_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $request = $result->fetch_assoc();
                    $request_id = $request['request_id'] ?? null;
                    ?>
                    <div class="customer" onclick="openChat(<?= $customer['user_id'] ?>, '<?= htmlspecialchars($customer['name']) ?>', <?= $request_id ?>)">
                        <?= htmlspecialchars($customer['name']) ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-muted">No customers found.</div>
            <?php endif; ?>
        </div>

        <!-- Chat Body -->
        <div id="chat-body">
            <div id="chat-header-customer">
                <span id="chat-customer-name"></span>
                <button onclick="closeChat()">×</button>
            </div>
            <div id="chat-messages"></div>
            <div id="chat-input-container">
                <input type="text" id="chat-input" placeholder="Type a message...">
                <button id="chat-send-btn" onclick="sendMessage()">Send</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chat Widget Script -->
    <script>
        let isChatOpen = false;
        let currentCustomerId = null;
        let currentCustomerName = null;
        let currentRequestId = null; // Track the request_id for the selected customer

        // Toggle Chat Widget
        function toggleChat() {
            const customerList = document.getElementById('customer-list');
            const chatBody = document.getElementById('chat-body');
            const chatWidget = document.getElementById('chat-widget');
            const chatToggleIcon = document.getElementById('chat-toggle-icon');

            if (isChatOpen) {
                if (currentCustomerId) {
                    // If customer chat is open, close it and show customer list
                    chatBody.style.display = 'none';
                    customerList.style.display = 'block';
                } else {
                    // If widget is open but no customer selected, close widget
                    chatWidget.style.display = 'none';
                }
                chatToggleIcon.textContent = '▼';
            } else {
                // Open chat widget and show customer list
                chatWidget.style.display = 'block';
                customerList.style.display = 'block';
                if (currentCustomerId) {
                    chatBody.style.display = 'flex';
                    customerList.style.display = 'none';
                }
                chatToggleIcon.textContent = '▲';
            }

            isChatOpen = !isChatOpen;
        }

        // Open Chat with a Customer
        function openChat(customerId, customerName, requestId) {
            if (!requestId) {
                alert('No active request found for this customer.');
                return;
            }
            
            currentCustomerId = customerId;
            currentCustomerName = customerName;
            currentRequestId = requestId;

            // Update chat header
            document.getElementById('chat-customer-name').textContent = customerName;

            // Update "View Full Chat" link with the correct request_id
            document.getElementById('view-full-chat').href = `chat.php?request_id=${requestId}`;

            // Hide customer list and show chat body
            document.getElementById('customer-list').style.display = 'none';
            document.getElementById('chat-body').style.display = 'flex';

            // Fetch messages for this customer
            fetchMessages();
        }

        // Close Chat
        function closeChat() {
            currentCustomerId = null;
            currentCustomerName = null;
            currentRequestId = null;

            // Hide chat body and show customer list
            document.getElementById('chat-body').style.display = 'none';
            document.getElementById('customer-list').style.display = 'block';
        }

        // Send Message
        function sendMessage() {
            const messageInput = document.getElementById('chat-input');
            const message = messageInput.value.trim();

            if (message && currentCustomerId && currentRequestId) {
                // Send message via AJAX
                $.ajax({
                    url: '../includes/send_message.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        request_id: currentRequestId,
                        sender_id: <?= $user_id ?>, // Use the logged-in user ID
                        receiver_id: currentCustomerId,
                        message: message
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            messageInput.value = ''; // Clear input
                            fetchMessages(); // Refresh messages
                        } else {
                            console.error('Failed to send message:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Ajax error:', status, error);
                    }
                });
            }
        }

        // Handle Enter key press in chat input
        document.getElementById('chat-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Fetch Messages
        function fetchMessages() {
            if (currentRequestId) {
                // Fetch messages via AJAX
                $.ajax({
                    url: '../includes/get_messages.php',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        request_id: currentRequestId,
                        user_id: <?= $user_id ?> // Pass the current user ID
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            const chatMessages = document.getElementById('chat-messages');
                            chatMessages.innerHTML = ''; // Clear previous messages

                            response.messages.forEach(message => {
                                const messageClass = message.sender_id == <?= $user_id ?> ? 'sender' : 'receiver';
                                
                                // Format timestamp
                                let timeDisplay = '';
                                if (message.sent_at) {
                                    const messageDate = new Date(message.sent_at);
                                    timeDisplay = messageDate.toLocaleTimeString([], {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    });
                                } else if (message.formatted_time) {
                                    timeDisplay = message.formatted_time;
                                }
                                
                                const messageElement = document.createElement('div');
                                messageElement.className = `message ${messageClass}`;
                                messageElement.innerHTML = `
                                    <div class="message-header">
                                        <strong>${message.sender_id == <?= $user_id ?> ? 'You' : currentCustomerName}</strong>
                                        <span class="message-time">${timeDisplay}</span>
                                    </div>
                                    <div class="message-content">${message.message}</div>
                                `;
                                chatMessages.appendChild(messageElement);
                            });

                            // Auto-scroll to bottom
                            chatMessages.scrollTop = chatMessages.scrollHeight;
                        } else {
                            console.error('Failed to fetch messages:', response.message);
                            document.getElementById('chat-messages').innerHTML = '<div class="text-center text-muted">No messages found or error loading messages.</div>';
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Ajax error:', status, error);
                        document.getElementById('chat-messages').innerHTML = '<div class="text-center text-muted">Error loading messages. Please try again.</div>';
                    }
                });
            }
        }

        // Open Full Chat Page
        document.getElementById('view-full-chat').addEventListener('click', function(event) {
            if (!currentRequestId) {
                alert('Please select a customer to chat with.');
                event.preventDefault(); // Prevent the link from opening
            }
        });

        // Show chat widget when the page loads
        document.getElementById('chat-widget').style.display = 'block';

        // Set up refresh interval for messages
        let messageRefreshInterval;
        function startMessageRefresh() {
            if (currentRequestId) {
                messageRefreshInterval = setInterval(fetchMessages, 10000); // Refresh every 10 seconds
            }
        }

        function stopMessageRefresh() {
            clearInterval(messageRefreshInterval);
        }

        // Start message refreshing when a chat is opened
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible' && currentRequestId) {
                fetchMessages();
                startMessageRefresh();
            } else {
                stopMessageRefresh();
            }
        });
    </script>
</body>

</html>