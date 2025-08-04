<?php
include 'db.php';
session_start();

$result = $conn->query("SELECT * FROM employees");

$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Employee Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <style>
        /* Background Image Styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url('background image.avif');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #fff;
            transition: background-color 0.5s ease;
        }

        /* Navigation bar styling */
        .navbar {
            background-color: rgba(0, 0, 0, 0.7);
        }

        .navbar a {
            color: white;
            transition: background-color 0.3s, transform 0.3s;
        }

        .navbar a:hover {
            background-color: #575757;
            transform: scale(1.05);
        }

        .container {
            margin: 20px auto;
            background-color: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        .alert {
            padding: 10px;
            margin-bottom: 20px;
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            color: black;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 10px;
            color: white !important;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:hover {
            background-color: #575757;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
            }

            .navbar a {
                margin: 5px 0;
            }

            .container {
                margin: 10px;
                padding: 15px;
            }
        }

        /* Custom Button Styles */
        .btn-custom {
            background-color: #007bff;
            color: white;
            transition: background-color 0.3s;
        }

        .btn-custom:hover {
            background-color: #0056b3;
        }

        /* Animation for buttons */
        .btn-animated {
            position: relative;
            overflow: hidden;
        }

        .btn-animated:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 300%;
            height: 300%;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            transition: transform 0 .5s ease;
            z-index: 0;
        }

        .btn-animated:hover:after {
            transform: translate(-50%, -50%) scale(1);
        }

        .btn-animated:hover {
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#">Bank Employee Management</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('home')">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('register')">Register Employee</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('viewEmployees')">View Employees</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('about')">About</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container">
    <!-- Alert Message -->
    <?php if ($message): ?>
        <div class="alert">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Home Section -->
    <div id="home" class="section active">
        <h1 class="text-center">Welcome to Bank Employee Management</h1>
        <p>Welcome to our bank where we are dedicated to providing you with exceptional banking services tailored to
            meet your financial needs. Our bank features a user-friendly online banking platform that allows you to
            manage your accounts anytime, anywhere, with ease and security. Enjoy a wide range of services, including
            competitive savings and checking accounts, personalized loan options, and investment solutions designed to
            help you achieve your financial goals. Our knowledgeable and friendly staff are always ready to assist you,
            whether in-person or through our dedicated customer support channels. With a commitment to innovation, we
            also offer mobile banking apps that provide convenient access to your finances on the go, along with
            advanced security measures to protect your information. Experience the difference with our bank and your
            trusted partner in financial success! At our bank we believe in empowering your financial journey with a
            blend of trust, innovation, and exceptional service. Whether you're an individual managing personal savings,
            a family planning for future milestones, or a business seeking growth, we have tailored solutions to meet
            your unique needs. Our comprehensive range of services includes competitive savings and checking accounts,
            flexible loan options, investment opportunities, and cutting-edge digital banking tools. With a seamless
            online platform and user-friendly mobile apps, you can access your accounts anytime, anywhere, with ease and
            security. Our team of experienced professionals is dedicated to providing personalized support, whether
            you're visiting us in person or reaching out through our 24/7 customer service channels. In our bank we
            prioritize your safety with advanced security measures, giving you peace of mind while you focus on
            achieving your goals. We’re more than a bank—we're your partner in building a secure financial future. Join
            us today and experience the difference of banking designed with your success in mind.</p>
    </div>

  <!-- Register Section -->
<div id="register" class="section">
    <h2 class="text-center">Register New Employee</h2>
    <form action="process.php" method="POST" onsubmit="return validateForm()">
        <input type="hidden" name="id" id="id"> <!-- This will hold the employee ID for updates -->
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" class="form-control" name="name" id="name" required>
        </div>
        <div class="form-group">
            <label for="Number">ID:</label>
            <input type="text" class="form-control" name="ID" id="Number" required maxlength="2" pattern="^\d{1,2}$" title="Please enter a valid ID (numeric and max 2 digits)">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="tel" class="form-control" name="phone" id="phone" pattern="^\d{10}$"
                title="Please enter a valid 10-digit phone number" required maxlength="10">
        </div>
        <div class="form-group">
            <label for="position">Position:</label>
            <input type="text" class="form-control" name="position" id="position" required>
        </div>
        <button type="submit" name="save" class="btn btn-custom btn-animated">Save</button>
    </form>
</div>

    <!-- View Employees Section -->
    <div id="viewEmployees" class="section">
        <h2 class="text-center">Employee List</h2>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['phone']; ?></td>
                            <td><?= $row['position']; ?></td>
                            <td>
                                <button class="btn btn-warning btn-animated"
                                    onclick="editEmployee(<?= htmlspecialchars(json_encode($row)); ?>)">Edit</button>
                                <a href="process.php?delete=<?= $row['id']; ?>" class="btn btn-danger btn-animated"
                                    onclick="return confirmDelete()">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No employees found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- About Section -->
    <div id="about" class="section">
        <h2 class="text-center">About</h2>
        <p>This system helps to manage bank employees by allowing you to register, view, and manage employee details.
            Manage your employees efficiently using this system. Bank employee management encompasses a comprehensive
            approach to recruiting, training, and retaining a skilled workforce within the banking sector. It begins
            with a thorough recruitment process that identifies the right candidates through job analysis, sourcing, and
            structured interviews. Once onboarded, employees undergo continuous training to enhance their skills in
            areas such as compliance, customer service, and technology. Performance management is crucial, involving
            regular evaluations and feedback to align individual goals with the bank's objectives, while recognition
            programs motivate high performers. Additionally, effective employee relations foster open communication and
            conflict resolution, contributing to a positive workplace culture. Compliance with regulatory standards and
            a commitment to diversity and inclusion further strengthen the bank's workforce. By leveraging technology
            and data analytics, banks can streamline HR processes and make informed decisions, ultimately ensuring a
            motivated and efficient team that drives organizational success.</p>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>
    // Validate form before submission
function validateForm() {
    const id = document.getElementById('Number').value;
    const idPattern = /^\d{1,2}$/; // Regex to match 1 or 2 digits

    if (!idPattern.test(id)) {
        swal("Error", "Please enter a valid ID (numeric and max 2 digits).", "error");
        return false;
    }
    return true;
}
    // Show a specific section based on the button clicked
    function showSection(sectionId) {
        const sections = document.querySelectorAll('.section');
        sections.forEach(section => {
            section.classList.remove('active');
        });

        const targetSection = document.getElementById(sectionId);
        targetSection.classList.add('active');
    }

    // Prefill form for editing employee details
    function editEmployee(employee) {
        document.getElementById('id').value = employee.id;
        document.getElementById('name').value = employee.name;
        document.getElementById('email').value = employee.email;
        document.getElementById('phone').value = employee.phone;
        document.getElementById('position').value = employee.position;

        // Switch to the register section and show the form
        showSection ('register');
    }

    // Confirm delete action
    function confirmDelete() {
        return confirm('Are you sure you want to delete this employee?');
    }

    // Validate form before submission
    function validateForm() {
        const id = document.getElementById('Number').value;
        if (isNaN(id) || id.length > 10) {
            swal("Error", "Please enter a valid ID (numeric and max 10 digits).", "error");
            return false;
        }
        return true;
    }

    // Show SweetAlert for success messages
    <?php if ($message): ?>
        swal("Success", "<?= htmlspecialchars($message); ?>", "success");
    <?php endif; ?>
</script>

</body>

</html>