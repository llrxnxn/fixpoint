<?php
session_start();
include("../header/header.php");
include("../includes/config.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

if (!isset($_GET['request_id'])) {
    echo "<script>alert('Invalid request ID'); window.location.href='my_requests.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$request_id = (int)$_GET['request_id'];

// Verify that the request belongs to the user
$requestQuery = "SELECT sr.*, s.appliances, sa.technician_id, t.name AS technician_name 
                FROM service_requests sr
                JOIN services s ON sr.services_id = s.services_id
                LEFT JOIN service_assignments sa ON sr.request_id = sa.request_id
                LEFT JOIN technicians t ON sa.technician_id = t.technician_id
                WHERE sr.request_id = ? AND sr.user_id = ?";
$stmt = $conn->prepare($requestQuery);
$stmt->bind_param("ii", $request_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Invalid request ID'); window.location.href='my_requests.php';</script>";
    exit();
}

$request = $result->fetch_assoc();
$technician_id = $request['technician_id'];
$technician_name = $request['technician_name'] ?? 'Technician';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with Technician</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .chat-header {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-body {
            height: 400px;
            overflow-y: auto;
            padding: 20px;
            background-color: #f8f9fa;
            border-left: 1px solid #dee2e6;
            border-right: 1px solid #dee2e6;
        }

        .chat-footer {
            padding: 10px;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0 0 10px 10px;
            display: flex;
        }

        .chat-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            margin-right: 10px;
        }

        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 10px;
            max-width: 70%;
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

        .message-time {
            font-size: 0.7rem;
            color: #6c757d;
            margin-top: 5px;
            text-align: right;
        }

        .service-info {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="chat-container">
            <div class="service-info">
                <h5>Service Request: <?php echo htmlspecialchars($request['appliances']); ?> (<?php echo htmlspecialchars($request['service_type']); ?>)</h5>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($request['status']); ?></p>
                <p><strong>Technician:</strong> <?php echo htmlspecialchars($technician_name); ?></p>
            </div>

            <div class="chat-header">
                <h4>Chat with <?php echo htmlspecialchars($technician_name); ?></h4>
                <a href="my_requests.php" class="btn btn-light btn-sm">Back to Requests</a>
            </div>

            <div class="chat-body" id="chat-messages">
                <!-- Messages will be loaded here -->
                <div class="text-center text-muted" id="loading-message">
                    <small>Loading messages...</small>
                </div>
            </div>

            <div class="chat-footer">
                <input type="text" class="chat-input" id="message-input" placeholder="Type a message...">
                <button class="btn btn-primary" id="send-button">Send</button>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const requestId = <?php echo $request_id; ?>;
            const userId = <?php echo $user_id; ?>;
            const technicianId = <?php echo $technician_id ?? 0; ?>;
            let lastMessageId = 0;

            // Load messages
            function loadMessages() {
                $.ajax({
                    url: '../includes/get_messages.php',
                    type: 'GET',
                    data: { request_id: requestId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#loading-message').hide();
                            const chatMessages = $('#chat-messages');
                            
                            // Clear previous messages only on first load
                            if (lastMessageId === 0) {
                                chatMessages.html('');
                            }
                            
                            if (response.messages.length === 0) {
                                chatMessages.html('<div class="text-center text-muted"><small>No messages yet</small></div>');
                                return;
                            }

                            let newMessages = false;
                            
                            response.messages.forEach(message => {
                                // Only add new messages
                                if (parseInt(message.message_id) > lastMessageId) {
                                    const messageClass = message.sender_id == userId ? 'sender' : 'receiver';
                                    const senderName = message.sender_id == userId ? 'You' : '<?php echo htmlspecialchars($technician_name); ?>';
                                    const messageTime = new Date(message.sent_at).toLocaleString();
                                    
                                    chatMessages.append(`
                                        <div class="message ${messageClass}">
                                            <strong>${senderName}</strong>
                                            <div>${message.message}</div>
                                            <div class="message-time">${messageTime}</div>
                                        </div>
                                    `);
                                    
                                    lastMessageId = parseInt(message.message_id);
                                    newMessages = true;
                                }
                            });
                            
                            // Scroll to bottom if new messages were added
                            if (newMessages) {
                                chatMessages.scrollTop(chatMessages[0].scrollHeight);
                            }
                        }
                    },
                    error: function() {
                        $('#loading-message').text('Error loading messages. Please try again.');
                    }
                });
            }

            // Send message
            function sendMessage() {
                const messageInput = $('#message-input');
                const message = messageInput.val().trim();

                if (message && technicianId) {
                    // Disable input and button while sending
                    messageInput.prop('disabled', true);
                    $('#send-button').prop('disabled', true);

                    $.ajax({
                        url: '../includes/send_message.php',
                        type: 'POST',
                        data: {
                            request_id: requestId,
                            sender_id: userId,
                            receiver_id: technicianId,
                            message: message
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                messageInput.val(''); // Clear input
                                loadMessages(); // Refresh messages
                            } else {
                                alert('Failed to send message: ' + response.message);
                            }
                            
                            // Re-enable input and button
                            messageInput.prop('disabled', false);
                            $('#send-button').prop('disabled', false);
                            messageInput.focus();
                        },
                        error: function() {
                            alert('Error sending message');
                            
                            // Re-enable input and button
                            messageInput.prop('disabled', false);
                            $('#send-button').prop('disabled', false);
                            messageInput.focus();
                        }
                    });
                }
            }

            // Event listeners
            $('#send-button').on('click', sendMessage);
            
            $('#message-input').on('keypress', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    sendMessage();
                }
            });

            // Initial load
            loadMessages();
            
            // Refresh messages every 5 seconds
            setInterval(loadMessages, 5000);
        });
    </script>
</body>

</html>