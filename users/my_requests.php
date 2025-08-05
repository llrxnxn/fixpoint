<?php
session_start();
include("../header/header.php");
include("../includes/config.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT sr.*, s.img_url AS service_img, s.appliance_size, 
                 COALESCE(p.payment_status, 'Not Paid') AS payment_status, 
                 COALESCE(sr.schedule, 'Not Scheduled') AS schedule,
                 sa.technician_id
          FROM service_requests sr
          JOIN services s ON sr.services_id = s.services_id
          LEFT JOIN payments p ON sr.request_id = p.request_id
          LEFT JOIN service_assignments sa ON sr.request_id = sa.request_id
          WHERE sr.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

function calculatePrice($size, $service_type)
{
    $price = 0;

    switch ($size) {
        case "Small":
            $price = ($service_type === "Cleaning") ? 500 : 800;
            break;
        case "Medium":
            $price = ($service_type === "Cleaning") ? 1000 : 1500;
            break;
        case "Large":
            $price = ($service_type === "Cleaning") ? 1500 : 2000;
            break;
        default:
            $price = 0; // Unknown size
    }

    return $price;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Service Requests</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .request-card {
            max-width: 700px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 20px auto;
            padding: 15px;
        }

        .request-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid #ddd;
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

        /* Chat Body */
        #chat-body {
            display: none;
            flex-direction: column;
            height: 300px;
        }

        /* Chat Messages */
        #chat-messages {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            background: #f9f9f9;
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

        /* Message Styles */
        .message {
            margin-bottom: 10px;
            padding: 8px 12px;
            border-radius: 10px;
            max-width: 80%;
            word-wrap: break-word;
        }

        .sender {
            background-color: #e3f2fd;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }

        .receiver {
            background-color: #f1f1f1;
            margin-right: auto;
            border-bottom-left-radius: 0;
        }

        #technician-selector {
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
        }

        #technician-select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="text-center">My Service Requests</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="row">
                <?php while ($row = $result->fetch_assoc()):
                    $total_price = calculatePrice($row['appliance_size'], $row['service_type']);
                    $is_paid = ($row['payment_status'] === 'Completed');
                ?>
                    <div class="col-md-6">
                        <div class="card request-card">
                            <img src="uploads/<?php echo htmlspecialchars($row['service_img']); ?>"
                                alt="<?php echo htmlspecialchars($row['appliances']); ?>" class="request-img">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['appliances']); ?>
                                    (<?php echo htmlspecialchars($row['service_type']); ?>)
                                </h5>
                                <p><strong>Description:</strong> <?php echo htmlspecialchars($row['description']); ?></p>
                                <p><strong>Size:</strong> <?php echo htmlspecialchars($row['appliance_size']); ?></p>
                                <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                                <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['contact_number']); ?></p>
                                <p><strong>Status:</strong>
                                    <span class="badge bg-<?php echo $is_paid ? 'success' : 'warning'; ?>">
                                        <?php echo $is_paid ? 'Paid' : 'Pending'; ?>
                                    </span>
                                </p>
                                <p><strong>Schedule:</strong> <span class="text-info"><?php echo htmlspecialchars($row['schedule']); ?></span></p>
                                <p><strong>Total Price:</strong> <span class="text-success">₱<?php echo number_format($total_price, 2); ?></span></p>

                                <?php if (!$is_paid): ?>
                                    <form method="post" action="process_payment.php">
                                        <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                                        <input type="hidden" name="amount" value="<?php echo $total_price; ?>">
                                        <button type="submit" class="btn btn-success">Pay Now</button>
                                    </form>
                                <?php else: ?>
                                    <p class="text-center text-success"><strong>Payment Completed</strong></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-center">You haven't requested any services yet.</p>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="home.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>

    <!-- Chat Widget -->
    <!-- Chat Widget -->
    <div id="chat-widget">
        <!-- Chat Header -->
        <div id="chat-header" onclick="toggleChat()">
            <span>Chat with Technicians</span>
            <a id="view-full-chat" href="#" onclick="event.stopPropagation();">View Full Chat</a>
            <span id="chat-toggle-icon">▼</span>
        </div>

        <!-- Chat Body -->
        <div id="chat-body">
            <!-- Technician Selection -->
            <div id="technician-selector" class="p-2">
                <select id="technician-select" class="form-select mb-2">
                    <option value="">Select a technician...</option>
                </select>
                <div id="chat-technician-info"></div>
            </div>

            <div id="chat-messages"></div>
            <div id="chat-input-container">
                <input type="text" id="chat-input" placeholder="Type a message..." disabled>
                <button id="chat-send-btn" onclick="sendMessage()" disabled>Send</button>
            </div>
        </div>
    </div>

    <script>
        let isChatOpen = false;
        let currentRequestId = null;
        let currentTechnicianId = null;
        let currentTechnicianName = null;
        let messageInterval = null;

        // Load technicians when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadTechnicians();
            document.getElementById('chat-widget').style.display = 'block';
        });

        function loadTechnicians() {
            console.log('Loading technicians for user ID:', <?php echo $user_id; ?>);
            $.ajax({
                url: '../includes/get_assigned_technicians.php',
                type: 'GET',
                data: {
                    user_id: <?php echo $user_id; ?>
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Technician response:', response);
                    if (response.status === 'success') {
                        const techSelect = document.getElementById('technician-select');
                        techSelect.innerHTML = '<option value="">Select a technician...</option>';

                        if (response.technicians && response.technicians.length > 0) {
                            response.technicians.forEach(tech => {
                                const option = document.createElement('option');
                                option.value = JSON.stringify({
                                    technician_id: tech.technician_id,
                                    request_id: tech.request_id
                                });
                                option.textContent = `${tech.name} - Request #${tech.request_id}`;
                                techSelect.appendChild(option);
                            });
                        } else {
                            console.log('No technicians assigned to your requests');
                            document.getElementById('chat-messages').innerHTML = '<div class="text-center p-3">No technicians are currently assigned to your requests</div>';
                        }

                        // Add change event listener
                        techSelect.addEventListener('change', function() {
                            if (this.value) {
                                const selected = JSON.parse(this.value);
                                openChat(selected.request_id, selected.technician_id);
                            } else {
                                // Disable chat when no technician is selected
                                document.getElementById('chat-input').disabled = true;
                                document.getElementById('chat-send-btn').disabled = true;
                                document.getElementById('chat-messages').innerHTML = '<div class="text-center p-3">Select a technician to start chatting</div>';
                            }
                        });
                    } else {
                        console.error('Error loading technicians:', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error loading technicians:', error);
                    console.error('Response:', xhr.responseText);
                }
            });
        }

        function openChat(requestId, technicianId) {
            currentRequestId = requestId;
            currentTechnicianId = technicianId;

            // Enable chat input
            document.getElementById('chat-input').disabled = false;
            document.getElementById('chat-send-btn').disabled = false;

            // Update the "View Full Chat" link
            document.getElementById('view-full-chat').href = `chat.php?request_id=${requestId}&technician_id=${technicianId}`;

            // Get technician name and fetch messages
            fetchTechnicianInfo(technicianId);
            fetchMessages();

            // Open chat body if it's not already open
            if (!isChatOpen) {
                toggleChat();
            }

            // Set up interval to fetch messages
            if (messageInterval) {
                clearInterval(messageInterval);
            }
            messageInterval = setInterval(fetchMessages, 5000);
        }

        // Get technician information
        function fetchTechnicianInfo(technicianId) {
            $.ajax({
                url: '../includes/get_technician_info.php',
                type: 'GET',
                data: {
                    technician_id: technicianId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        currentTechnicianName = response.technician.name;

                        // Display technician info
                        const techInfo = document.getElementById('chat-technician-info');
                        techInfo.innerHTML = `<div class="tech-info">
                        <strong>Technician:</strong> ${currentTechnicianName}
                    </div>`;
                    }
                },
                error: function() {
                    console.error('Error fetching technician information');
                }
            });
        }

        // Toggle Chat Widget
        function toggleChat() {
            const chatBody = document.getElementById('chat-body');
            const chatToggleIcon = document.getElementById('chat-toggle-icon');

            if (isChatOpen) {
                chatBody.style.display = 'none';
                chatToggleIcon.textContent = '▼';
            } else {
                chatBody.style.display = 'flex';
                chatToggleIcon.textContent = '▲';

                // Scroll to bottom of messages
                const chatMessages = document.getElementById('chat-messages');
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            isChatOpen = !isChatOpen;
        }

        function sendMessage() {
            const messageInput = document.getElementById('chat-input');
            const message = messageInput.value.trim();

            if (message && currentRequestId && currentTechnicianId) {
                console.log('Sending message to technician:', currentTechnicianId);
                // Send message via AJAX
                $.ajax({
                    url: '../includes/send_message.php',
                    type: 'POST',
                    data: {
                        request_id: currentRequestId,
                        sender_id: <?= $user_id ?>,
                        receiver_id: currentTechnicianId,
                        message: message
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Send message response:', response);
                        if (response.status === 'success') {
                            messageInput.value = ''; // Clear input
                            fetchMessages(); // Refresh messages
                        } else {
                            alert('Failed to send message: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error sending message:', error);
                        console.error('Response:', xhr.responseText);
                    }
                });
            }
        }

        function fetchMessages() {
            if (currentRequestId) {
                console.log('Fetching messages for request:', currentRequestId);
                $.ajax({
                    url: '../includes/get_messages.php',
                    type: 'GET',
                    data: {
                        request_id: currentRequestId
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Messages response:', response);
                        if (response.status === 'success') {
                            const chatMessages = document.getElementById('chat-messages');
                            chatMessages.innerHTML = ''; // Clear previous messages

                            if (response.messages.length === 0) {
                                chatMessages.innerHTML = '<div class="text-center p-3">No messages yet</div>';
                                return;
                            }

                            response.messages.forEach(message => {
                                // Check if the message is from the user or technician
                                const messageClass = message.sender_id == <?php echo $user_id; ?> ? 'sender' : 'receiver';
                                const senderName = message.sender_id == <?php echo $user_id; ?> ? 'You' : currentTechnicianName || 'Technician';

                                // Format timestamp
                                const messageDate = new Date(message.sent_at);
                                const formattedTime = messageDate.toLocaleTimeString([], {
                                    hour: '2-digit',
                                    minute: '2-digit'
                                });

                                chatMessages.innerHTML += `
                            <div class="message ${messageClass}">
                                <div class="message-header">
                                    <strong>${senderName}</strong>
                                    <span class="message-time">${formattedTime}</span>
                                </div>
                                <div class="message-content">${message.message}</div>
                            </div>`;
                            });

                            // Auto-scroll to bottom
                            chatMessages.scrollTop = chatMessages.scrollHeight;
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching messages:', error);
                        console.error('Response:', xhr.responseText);
                    }
                });
            }
        }

        // Handle Enter key in chat input
        document.getElementById('chat-input').addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                sendMessage();
            }
        });
    </script>
</body>

</html>