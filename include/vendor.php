<?php
include_once('admin/include/function.php');

class Vendor {
    public $dab;

    public function __construct() {
        $this->dab = new sisdb(); 
    }

    public function register($name, $phone, $email,  $aadhar_card, $pancard, $password) {
        // Check if email already exists
        $existing = $this->dab->getSingleRow("SELECT * FROM vendor WHERE email = ?", [$email]);
        if ($existing) {
            return ["status" => false, "message" => "Email already exists."];
        }

        $hashedPassword = md5($password);
        $data = [
            "name" => $name,
            "phone" => $phone,
            "email" => $email,
            "aadhar_card" => $aadhar_card,
            "pancard" => $pancard,
            "password" => $hashedPassword,
            "status" => 'Pending'
        ];
    // print_r($data); exit();
        $id = $this->dab->createWithArray("vendor", $data, []);
        return $id ? ["status" => true, "id" => $id] : ["status" => false, "message" => "Registration failed."];
    }
    
    public function login($email, $password) {
        $user = $this->dab->getSingleRow("SELECT * FROM vendor WHERE email = ?", [$email]);

        if ($user) {
            $status = strtolower($user['status']);

            if ($status === 'pending') {
                return ["status" => false, "message" => "Your account is under review."];
            }
            else if ($status === 'inactive') {
                return ["status" => false, "message" => "Your account is deactivated."];
            }
            
            // Password check
            if (md5($password) === $user['password']) {
                $_SESSION['vloggedin'] = true;
                $_SESSION['vuname']   = $user['name'];
                $_SESSION['vid']      = $user['id'];
                $_SESSION['vpic']     = $user['profileimage'];
                $_SESSION['vkey']     = md5($user['password']);
            
                return ["status" => true];
            }
        }    
        return ["status" => false, "message" => "Invalid email or password."];
    }    

    public function isAuthenticated() {
        if (isset($_SESSION['vloggedin']) && $_SESSION['vloggedin'] === true) {
            $user = $this->dab->getSingleRow("SELECT name, password FROM vendor WHERE id = ?", [$_SESSION['vid']]);    
            if ($user && $_SESSION['vuname'] === $user['name'] && $_SESSION['vkey'] === md5($user['password'])) {
                return true;
            }
        }    
        return false;
    }  

    // 5️⃣ Change Password
    public function changePassword($id, $oldPassword, $newPassword) {
        $user = $this->dab->getSingleRow("SELECT * FROM vendor WHERE id = ?", [$id]);

        if ($user && md5($oldPassword) == $user['password']) {
            $hashedPassword = md5($newPassword);
            $updated = $this->dab->update("UPDATE `vendor` SET `password` = ? WHERE `vendor`.`id` = {$id}", [$hashedPassword]);

            return $updated ? ["status" => true] : ["status" => false, "message" => "Password update failed."];
        }

        return ["status" => false, "message" => "Old password is incorrect."];
    }

    // 6️⃣ Get Profile
    public function getProfile() {
        return $this->dab->getSingleRow("SELECT * FROM vendor WHERE id = ?", [$_SESSION['vid']]);
    }
}

// Folder setup
    $yearMonthPath = date("Y") . "/" . date("m");
    $uploadDir = COREPATH . "/image/upload/" . $yearMonthPath . "/";
    $uploadRelativePath = "image/upload/" . $yearMonthPath . "/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    // Handle file uploads
    // Helper function for upload
    function handle_upload($inputName, $uploadDir, $relativePath) {
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            return ''; // No new file uploaded
        }
    
        $file = $_FILES[$inputName];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid() . '.' . $ext;
        $targetPath = $uploadDir . $newName;
        $savePath = $relativePath . $newName;
    
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Generate the full URL
            $baseUrl = "https://www.thespingo.com/"; // Base URL
            return $baseUrl . $savePath; // Return full URL (https://www.thespingo.com/image/upload/2025/12/693fa9a577ca6.png)
        }
    
        return ''; // If file upload fails, return empty
    }


$vendor = new Vendor();
