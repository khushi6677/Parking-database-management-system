<?php
// Database connection
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if ($conn->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Query data
$query = "SELECT ID,ParkingNumber, VehicleCategory, VehicleCompanyname, RegistrationNumber,OwnerName,OwnerContactNumber,InTime,OutTime,ParkingCharge FROM tblvehicle";
$result = $con->query($query);

if ($result->num_rows > 0) {
    // Set headers to download file as Excel
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Vehicle Details.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Output column headers
    echo "ID\tParking Number\tVehicle Category\tVehicle Companyname\tRegistration Number\tOwner Name\tOwner Contact Number\tIn Time\tOut Time\tParking Charge\n";

    // Output rows
    while ($row = $result->fetch_assoc()) {
        echo $row['ID'] . "\t" .
             $row['ParkingNumber'] . "\t" .
             $row['VehicleCategory'] . "\t" .
             $row['VehicleCompanyname'] . "\t" .
             $row['RegistrationNumber'] . "\t" .
              $row['OwnerName'] . "\t" .
               $row['OwnerContactNumber'] . "\t" .
                $row['InTime'] . "\t" .
                 $row['OutTime'] . "\t" .                
             $row['ParkingCharge'] . "\n";
    }
    exit;
} else {
    echo "No records found.";
}
$conn->close();
?>
