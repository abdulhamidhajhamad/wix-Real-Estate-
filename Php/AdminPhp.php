
<?php

if(isset($_POST['location']) and isset($_POST['city']) and isset($_POST['price']) and isset($_POST['beds']) and isset($_POST['Baths']) and isset($_POST['level']) and isset($_POST['sqft']) and isset($_POST['img_path']) and isset($_POST['Type'])){
    $location=$_POST['location'];
    $city=$_POST['city'];
    $price=$_POST['price'];
    $beds=$_POST['beds'];
    $Baths=$_POST['Baths'];
    $level=$_POST['level'];
    $sqft=$_POST['sqft'];
    $img_path=$_POST['img_path'];
    $Type=$_POST['Type'];
    try {
        $db=new mysqli("localhost","root","","real_estate");
        if ($db->connect_error) {
            throw new Exception("Connection failed: " . $db->connect_error);
        }
        $stmt = $db->prepare("INSERT INTO properties (Location_Name, City, price, beds, Baths, level, sqft, img, Type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Bind parameters to the statement
        $stmt->bind_param("ssiiiiiss", $location, $city, $price, $beds, $Baths, $level, $sqft, $img_path, $Type);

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

};
?>
