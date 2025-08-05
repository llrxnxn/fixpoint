<?php
session_start();
include '../includes/config.php'; // Database connection

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    $_SESSION['error_message'] = "Access Denied! You must be an technician to access this page.";
    header("Location: ../users/login.php"); // Redirect to login if not admin
    exit();
}

// Ensure the technician is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validate request_id
if (!isset($_GET['request_id'])) {
    die("Request ID is missing.");
}

$request_id = $_GET['request_id']; // Get request ID from URL
$user_id = $_SESSION['user_id']; // Current user ID

// Get technician ID from the user_id
$stmt = $conn->prepare("SELECT technician_id FROM technicians WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tech_result = $stmt->get_result();

if ($tech_result->num_rows === 0) {
    die("Unauthorized access: Not a registered technician.");
}

$tech_row = $tech_result->fetch_assoc();
$technician_id = $tech_row['technician_id'];

// Fetch customer details for this request
$stmt = $conn->prepare("
    SELECT sr.user_id, u.name, sr.appliances, sr.service_type, sr.description, sr.location
    FROM service_requests sr
    JOIN users u ON sr.user_id = u.user_id
    WHERE sr.request_id = ?
");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid request ID.");
}

$request = $result->fetch_assoc();
$customer_id = $request['user_id'];
$customer_name = $request['name'];

