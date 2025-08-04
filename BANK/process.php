<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $id = $_POST['id'];
    $name = $_POST['name'];
    $employeeID = $_POST['ID'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];

    if (!empty($id)) {
        // Update existing employee
        $stmt = $conn->prepare("UPDATE employees SET name=?, ID=?, email=?, phone=?, position=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $employeeID, $email, $phone, $position, $id);
        $stmt->execute();
        $_SESSION['message'] = "Employee updated successfully!";
    } else {
        // Insert new employee
        $stmt = $conn->prepare("INSERT INTO employees (name, ID, email, phone, position) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $employeeID, $email, $phone, $position);
        $stmt->execute();
        $_SESSION['message'] = "Employee registered successfully!";
    }

    $stmt->close();
    header("Location: index.php"); // Redirect back to the main page
    exit();
}

// Handle delete action
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $_SESSION['message'] = "Employee deleted successfully!";
    $stmt->close();
    header("Location: index.php");
    exit();
}
?>