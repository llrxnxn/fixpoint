<?php
session_start();
include '../header/landing_header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Diagnosis - FixPoint</title>
    <link rel="stylesheet" href="../style/self.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

    <div class="container">
        <main class="content">
            <header class="diagnosis-header">
                <h1>Self-Diagnosis</h1>
            </header>

            <section class="diagnosis-container">
                <div class="diagnosis-form">
                    <h2>Describe Your Issue</h2>
                    <form id="diagnosisForm">
                        <label for="appliance">Select Appliance:</label>
                        <select id="appliance" name="appliance" required>
                            <option value="">-- Select an Appliance --</option>
                            <option value="refrigerator">Refrigerator</option>
                            <option value="washing_machine">Washing Machine</option>
                            <option value="oven">Oven</option>
                            <option value="dishwasher">Dishwasher</option>
                            <option value="microwave">Microwave</option>
                            <option value="aircon">Aircon</option>
                            <option value="television">Television</option>
                            <option value="electric_fan">Electric Fan</option>
                        </select>
                        <br></br>
                        <label for="issue">Describe the Issue:</label>
                        <textarea id="issue" name="issue" placeholder="Example: My refrigerator is not cooling properly." required></textarea>

                        <button type="submit">Get Diagnosis</button>
                    </form>
                </div>

                <div class="diagnosis-result" id="diagnosisResult">
                    <h3>Diagnosis Result</h3>
                    <p id="resultText"></p>
                </div>
            </section>
        </main>
    </div>

    <footer class="footer">
        <p>&copy; 2025 FixPoint: Smart Appliance Repair. All Rights Reserved.</p>
    </footer>

    <script>
        document.getElementById('diagnosisForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const appliance = document.getElementById('appliance').value;
            let diagnosis = '';
            switch (appliance) {
                case 'refrigerator':
                    diagnosis = "Possible issues: faulty compressor, low refrigerant levels.";
                    break;
                case 'washing_machine':
                    diagnosis = "Possible issues: clogged drain pump, malfunctioning motor.";
                    break;
                case 'oven':
                    diagnosis = "Possible issues: broken heating element, faulty thermostat.";
                    break;
                case 'dishwasher':
                    diagnosis = "Possible issues: clogged filter, malfunctioning water inlet valve.";
                    break;
                case 'microwave':
                    diagnosis = "Possible issues: faulty magnetron, damaged door switch.";
                    break;
                case 'aircon':
                    diagnosis = "Possible issues: dirty air filter, refrigerant leak, faulty compressor.";
                    break;
                case 'television':
                    diagnosis = "Possible issues: power supply failure, backlight problem, damaged HDMI port.";
                    break;
                case 'electric_fan':
                    diagnosis = "Possible issues: worn-out capacitor, motor overheating, blade obstruction.";
                    break;
                default:
                    diagnosis = "Please select an appliance and describe the issue for a proper diagnosis.";
            }
            document.getElementById('resultText').textContent = diagnosis;
            document.getElementById('diagnosisResult').style.display = 'block';
        });
    </script>
</body>
</html>