// Fetch existing messages
$stmt = $conn->prepare("
    SELECT * FROM messages 
    WHERE request_id = ? 
    ORDER BY sent_at ASC
");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$messages_result = $stmt->get_result();
$has_messages = $messages_result->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with Customer | FixPoint</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
        }
        
        body {
            background-color: #f4f7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
            padding: 15px 20px;
        }
        
        .chat-container {
            display: flex;
            flex-direction: column;
            height: 80vh;
            max-height: 700px;
        }
        
        .request-details {
            background-color: var(--light-gray);
            padding: 10px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        #chat-box {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background-color: white;
        }
        
        .chat-input {
            padding: 15px;
            background-color: var(--light-gray);
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
        }
        
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 75%;
            position: relative;
            word-wrap: break-word;
        }
        
        .message-time {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 5px;
        }
        
        .message.sender {
            align-self: flex-end;
            background-color: var(--primary-color);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 5px;
        }
        
        .message.receiver {
            align-self: flex-start;
            background-color: #e9ecef;
            color: var(--dark-gray);
            margin-right: auto;
            border-bottom-left-radius: 5px;
        }
        
        #message-input {
            border-radius: 30px;
            padding-right: 50px;
            resize: none;
            overflow: hidden;
        }
        
        #send-button {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            position: absolute;
            right: 25px;
            bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .back-button {
            margin-right: 10px;
        }
        
        .chat-messages {
            display: flex;
            flex-direction: column;
        }
        
        .customer-info {
            font-weight: 500;
        }
        
        .request-label {
            font-weight: 600;
            color: var(--dark-gray);
        }
        
        .no-messages {
            text-align: center;
            color: #6c757d;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <a href="technician_dashboard.php" class="back-button text-white">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h5 class="mb-0">Chat with <?php echo htmlspecialchars($customer_name); ?></h5>
                    <small>Request #<?php echo $request_id; ?></small>
                </div>
            </div>
            
            <div class="chat-container">
                <div class="request-details p-3">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><span class="request-label">Appliance:</span> <?php echo htmlspecialchars($request['appliances']); ?></p>
                            <p class="mb-1"><span class="request-label">Service:</span> <?php echo htmlspecialchars($request['service_type']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><span class="request-label">Location:</span> <?php echo htmlspecialchars($request['location']); ?></p>
                            <p class="mb-1"><span class="request-label">Description:</span> <?php echo htmlspecialchars($request['description']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div id="chat-box" class="chat-messages">
                    <?php if (!$has_messages): ?>
                    <div class="no-messages" id="no-messages-indicator">
                        <i class="far fa-comments fa-3x mb-3"></i>
                        <p>No messages yet. Start the conversation!</p>
                    </div>
                    <?php else: ?>
                        <?php 
                        while ($message = $messages_result->fetch_assoc()) {
                            $messageClass = ($message['sender_id'] == $user_id) ? 'sender' : 'receiver';
                            $messageTime = date('g:i A', strtotime($message['sent_at']));
                        ?>
                            <div class="message <?php echo $messageClass; ?>">
                                <?php echo htmlspecialchars($message['message']); ?>
                                <div class="message-time"><?php echo $messageTime; ?></div>
                            </div>
                        <?php } ?>
                    <?php endif; ?>
                </div>
                
                <div class="chat-input position-relative">
                    <textarea id="message-input" class="form-control" placeholder="Type your message..." rows="2"></textarea>
                    <button id="send-button" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        const requestId = <?php echo $request_id; ?>;
        const technicianId = <?php echo $technician_id; ?>;
        const userId = <?php echo $user_id; ?>;
        const customerId = <?php echo $customer_id; ?>;
        let lastMessageId = <?php 
            // Get the ID of the last message, if any
            $last_id_query = $conn->query("SELECT MAX(message_id) as last_id FROM messages WHERE request_id = $request_id");
            $last_id_result = $last_id_query->fetch_assoc();
            echo ($last_id_result['last_id']) ? $last_id_result['last_id'] : 0;
        ?>;

        // Function to format timestamp
        function formatTime(dateString) {
            const date = new Date(dateString);
            let hours = date.getHours();
            let minutes = date.getMinutes();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            
            return hours + ':' + minutes + ' ' + ampm;
        }

        // Function to load messages
        function loadMessages() {
            $.ajax({
                url: '../includes/get_messages.php',
                type: 'GET',
                dataType: 'json',
                data: { 
                    request_id: requestId,
                    last_message_id: lastMessageId
                },
                success: function(response) {
                    if (response.status === 'success' && response.messages && response.messages.length > 0) {
                        $('#no-messages-indicator').hide();
                        
                        response.messages.forEach(message => {
                            if (parseInt(message.message_id) > lastMessageId) {
                                lastMessageId = parseInt(message.message_id);
                                
                                const messageClass = parseInt(message.sender_id) === userId ? 'sender' : 'receiver';
                                const messageTime = formatTime(message.sent_at);
                                
                                $('#chat-box').append(`
                                    <div class="message ${messageClass}">
                                        ${message.message}
                                        <div class="message-time">${messageTime}</div>
                                    </div>
                                `);
                            }
                        });
                        
                        // Auto-scroll to bottom
                        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading messages:', error);
                    console.log(xhr.responseText);
                }
            });
        }

        // Auto-resize textarea
        function autoResize() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        }

        // Send message
        function sendMessage() {
            const message = $('#message-input').val().trim();
            if (message) {
                $.ajax({
                    url: '../includes/send_message.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        request_id: requestId,
                        sender_id: userId,
                        receiver_id: customerId,
                        message: message
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            // Add the message to the chat immediately
                            const currentTime = formatTime(new Date());
                            $('#chat-box').append(`
                                <div class="message sender">
                                    ${message}
                                    <div class="message-time">${currentTime}</div>
                                </div>
                            `);
                            
                            // Update lastMessageId if provided in response
                            if (response.message_id) {
                                lastMessageId = parseInt(response.message_id);
                            }
                            
                            // Hide the "no messages" indicator
                            $('#no-messages-indicator').hide();
                            
                            // Clear input and reset height
                            $('#message-input').val('');
                            $('#message-input').css('height', 'auto');
                            
                            // Auto-scroll to bottom
                            $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                        } else {
                            alert('Failed to send message: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error sending message:', error);
                        console.log(xhr.responseText);
                        alert('Error sending message. Please try again.');
                    }
                });
            }
        }

        // Event listeners
        $(document).ready(function() {
            // Scroll to bottom of chat box initially
            $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
            
            // Load new messages every 3 seconds
            setInterval(loadMessages, 3000);
            
            // Auto-resize textarea
            $('#message-input').on('input', autoResize);
            
            // Send on button click
            $('#send-button').click(sendMessage);
            
            // Send on Enter key (but allow Shift+Enter for new line)
            $('#message-input').keydown(function(e) {
                if (e.keyCode === 13 && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
        });
    </script>
</body>
</html>