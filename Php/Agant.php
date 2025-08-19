<?php
if(isset($_POST['name']) && isset($_POST['Email']) && isset($_POST['Phone_Number']) && isset($_POST['img_path'])){
    $name = $_POST['name'];
    $Email = $_POST['Email'];
    $Phone_Number = $_POST['Phone_Number'];
    $img_path = $_POST['img_path'];
    try {
        $db = new mysqli("localhost", "root", "", "real_estate");
        if ($db->connect_error) {
            throw new Exception("Connection failed: " . $db->connect_error);
        }
        $stmt = $db->prepare("INSERT INTO `agents` (`Agents_Name`, `Email`, `Phone_Number`, `img`) VALUES (?, ?, ?, ?)");

        // Bind parameters to the statement
        $stmt->bind_param("ssis", $name, $Email, $Phone_Number, $img_path);

        // Execute the statement
        $res = $stmt->execute();
        if ($res) {
            echo "Done";
        } else {
            echo "Insert valid data";
        }
        $stmt->close();
        $db->close();
    } catch (Exception $e) {
        // Print the exception message
        echo "Error: " . $e->getMessage();
    }
}
?>
