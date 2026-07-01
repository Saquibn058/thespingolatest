<?php
class sis {
    public $dab;
    private $user ;
    private $host;
    private $pass ;
    private $db;
    private $seid;
    private $CONN;
    private $actions = array();
    private $filters = array();
    private $shortcodes = array();

    public function __construct()
    {
        global $se_id;
        $this->user = DBUSER;
        $this->host = DBHOST;
        $this->pass = DBPASS;
        $this->db   = DBNAME;
        $this->seid = $se_id;
        $this->dab   = new sisdb();
    }
    public function dump($var,$die=false){
		// if($die){die();}
	}
    public function error_msg( $msg = '' ) {
        $error_msgMsg = 'error :: '.'<b>'.$msg.'</b>';
        return $error_msgMsg;
    }
    public function dbconnect() {
        $this->CONN = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->CONN->connect_error) {
            $this->error_msg("Failed to connect to MySQL: " . $this->CONN->connect_error);
        }
    }
    public function close() {
        // Close the database connection when it's no longer needed
        if ($this->CONN) {
            $this->CONN->close();
        }
    }
    
    public function sis_query_dir(string $query = "") {
        $conn = $this->CONN;
        $result = $conn->query($query);
        return $result;
    }
    
    public function sis_query(string $query = "", array $params = [], string $types = "") {
        if (empty($query) || empty($this->CONN)) {
            return false;
        }
    
        // Prepare the SQL statement
        $stmt = $this->CONN->prepare($query);
        if (!$stmt) {
            $this->error_msg("Failed to prepare query: " . $this->CONN->error);
            return false;
        }
    
        // Bind parameters if provided
        if (!empty($params)) {
            $types = $types ?: str_repeat('s', count($params)); // Default to string types
            $stmt->bind_param($types, ...$params);
        }
    
        // Execute the prepared statement
        if (!$stmt->execute()) {
            $this->error_msg("Execution failed: " . $stmt->error);
            return false;
        }
    
        // Get the result set
        $stmt->store_result();

        // Check if the query is expected to return rows
        if ($stmt->num_rows > 0) {
            // Bind result variables
            $meta = $stmt->result_metadata();
            $row = [];
            while ($field = $meta->fetch_field()) {
                $row[$field->name] = null;
                $bindArray[] = &$row[$field->name];
            }
            call_user_func_array([$stmt, 'bind_result'], $bindArray);
        
            // Fetch the data
            $stmt->fetch(); // Fetch only one row
            $meta->free();
            return $row; // Return the single row
        } else {
            // If the query doesn't return a result set (e.g., INSERT, UPDATE, DELETE)
            return $stmt->affected_rows;
        }
    }
    
    public function sis_query_update(string $query = "") {
        if (empty($query) || empty($this->CONN)) {
            return false;
        }
    
        $conn = $this->CONN;
        $result = $conn->query($query);
        // $this->close();
    }

    function sis_query_args( $query = "" )   {    
        if(empty($query))
        {
            return false;
        }
        if(empty($this->CONN))
        {
            return false;
        }
        $conn = $this->CONN;
        $result = $conn->query($query);
        if ($result !== false && $result->num_rows > 0) {
            return $result;
        } else {
            return '0';
        }
        // $conn->close();
    }
    
    // Add an action hook with priority
    public function add_action($hook, $callback, $priority = 10) {
        if (!isset($this->actions[$hook])) {
            $this->actions[$hook] = array();
        }
        $this->actions[$hook][] = array(
            'callback' => $callback,
            'priority' => $priority
        );
    }

    // Trigger an action hook with priority
    public function do_action($hook, $args = array()) {
        if (isset($this->actions[$hook])) {
            // Sort actions by priority
            usort($this->actions[$hook], function($a, $b) {
                return $a['priority'] - $b['priority'];
            });

            foreach ($this->actions[$hook] as $action) {
                call_user_func_array($action['callback'], $args);
            }
        }
    }

    // Add a filter hook with priority
    public function add_filter($hook, $callback, $priority = 10) {
        if (!isset($this->filters[$hook])) {
            $this->filters[$hook] = array();
        }
        $this->filters[$hook][] = array(
            'callback' => $callback,
            'priority' => $priority
        );
    }

    // Apply filters to a value with priority
    public function apply_filters($hook, $value, $args = array()) {
        if (isset($this->filters[$hook])) {
            // Sort filters by priority
            usort($this->filters[$hook], function($a, $b) {
                return $a['priority'] - $b['priority'];
            });

            foreach ($this->filters[$hook] as $filter) {
                $value = call_user_func_array($filter['callback'], array_merge(array($value), $args));
            }
        }

        return $value;
    }
    
    public function addShortcode($shortcode, $handler) {
        $this->shortcodes[$shortcode] = $handler;
    }

    public function parseContent($content) {
        foreach ($this->shortcodes as $shortcode => $handler) {
            $pattern = "/\[{$shortcode}\]/";
            $content = preg_replace_callback($pattern, function ($match) use ($handler) {
                $atts = array();
                return call_user_func($handler, $atts);
            }, $content);
        }
        return $content;
    }
        
    public function send_mail( $to, $subject, $message ) {
        if( !empty($to) && !empty($subject) && !empty($message) ) {            
            include_once(COREPATH.'/mail.php');
        } else {
            return 'Error';
        }
    }
    public function Get_time() { 
        $time = array('00:00' => '12:00 AM', '00:30' => '12:30 AM', '01:00' => '1:00 AM', '01:30' => '1:30 AM', '02:00' => '2:00 AM', '02:30' => '2:30 AM', '03:00' => '3:00 AM', '03:30' => '3:30 AM', '04:00' => '4:00 AM', '04:30' => '4:30 AM', '05:00' => '5:00 AM', '05:30' => '5:30 AM', '06:00' => '6:00 AM', '06:30' => '6:30 AM', '07:00' => '7:00 AM', '07:30' => '7:30 AM', '08:00' => '8:00 AM', '08:30' => '8:30 AM', '09:00' => '9:00 AM', '09:30' => '9:30 AM', '10:00' => '10:00 AM', '10:30' => '10:30 AM', '11:00' => '11:00 AM', '11:30' => '11:30 AM', '12:00' => '12:00 PM', '12:30' => '12:30 PM', '13:00' => '1:00 PM', '13:30' => '1:30 PM', '14:00' => '2:00 PM', '14:30' => '2:30 PM', '15:00' => '3:00 PM', '15:30' => '3:30 PM', '16:00' => '4:00 PM', '16:30' => '4:30 PM', '17:00' => '5:00 PM', '17:30' => '5:30 PM', '18:00' => '6:00 PM', '18:30' => '6:30 PM', '19:00' => '7:00 PM', '19:30' => '7:30 PM', '20:00' => '8:00 PM', '20:30' => '8:30 PM', '21:00' => '9:00 PM', '21:30' => '9:30 PM', '22:00' => '10:00 PM', '22:30' => '10:30 PM', '23:00' => '11:00 PM', '23:30' => '11:30 PM'); 
        return $time;
    }

    public function sis_get_booktime() {
        $booktime = array( '12_hour' => '12 Hour', 'daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly');
        return $booktime;
    }
    
    public function sis_get_country() {
        $country = array('Afghanistan', 'Albania', 'Algeria', 'Andorra', 'Angola', 'Antigua and Barbuda', 'Argentina', 'Armenia', 'Australia', 'Austria', 'Azerbaijan', 'Bahamas', 'Bahrain', 'Bangladesh', 'Barbados', 'Belarus', 'Belgium', 'Belize', 'Benin', 'Bhutan', 'Bolivia', 'Bosnia and Herzegovina', 'Botswana', 'Brazil', 'Brunei', 'Bulgaria', 'Burkina Faso', 'Burundi', 'C�1�70�1�70te d,Ivoire', 'Cabo Verde', 'Cambodia', 'Cameroon', 'Canada', 'Central African Republic', 'Chad', 'Chile', 'China', 'Colombia', 'Comoros', 'Congo (Congo-Brazzaville)', 'Costa Rica', 'Croatia', 'Cuba', 'Cyprus', 'Czechia (Czech Republic)', 'Democratic Republic of the Congo', 'Denmark', 'Djibouti', 'Dominica', 'Dominican Republic', 'Ecuador', 'Egypt', 'El Salvador', 'Equatorial Guinea', 'Eritrea', 'Estonia', 'Eswatini (fmr. "Swaziland")', 'Ethiopia', 'Fiji', 'Finland', 'France', 'Gabon', 'Gambia', 'Georgia', 'Germany', 'Ghana', 'Greece', 'Grenada', 'Guatemala', 'Guinea', 'Guinea-Bissau', 'Guyana', 'Haiti', 'Holy See', 'Honduras', 'Hungary', 'Iceland', 'India', 'Indonesia', 'Iran', 'Iraq', 'Ireland', 'Israel', 'Italy', 'Jamaica', 'Japan', 'Jordan', 'Kazakhstan', 'Kenya', 'Kiribati', 'Kuwait', 'Kyrgyzstan', 'Laos', 'Latvia', 'Lebanon', 'Lesotho', 'Liberia', 'Libya', 'Liechtenstein', 'Lithuania', 'Luxembourg', 'Madagascar', 'Malawi', 'Malaysia', 'Maldives', 'Mali', 'Malta', 'Marshall Islands', 'Mauritania', 'Mauritius', 'Mexico', 'Micronesia', 'Moldova', 'Monaco', 'Mongolia', 'Montenegro', 'Morocco', 'Mozambique', 'Myanmar (formerly Burma)', 'Namibia', 'Nauru', 'Nepal', 'Netherlands', 'New Zealand', 'Nicaragua', 'Niger', 'Nigeria', 'North Korea', 'North Macedonia', 'Norway', 'Oman', 'Pakistan', 'Palau', 'Palestine State', 'Panama', 'Papua New Guinea', 'Paraguay', 'Peru', 'Philippines', 'Poland', 'Portugal', 'Qatar', 'Romania', 'Russia', 'Rwanda', 'Saint Kitts and Nevis', 'Saint Lucia', 'Saint Vincent and the Grenadines', 'Samoa', 'San Marino', 'Sao Tome and Principe', 'Saudi Arabia', 'Senegal', 'Serbia', 'Seychelles', 'Sierra Leone', 'Singapore', 'Slovakia', 'Slovenia', 'Solomon Islands', 'Somalia', 'South Africa', 'South Korea', 'South Sudan', 'Spain', 'Sri Lanka', 'Sudan', 'Suriname', 'Sweden', 'Switzerland', 'Syria', 'Tajikistan', 'Tanzania', 'Thailand', 'Timor-Leste', 'Togo', 'Tonga', 'Trinidad and Tobago', 'Tunisia', 'Turkey', 'Turkmenistan', 'Tuvalu', 'Uganda', 'Ukraine', 'United Arab Emirates', 'United Kingdom', 'United States of America', 'Uruguay', 'Uzbekistan', 'Vanuatu', 'Venezuela', 'Vietnam', 'Yemen', 'Zambia', 'Zimbabwe');
        return $country;
    }
    
    public function sis_get_state() {
        $state = array( 'Andhra Pradesh' => 'Andhra Pradesh', 'Arunachal Pradesh' => 'Arunachal Pradesh', 'Assam' => 'Assam', 'Bihar' => 'Bihar', 'Chhattisgarh' => 'Chhattisgarh', 'Goa' => 'Goa', 'Gujarat' => 'Gujarat', 'Haryana' => 'Haryana', 'Himachal Pradesh' => 'Himachal Pradesh', 'Jammu and Kashmir' => 'Jammu and Kashmir', 'Jharkhand' => 'Jharkhand', 'Karnataka' => 'Karnataka', 'Kerala' => 'Kerala', 'Madhya Pradesh' => 'Madhya Pradesh', 'Maharashtra' => 'Maharashtra', 'Manipur' => 'Manipur', 'Meghalaya' => 'Meghalaya', 'Mizoram' => 'Mizoram', 'Nagaland' => 'Nagaland', 'Orissa' => 'Orissa', 'Punjab' => 'Punjab', 'Rajasthan' => 'Rajasthan', 'Sikkim' => 'Sikkim', 'Tamil Nadu' => 'Tamil Nadu', 'Tripura' => 'Tripura', 'Uttarakhand' => 'Uttarakhand', 'Uttar Pradesh' => 'Uttar Pradesh', 'West Bengal' => 'West Bengal', 'Andaman and Nicobar Islands' => 'Andaman and Nicobar Islands', 'Chandigarh' => 'Chandigarh', 'Dadra and Nagar Haveli' => 'Dadra and Nagar Haveli', 'Daman and Diu' => 'Daman and Diu', 'Delhi' => 'Delhi', 'Lakshadweep' => 'Lakshadweep', 'Pondicherry' => 'Pondicherry' );
        return $state;
    }
    
    public function selected( $key, $value, $echo = true ) {
        if( $key == $value ) {
            if($echo == true) {
                echo "selected";
            } else {
                return "selected";
            }
        }
    }
    
    public function checked( $key, $value, $echo = true ) {
        if( $key == $value ) {
            if($echo == true) {
                echo "checked";
            } else {
                return "checked";
            }
        }
    }
    
    public function mselected( $key, $value ) {
        foreach($key as $cosm) {
            if( $cosm == $value ) {
                echo "selected";
            }
        }
    }
    
    function get_client_ip() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
    function sis_authentication( $user, $pass, $type )   { 
    	$password = md5($pass); 
    	if($type == 'admin') {
            $chck =  $this->sis_query_args("SELECT id, username, email, password FROM $type WHERE username='$user' AND password='$password'");
        	if (!$chck == 0) { 
        	    $keyip = $this-> get_client_ip();
                $rowx = mysqli_fetch_array($chck);
                $_SESSION['aloggedin'] = TRUE;
        		$_SESSION['auname'] = $rowx['username'];
        		$_SESSION['akey'] = md5($rowx['password']);
        		$_SESSION['akey2'] = md5($keyip);
        		$_SESSION['aid'] = $rowx['id'];
        		header('location: dashboard.php');
        		exit(); 
        	} else {
        	    return 'Login credentials are invailid';
        	}
    	} else {
            $chck =  $this->sis_query_args("SELECT id, name, email, password FROM $type WHERE email='$user' AND password='$password'");
        	if (!$chck == 0) {  
        	    $keyip = $this-> get_client_ip();
                $rowx = mysqli_fetch_array($chck);
                $_SESSION['uloggedin'] = TRUE;
        		$_SESSION['uuname'] = $rowx['username'];
        		$_SESSION['ukey'] = $rowx['email'];
        		$_SESSION['ukey2'] = md5($keyip);
        		$_SESSION['uid'] = md5($rowx['password']);
        		header('location: registration');
        		exit();
    	    }else {
        	    return 'Login credentials are invailid';
        	}
    	} 
    } 
    function sis_check_adminauth( )   { 
        if(isset($_SESSION['aloggedin'])) {
            $chck =  $this->sis_query_args("SELECT md5(password) as pass, username FROM admin WHERE id=".$_SESSION['aid']);
            if (!$chck == 0) { 
    	        $keyip = $this->get_client_ip();
                $rowx = mysqli_fetch_array($chck);
                if( $rowx['pass'] == $_SESSION['akey'] && $rowx['username'] == $_SESSION['auname'] ) {
                    return 'success';
                } else {
                    unset($_SESSION['aloggedin']);
                    unset($_SESSION['auname']);
                    unset($_SESSION['akey']);
                    unset($_SESSION['akey2']);
                    unset($_SESSION['aid']);
                    return 'failed';
                }
            } else {
                return 'failed';
            }
        } else {
            return 'failed';
        }
    }
    function sis_check_userauth( )   { 
        if(isset($_SESSION['uloggedin'])) {
            $chck =  $this->sis_query_args("SELECT md5(password) as pass, name FROM user WHERE id=".$_SESSION['uid']);
            if (!$chck == 0) { 
    	        $keyip = $this->get_client_ip();
                $rowx = mysqli_fetch_array($chck);
                if($rowx['pass'] == $_SESSION['ukey'] && $rowx['name'] == $_SESSION['uuname'] && $_SESSION['ukey2'] == md5($keyip)) {
                    return 'success';
                } else {
                    unset($_SESSION['uloggedin']);
                    unset($_SESSION['uuname']);
                    unset($_SESSION['ukey']);
                    unset($_SESSION['ukey2']);
                    unset($_SESSION['uid']);
                    return 'failed';
                }
            } else {
                return 'failed';
            }
        } else {
            return 'failed';
        }
    }
    function sis_add_userid( $uid ) { 
        $conn = $this->CONN;
        $sql = "INSERT INTO `registration_id` (`user_id`, `REGID`) VALUES ('".$uid."', NULL);";
        if ($conn->multi_query($sql) === TRUE) {
          $res = array('status' => 'Success');
          return $res;
        } else {
          $res = array('status' => 'Error');
          return $res;
        }
        // $conn->close();
    }
    function add_update_usermeta( $keys, $uid ) { 
        $conn = $this->CONN;
        $columns = implode(", ",array_keys($keys));
        $ret = '';
        foreach ($keys as $idx => $data) { 
            $chck =  $this->sis_query_args("SELECT * FROM `user_meta` WHERE skey='".$idx."' AND sid='".$uid."'");
            if ($chck == 0) { 
                $sql = "INSERT INTO `user_meta` (`id`, `sid`, `skey`, `svalue`) VALUES (NULL, '$uid', '$idx', '$data');";
                if ($conn->multi_query($sql) === TRUE) {
                  $ret .= 'success';
                } else {
                  $ret .= 'failure';
                }
            } else {
                $sql = "UPDATE `user_meta` SET `svalue` = '".$data."' WHERE `user_meta`.`sid` = ".$uid." AND `user_meta`.`skey` = '".$idx."';";
                if ($conn->multi_query($sql) === TRUE) {
                  $ret .= 'success';
                } else {
                  $ret .= 'failure';
                }
            }
        }
        return $ret;
        // $conn->close();
    }
    function sis_add_user( $insData ) { 
        $conn = $this->CONN;
        $columns = implode(", ",array_keys($insData));
        foreach ($insData as $idx => $data) { $escaped_values[$idx] = "'".$data."'"; }
        $values  = implode(", ", $escaped_values);
        $sql = "INSERT INTO `user` ($columns) VALUES ($values)";
        if ($conn->multi_query($sql) === TRUE) {      
          $id = mysqli_insert_id($conn);
          $this->sis_add_userid( $id );
          $res = array('status' => 'Success', 'ID' => $id);
          $this->send_mail($insData['email'], 'New Registartion', 'Welcome  '.$insData['name'].', You are successfully registered on exademybook.com');
          return $res;
        } else {
          $rest = array('status' => 'Error');
          return $rest;
        }
        // $conn->close();
    }
    
    function sis_user_auth( $email, $pass, $alr = '' ) {  
        $loginerror_msg = '';
        $sql = "SELECT * FROM `user` WHERE email='".$email."' && password='".md5($pass)."';";
        $ret = $this->sis_query($sql);
        $keyip = $this->get_client_ip();
        if(!$ret == 0){
            $_SESSION['uloggedin'] = true;
            $_SESSION['uuname'] = $ret['name'];
            $_SESSION['ukey'] = md5($ret['password']);
            $_SESSION['ukey2'] = md5($keyip);
            $_SESSION['uid'] = $ret['id'];
            // $this->sis_query("UPDATE `cart` SET `uid` = '".$ret['id']."' WHERE `cart`.`sessionId` = '".$this->seid."' AND `cart`.`uid`='0'");
            if(empty($alr)) {
                header('location: dashboard');
            } else {
                header('location: '.$alr);
            }
        } else{
            $loginerror_msg = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Error!</strong> Invalid Details</div>';
            return $loginerror_msg;
        }
    }
    
    function sis_insert_media( $title, $path, $ext ) {
        $conn = $this->CONN;
        $sql = "INSERT INTO `media` (`id`, `title`, `location`, `type`, `time`) VALUES (NULL, '$title', '$path', '$ext', current_timestamp())";
        if ($conn->multi_query($sql) === TRUE) {      
          $id = mysqli_insert_id($conn); 
          $res = array('status' => 'Success', 'ID' => $id);
          return $res;
        } else {
          return 'Error';
        }
        // $conn->close();
    }

    function sis_insert_data( $insData, $tbl, $type, $file ) {
        $conn = $this->CONN;
        $columns = implode(", ",array_keys($insData));
        foreach ($insData as $idx => $data) { $escaped_values[$idx] = "'".$data."'"; }
        $values  = implode(", ", $escaped_values);
        $sql = "INSERT INTO $tbl ($columns) VALUES ($values)";
        if ($conn->multi_query($sql) === TRUE) {      
          $id = mysqli_insert_id($conn);          
          $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Success!</strong> '. $type .' added successfully</div>';
          header('Location: '. $file .'?id='. $id .'&action=edit');
        } else {
          $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Error!</strong> </div>';
          header('Location: '. $file .'?id='. $id .'&action=add_new');
        }
        // $conn->close();
    }

    function sis_insert_datadir($insData, $tbl) {
        $conn = $this->CONN;
        $columns = implode(", ", array_keys($insData));
        $escaped_values = [];
    
        foreach ($insData as $idx => $data) {
            // Check if the data is empty, and replace it with null
            if ($data === "") {
                $escaped_values[$idx] = 'NULL';
            } else {
                $escaped_values[$idx] = "'" . $conn->real_escape_string($data) . "'";
            }
        }
    
        $values = implode(", ", $escaped_values);
        $sql = "INSERT INTO $tbl ($columns) VALUES ($values)";

        if ($conn->multi_query($sql) === TRUE) {
            $id = mysqli_insert_id($conn);
            $ret = array('id' => $id, 'status' => 'success');
        } else {
            $ret = array('status' => 'failed');
        }
    
        return $ret;
    }
    
    function sis_update_datadir($insData, $tbl, $id) {
        $conn = $this->CONN;
        $values = [];
    
        foreach ($insData as $idx => $data) {
            if ($data === "") {
                $values[$idx] = "$idx = null";
            } else {
                $values[$idx] = "$idx = '" . $conn->real_escape_string($data) . "'";
            }
        }
    
        $dta = implode(", ", $values);
        $sql = "UPDATE $tbl SET $dta WHERE id='$id'";
    
        if ($conn->multi_query($sql) === TRUE) {
            $ret = array('status' => 'success');
        } else {
            $ret = array('status' => 'failed');
        }
    
        return $ret;
    }
    
    function sis_update_vardata($insData, $tbl, $id) {
        $conn = $this->CONN;
        $values = [];
    
        foreach ($insData as $idx => $data) {
            if ($data === "") {
                $values[$idx] = "$idx = null";
            } else {
                $values[$idx] = "$idx = '" . $conn->real_escape_string($data) . "'";
            }
        }
    
        $dta = implode(", ", $values);
        $sql = "UPDATE $tbl SET $dta WHERE var_id='$id'";
    
        if ($conn->multi_query($sql) === TRUE) {
            $ret = array('status' => 'success');
        } else {
            $ret = array('status' => 'failed');
        }
    
        return $ret;
    }
 
    function sis_update_data($insData, $tbl, $id, $type, $file) {
        $conn = $this->CONN;
        $updateValues = array();
        foreach ($insData as $idx => $data) {
                $safeData = mysqli_real_escape_string($conn, $data);
                $updateValues[] = "`$idx` = '$safeData'";
        }
        if (!empty($updateValues)) {
            $updateString = implode(', ', $updateValues);
            $sql = "UPDATE `$tbl` SET $updateString WHERE `id` = '$id'";
            if ($conn->query($sql) === TRUE) {
                $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Success!</strong> ' . $type . ' updated successfully</div>';
                header('Location: ' . $file . '?id=' . $id . '&action=edit');
            } else {
                $_SESSION['action_msg'] = '<div class="alert alert-danger"><strong>Error:</strong> ' . $conn->error . '</div>';
                header('Location: ' . $file . '?id=' . $id . '&action=edit');
            }
        } else {
            $_SESSION['action_msg'] = '<div class="alert alert-warning"><strong>Warning:</strong> No valid data to update.</div>';
            header('Location: ' . $file . '?id=' . $id . '&action=edit');
        }
        // $conn->close();
    }

    function sis_insert_quiz( $insData, $tbl, $type, $file ) {
        $conn = $this->CONN;
        $columns = implode(", ",array_keys($insData));
        foreach ($insData as $idx => $data) { $escaped_values[$idx] = "'".$data."'"; }
        $values  = implode(", ", $escaped_values);
        $sql = "INSERT INTO $tbl ($columns) VALUES ($values)";
        echo $sql;
        if ($conn->multi_query($sql) === TRUE) {      
          $id = mysqli_insert_id($conn);          
          $_SESSION['qaction_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Success!</strong> '. $type .' added successfully</div>';
          header('Location: '. $file);
        } else {
          $_SESSION['qaction_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Error!</strong> </div>';
          header('Location: '. $file);
        }
        // $conn->close();
    }
    
    function sis_update_quiz( $insData, $tbl, $id ) {
        $conn = $this->CONN;
        foreach ($insData as $idx => $data) { 
            if(!$data == '') {            
                $values[$idx] = $idx.'='."'".$data."'";
            } 
            $dta = implode(", ", $values);
        }
        $sql = "UPDATE $tbl SET $dta WHERE id='$id'";
        if ($conn->multi_query($sql) === TRUE) {
            return '1';
        } else {      
            return '0';
        }
        // $conn->close();
    }

    function sis_get_usermeta( $id ) {
        $conn = $this->CONN;
        $result = $conn->query("SELECT skey, svalue FROM `user_meta` WHERE sid=".$id);
        if ($result !== false && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $rows[$row['skey']] = $row['svalue'];
            }
            return $rows;
        } else {
            return '0';
        }
        // $conn->close();
    }

    function get_setting($key) {
        $gdta = $this->sis_query("SELECT * FROM `setting` WHERE ukey='setting' LIMIT 1");
        $fdta = unserialize($gdta['uvalue']);
        return isset($fdta[$key]) ? $fdta[$key] : '';
    }
    function get_multi_setting($key) {
        $gdta = $this->sis_query_args("SELECT setting_key, setting_val FROM `site_setting` WHERE setting_key IN (".$key.")");
        $gmsdta = array();
        while($row = mysqli_fetch_array($gdta)) {
            $gmsdta[$row['setting_key']] = html_entity_decode($row['setting_val'], ENT_QUOTES);
        }
        return $gmsdta;
    }
    
    function sis_file_upload($eid)
    {
        include_once('templates/single-load.php');
    }
    
    function sis_multifile_upload($eid)
    {
        include_once('templates/multi-load.php');
    }
    
    function sis_vendor_file_upload($eid)
    {
        include_once('layout/single-load.php');
    }
    
    function sis_vendor_multifile_upload($eid)
    {
        include_once('layout/multi-load.php');
    }

    function sis_multigalleri( $val, $id ) {
        if(!empty($val)) {
            $galleri = '';
            $imgS = json_decode($val, true);
            foreach($imgS as $img) {
                $galleri .= '<div class="imgpre"><i onclick="rmImgMulti(this)" data-id="'.$img['dataId'].'" class="bi bi-trash"></i><img class="'.$id.'" src="'.$img['dataSrc'].'"></div>';
            }
            return $galleri;
        }
    }

    function sis_print_setting($fields, $fet_dta)
    {
        
        foreach ($fields as $field) {
            $value = '';
            $section = '';
            $descx = ''; $section_e = '';
            if (isset($fet_dta[$field['id']])) {
                $value = $fet_dta[$field['id']];
            } else {                
                if(isset($field['default'])) {
                    $value = $field['default'];
                }
            }
            if (isset($field['desc'])) {
                $descx = '<p class="description">' . $field['desc'] . '</p>';
            }
            if (isset($field['section']) && $sec = $field['section']) {
                $section = '<p class="section">' . $sec . '</p>';
                $section_e = preg_replace('#[ -]+#', '-', $field['section']);
            }

            if(isset($field['placeholder'])) {
                $placeholder = $field['placeholder'];
            } else {
                $placeholder = '';                
            }

            if(isset($field['required'])) {
                $required = $field['required'];
            } else {
                $required = '';                
            }

            $selectval = '';
            if($field['type'] == 'select') {
                if(isset($field['select'])) {
                    $isselect = '';
                    $sekey = '';
                    if(!is_array($field['select'])) { 
                        $value_x = $value;          
                        $gettitl = json_decode($value_x, true);
                        $selectval .= "<option selected value='".$value_x."'>".$gettitl['title']."</option>";
                    } else {                        
                        foreach($field['select'] as $sekey => $sevalue) {
                            if(is_array($fet_dta) && isset($fet_dta[$field['id']])) { 
                                $isselect = $this->selected($sekey, $fet_dta[$field['id']], false);
                            }
                            $selectval .= '<option ' . $isselect . ' value="'.$sekey.'">'.$sevalue.'</option>';
                        }
                    }
                } else {
                    $eere = $field['id'];
                    if(is_array($fet_dta)) {
                        $eerd = $fet_dta[$eere];
                        $eeer = $this->sis_query("SELECT subcategoryname FROM `productsubcategory` WHERE id='".$eerd."'");
                        $selectval = '<option value="'.$eerd.'">'.$eeer['subcategoryname'].'</option>';
                    }
                }
            }
            switch ($field['type']) {
                case "multiimage":                    
                    $val = '';
                    if(is_array($fet_dta)) {                        
                        $eee = $field['id'];
                        if(!empty($fet_dta[$eee])) {
                            $val = $fet_dta[$eee];
                        } else {
                            $val = isset($fet_dta[$eee.'url']) ? $fet_dta[$eee.'url'] : '';
                        }
                    }
                    printf(
                        '<div class="control-group %7$s">%6$s<label class="control-label">%3$s</label><div class="controls"><div id="%1$s_preview" class="multi_img_preview">%9$s</div><input id="%1$surl" type="text" class="form-control sfilepath" readonly name="%1$surl"
            value=%4$s %8$s /><span class="upchange" onclick="changeImage(`%1$s`, `true`)">%3$s</span>%5$s</div></div>',
                        $field['id'],
                        $field['type'],
                        $field['label'],
                        "'".$val."'",
                        $descx,
                        $section,
                        $section_e,
                        $required,
                        $this->sis_multigalleri($val, $field['id'])
                    );
                    break;
                    case 'file':
                    $fieldId = $field['id'];
                    $imgSrc = empty($value) ? SITEURL . 'image/no-image.jpg' : $value;

                    echo "
                        <div class='row'>
                            <div class='col-md-9 py-2'>
                                <label for='{$fieldId}' class='form-label'>" . ucfirst($fieldId) . "</label>
                                <input type='hidden' name='{$fieldId}url' id='{$fieldId}val' value='{$imgSrc}'>
                                <input id='{$fieldId}' type='file' name='{$fieldId}' accept='image/*' class='files-data form-control' onchange='sis_upload_image(\"{$fieldId}\")' {$required}>
                            </div>
                            <div class='col-md-3 py-2'>
                                <img decoding='async' id='{$fieldId}img' class='img-thumbnail center-block' src='{$imgSrc}' align='top' style='height:70px; width:100%; object-fit: contain;'>
                            </div>
                            <div id='{$fieldId}Err' class='text-danger'></div>
                        </div>
                        ";
                    break;
                case "image":                    
                    $val = '';
                    if(is_array($fet_dta)) {                        
                        $eee = $field['id'];
                        if(!empty($fet_dta[$eee])) {
                            $val = $fet_dta[$eee];
                        } else {
                            $val = isset($fet_dta[$eee.'url']) ? $fet_dta[$eee.'url'] : '';
                        }
                    } else {
                        $val = $field['default'];
                    }
                    printf(
                        '<div class="control-group %7$s">%6$s<label class="control-label">%3$s</label><div class="controls"><img id="%1$simg" class="aimages" src="%4$s" /><input id="%1$surl" type="hidden" class="form-control sfilepath" readonly name="%1$surl"
            value="%4$s" %8$s /><span class="upchange" onclick="changeImage(`%1$s`)">%3$s</span>%5$s</div></div>',
                        $field['id'],
                        $field['type'],
                        $field['label'],
                        $val,
                        $descx,
                        $section,
                        $section_e,
                        $required
                    );
                    break;
                case "textarea":
                    printf(
                        '<div class="control-group %6$s">%5$s<label class="control-label">%2$s</label><div class="controls"><textarea name="%1$s" id="%1$s" style="width: 97% height: 200px" %7$s>%3$s</textarea>%4$s</div></div>',
                        $field['id'],
                        $field['label'],
                        $value,
                        $descx,
                        $section,
                        $section_e,
                        $required
                    );
                    break;
                case "select":
                    printf(
                        '<div class="control-group product"><label class="control-label">%2$s</label><div class="controls"><select class="form-select" name="%1$s" id="%1$s" %8$s>%7$s</select></div></div>',
                        $field['id'],
                        $field['label'],
                        $value,
                        $descx,
                        $section,
                        $section_e,
                        $selectval,
                        $required
                    );
                    break;
                case "texteditor":
                    printf(
                        '<div class="control-group %6$s">%5$s<label class="control-label">%2$s</label><div class="controls"><textarea name="%1$s" id="%1$s" class="siseditor" style="width: 97% height: 200px" %7$s>%3$s</textarea>%4$s</div></div>',
                        $field['id'],
                        $field['label'],
                        $value,
                        $descx,
                        $section,
                        $section_e,
                        $required
                    );
                    break;
                    case "date":
                        printf(
                            '<div class="control-group %8$s">%7$s<label class="control-label">%4$s</label><div class="controls"><input class="form-control" name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%5$s" %9$s />%6$s</div></div>',
                            $field['id'],
                            $field['type'],
                            $placeholder,
                            $field['label'],
                            $value,
                            $descx,
                            $section,
                            $section_e,
                            $required
                        );
                        break;
                default:
                    printf(
                        '<div class="control-group %8$s">%7$s<label class="control-label">%4$s</label><div class="controls"><input class="form-control" name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%5$s" %9$s />%6$s</div></div>',
                        $field['id'],
                        $field['type'],
                        $placeholder,
                        $field['label'],
                        $value,
                        $descx,
                        $section,
                        $section_e,
                        $required
                    );
            }
        }
    }

    function sis_print_settingselect($fields, $fet_dta)
    {

        $arr = array();
        foreach ($fields as $addr) {
            $arr[] = $addr['section'];
        }
        $unique_data = array_unique($arr);

        echo '<select id="sectionSelect" onchange="homeSection()">';
        foreach ($unique_data as $field) {
            printf(
                '<option value="%2$s">%1$s</option>',
                $field,
                preg_replace('#[ -]+#', '-', $field)
            );
        }
        echo '</select>';
    }
    
    function sis_update_setting( $insData, $file ) {
        $conn = $this->CONN;
        $sql = '';
        foreach ($insData as $idx => $data) { 
            $sql .= "UPDATE `site_setting` SET `setting_val` = '".htmlentities($data, ENT_QUOTES)."' WHERE `site_setting`.`setting_key` = '".$idx."';";
        }
        if ($conn->multi_query($sql) === TRUE) {                  
            $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Success!</strong> '. $type .' updated successfully</div>';
            header('Location: '. $file );
        } else {            
            $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Error!</strong> </div>';
            header('Location: '. $file );
        }
        // $conn->close();
    }

    function get_category_list()
    {
        $categorylist = array();
        $query = $this->sis_query_args("select * from productcategory");
        if($query) {
            $categorylist['0'] = '';
            while ($row = mysqli_fetch_array($query)) {
                $id = $row['id'];
                $categorylist[$id] = $row['categoryname'];
            }
        }
        return $categorylist;
    }
    function get_vendor_list()
    {
        $vendorlist = array();
        $query = $this->sis_query_args("select * from vendor");
        if($query) {
            $vendorlist['0'] = '';
            while ($row = mysqli_fetch_array($query)) {
                $id = $row['id'];
                $vendorlist[$id] = $row['name'];
            }
        }
        return $vendorlist;
    }
    function get_city_list()
    {
        $citylist = array();
        $query = $this->sis_query_args("select * from city");
        if($query) {
            $citylist['0'] = '';
            while ($row = mysqli_fetch_array($query)) {
                $id = $row['id'];
                $citylist[$id] = $row['cityname'];
            }
        }
        return $citylist;
    }
    
    function get_locality_list()
    {
        $localitylist = array();
        $query = $this->sis_query_args("select * from location");
        if($query) {
            $localitylist['0'] = '';
            while ($row = mysqli_fetch_array($query)) {
                $id = $row['id'];
                $localitylist[$id] = $row['locationname'];
            }
        }
        return $localitylist;
    }

    function get_taxclass_list()
    {
        $taxclasslist = array();
        $query = $this->sis_query_args("select * from taxclass");
        if($query) {
            $taxclasslist['0'] = '';
            while ($row = mysqli_fetch_array($query)) {
                $id = $row['id'];
                $taxclasslist[$id] = $row['tax_name'];
            }
        }
        return $taxclasslist;
    }

    function get_subcategory_list()
    {
        $subcategorylist = array();
        $query = $this->sis_query_args("select * from productsubcategory");
        if($query) {
            $subcategorylist['0'] = '';
            while ($row = mysqli_fetch_array($query)) {
                $id = $row['id'];
                $subcategorylist[$id] = $row['subcategoryname'];
            }
        }
        return $subcategorylist;
    }

    function admin_page_info($type, $file, $tablename = '')
    {
        $dta = array(
            'type' => $type,
            'file' => $file,
            'tablename' => $tablename
        );
        return $dta;
    }
    
    function srp_admin_pagination( $total_pages, $page_number, $before = '?' ) {
        if(isset($total_pages) && isset($page_number)) {
        ?>
            <ul class="pagination">            
            <?php 

            if (($total_pages > 1) && ($page_number > 1)) { 
                ?>
                <li class="page-item">
                    <a class="previous-page page-link" id="prev-page" href="<?php echo $before; ?>page=<?php echo (($page_number-1));?>" title="Previous Page"><span><< Previous</span>
                    </a>
                </li>
                <?php 
            }

            if (($page_number - 1) > 1) {
                ?>
                <li class="page-item">
                    <a class="page-link" href='<?php echo $before; ?>page=1'><div class='page-a-link'> 1 </div>
                    </a>
                </li>
                <li class="page-item">
                    <a class='page-link'>...</a>
                </li>
                <?php 
            }

            for ($i = ($page_number - 1); $i <= ($page_number + 1); $i ++) {
                if ($i < 1)
                    continue;
                if ($i > $total_pages)
                    break;
                if ($i == $page_number) {
                    $class = "active";
                } else {
                    $class = "page-a-link";
                }
                ?>
                <li class="page-item <?php echo $class; ?>">
                    <a class="page-link" href='<?php echo $before; ?>page=<?php echo $i; ?>'>  <div><?php echo $i; ?></div> </a>
                </li>
                <?php 
            }

            if (($total_pages - ($page_number + 1)) >= 1) {
                ?>
                <li class="page-item">
                    <a class='page-link'>...</a>
                </li>
                <?php 
            }

            if (($total_pages - ($page_number + 1)) > 0) {
                if ($page_number == $total_pages) {
                    $class = "active";
                } else {
                    $class = "page-a-link";
                }
                ?>
                <li class="page-item">
                    <a class="page-link" href='<?php echo $before; ?>page=<?php echo $total_pages; ?>'><div class='<?php echo $class; ?>'><?php echo $total_pages; ?></div></a> 
                </li>
                <?php 
            }

            if (($total_pages > 1) && ($page_number < $total_pages)) {
                ?>
                <li class="page-item">
                    <a class="page-link previous-page" id="next-page" href="<?php echo $before; ?>page=<?php echo (($page_number+1));?>" title="Previous Page"><span>Next >></span></a>
                </li>
                <?php 
            }
            ?>
            </ul>
            <?php
        }
    }

    function paging_query(int $limitval, $query ) {
        if ( isset( $_REQUEST['page'] ) ) {
            $pn = $_REQUEST['page'];
        } else {
            $pn = 1;
        };
        $limit = $limitval;
        $start_from = ($pn - 1) * $limit;
        $querypage =  $query . ' LIMIT ' .  $start_from . ', ' . $limit;
        $stst = $this->sis_query_args($query);
        $total_records = 0;
        if($stst) {
        $total_records = mysqli_num_rows($stst);
        }
        $total_pages = ceil( $total_records / $limit );        
        $geturl = $_SERVER['REQUEST_URI'];
        $parsed = parse_url($geturl);
        $query = '';
        if(isset($parsed['query'])) {            
            $query = $parsed['query'];
        }
        parse_str($query, $params);
        unset($params['page']);
        $string = http_build_query($params);
        if(isset($_GET['action'])) {
            $ql = '?'.$string.'&';
        } else {
            $ql = '?';
        }
        $pagingret = array(
            'querypage' => $querypage,
            'total_pages' => $total_pages,
            'pn' => $pn,
            'ql' => $ql,
            'total_records' => $total_records
        );
        return $pagingret;
    }

    function get_site_logourl() {
        $gdta = $this->sis_query("SELECT setting_val FROM `site_setting` WHERE setting_key='site_logo_url';");
        return $gdta['setting_val'];
    }

    function get_site_title() {
        $gdta = $this->sis_query("SELECT setting_val FROM `site_setting` WHERE setting_key='site_title';");
        return $gdta['setting_val'];
    }

    function get_menu_list( $list ) {
        $tocunt = array();
        foreach($list as $menulist) {
            $tocunt[] = $menulist[1];
            $counttotal = array_count_values($tocunt);
        }
        ?>
        <nav id="sidebar" class="" >
            <div class="sidebar-header" style="max-height: 67px !important;">
                <a href="<?php echo SITEURL; ?>"><img src="<?php echo $this->get_site_logourl(); ?>" alt="<?php echo SITENAME; ?> logo" class="app-logo" style="height: 53px;width: auto;"></a>
            </div>
            <ul class="list-unstyled components text-secondary">
                <?php
                foreach($list as $menulist) {
                    if($menulist[0] == 'menu') {
                        $countsubmenu = $counttotal[$menulist[1]];
                        if( $countsubmenu > 1 ) { 
                            $menuclass = ' data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle no-caret-down"'; 
                            $menulink = '#'.$menulist[1]; 
                        } else { 
                            $menuclass = '';
                            $menulink = $menulist[3]; 
                        }
                        if(isset($menulist[5])) {
                            $count = ' <span class="badge bg-primary rounded-pill">'.$menulist[5].'</span>';
                        } else {
                            $count = '';
                        }
                        echo '<li><a href="'.$menulink.'"'.$menuclass.'><i class="'.$menulist[4].'"></i> '.$menulist[2].$count.'</a>'; 
                        if( $countsubmenu > 1 ) {
                        ?>
                        <ul class="collapse list-unstyled" id="<?php echo $menulist[1]; ?>">
                            <?php
                            foreach($list as $submenulist) {
                                if($submenulist[0] == 'submenu' && $menulist[1] == $submenulist[1] ) {
                                    echo '<li><a href="'.$submenulist[3].'"><i class="'.$submenulist[4].'"></i> '.$submenulist[2].'</a></li>';
                                }
                            } ?>
                        </ul>
                        <?php } ?>
                        </li>
                    <?php
                    }
                } ?>                
            </ul>
        </nav>
        <?php
    }
    
    function sis_insert_order_dta( $insData ) {
        $conn = $this->CONN;
        $columns = implode(", ",array_keys($insData));
        foreach ($insData as $idx => $data) { $escaped_values[$idx] = "'".$data."'"; }
        $values  = implode(", ", $escaped_values);
        $sql = "INSERT INTO orders ($columns) VALUES ($values)";
        if ($conn->multi_query($sql) === TRUE) {      
            $id = mysqli_insert_id($conn);
            return $id;            
            if(isset($_SESSION['cartn'])) {
                unset($_SESSION['cartn']);
            }
        } else {
            return '0';
        }
        // $conn->close();
    }

    function sis_insert_order($se_id, $pid, $location, $categoryid, $product_price, $product_sale_price, $refundable_deposit, $host_id, $car_with,
        $insurance_price, $total_price, $fare_amount, $deliver_location, $trip_start, $trip_end, $paymethod, $paystatus, $payinfo, $uid = '' ) {
        if(empty($uid)) {
            $uid = $_SESSION['uid'];
        }
        $uInfo = $this->sis_query("SELECT * FROM `user` WHERE id='".$uid."'");
        // $result_price = $this->sis_query("SELECT SUM(qty) as total_qty, SUM(product_price) as total_price, SUM(product_sale_price * qty) as total_sale_price, 
        //         SUM(coupon_amount) as total_coupon_amount, SUM(add_on_price) as t_add_on_price, SUM(disc_price) as t_disc_price  FROM `cart` WHERE sessionId='".$seid."' AND oid is NULL OR uid='".$uid."' AND oid is NULL");

        $uData = array(
            'name' => $uInfo['name'],
            'email' => $uInfo['email'],
            'phone' => $uInfo['phone'],
            'shipping' => isset($_SESSION['shippin_addr']) ? array($_SESSION['shippin_addr']) : ''
        );
        // $total_amount = $result_price['total_sale_price'] - $result_price['total_coupon_amount'] + $result_price['t_add_on_price'] - $result_price['t_disc_price'];
        $order_id = 'ASP-' . uniqid();
        $order_data = array(
            'uid' => $uid ,
            'pid' => $pid,
            'vendor_id' => $host_id,
            'categoryid' => $categoryid,
            'order_id' => $order_id,
            'pickupdateTime' => $trip_start ,
            'dropoffdateTime' => $trip_end ,
            'destination' => $location ,
            'deliver_location' => $deliver_location ,
            'product_price' => $product_price ,
            'product_sale_price' => $product_sale_price ,
            'refundable_deposit' => $refundable_deposit , 
            'insurance_price' => $insurance_price , 
            'fare_amount' => $fare_amount ,
            'car_with' => $car_with ,
            // 'totalprice' => $total_price,
            'user_info' => serialize($uData),
            'payment_amount' => $total_price,
            'payment_method' => $paymethod,
            'payment_status' => $paystatus,
            'payment_currency' => 'INR',
            'payment_info' => serialize($payinfo),
        );
        $insOrder = $this->sis_insert_order_dta($order_data);
        // $this->sis_query("UPDATE `cart` SET `oid` = '".$insOrder."' WHERE `cart`.`sessionId` = '".$seid."' AND oid IS NULL");
        
        $remark = 'Your order has been placed successfully.';
        $this->sis_query("INSERT INTO `ordertrackhistory` (`id`, `orderId`, `status`, `remark`, `postingDate`) VALUES (NULL, '{$insOrder}', 'In Process', '{$remark}', CURRENT_TIMESTAMP)");
        return $insOrder;
    }
    
    
    function check_coupon($cc, $ct, $ca) {
        if ( $cc !== 'NULL' ) {
            if ($ct === 'percent') {
                echo "<em style='font-size: 13px;color: red;'>You save Flat ₹ {$ca} using [{$cc}]</em>";
            } else {
                echo "<em style='font-size: 13px;color: red;'>You save Flat ₹ {$ca} using [{$cc}]</em>";
            }
        }
    }
    
    function check_coupon_r($cc, $ct, $ca) {
        if ( $cc !== 'NULL' ) {
            if ($ct === 'percent') {
                return "Save {$ca}% using [{$cc}]";
            } else {
                return "Save Flat �1�76�1�74{$ca} using [{$cc}]";
            }
        }
    }
    
    function sis_insert_orderstuff( $oid ) {
        $stuffs = $this->sis_query_args("SELECT cart.pid, product.tutorial FROM `cart` LEFT JOIN product ON product.id = cart.pid WHERE cart.oid='".$oid."'");
        while($row = $stuffs->fetch_assoc()) {
            $stuffdata = @unserialize($row['tutorial']);
            if(is_array($stuffdata)) {
                foreach($stuffdata as $stuffdta) {
                    $stfdta = json_decode($stuffdta, true);
                    $this->sis_query("INSERT INTO `orders_stuff` (`oid`, `type`, `title`, `stuff_id`, `subject`) VALUES (
                    '".$oid."', '".$stfdta['type']."', '".$stfdta['title']."', '".$stfdta['id']."', '".$stfdta['subject']."');");
                } 
            }
        }
    }

    function sis_create_breadcumb( $id ) {
        $get_catsubcat = $this->sis_query("SELECT productcategory.categoryname, productcategory.id AS cid, productsubcategory.subcategoryname, productsubcategory.id AS scid, product.product_title FROM product LEFT JOIN productcategory ON productcategory.id = product.product_category LEFT JOIN productsubcategory ON productsubcategory.id = product.product_subcategory WHERE product.id = '".$id."'");
        ?>        
        <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITEURL; ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo $this->get_category_link($get_catsubcat['cid']); ?>"><?php echo $get_catsubcat['categoryname']; ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo $this->get_subcategory_link($get_catsubcat['scid']); ?>"><?php echo $get_catsubcat['subcategoryname']; ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $get_catsubcat['product_title']; ?></li>
            </ol>
        </nav>
        <?php
    }

    function check_stuff_access($id, $type) {        
        $verify_product = $this->sis_query_args("SELECT orders_stuff.stuff_id FROM `orders_stuff` LEFT JOIN orders ON orders.id = orders_stuff.oid WHERE orders.payment_status='Completed' AND orders.uid='".$_SESSION['uid']."' AND orders_stuff.type='".$type."'");
        $stf = array();
        if(isset($verify_product->num_rows)) {
            while($rowst = $verify_product->fetch_assoc()) {
            $stf[] = $rowst['stuff_id'];
            }
        }
        if (in_array($id, $stf)) {
            return 'allow';
        } else {
            return 'deny';
        }
    }
    
    function check_ebook_access( $id, $oid) {
        $data_id[] = array();
        $stuffdata = $this->sis_query("SELECT * FROM `orders_stuff` WHERE oid='".$oid."';");
        $pdf_data = $this->sis_query("SELECT id, file_path FROM `ebooks` WHERE id='".$stuffdata['stuff_id']."'");
        $file_paths = json_decode($pdf_data['file_path'], true);
        foreach($file_paths as $filepath) {
            $data_id[] = $filepath['dataId'];
        }
        if (in_array($id, $data_id)) {
            return 'allow';
        } else {
            return 'deny';
        }
    }
    
    function slugify($text, string $divider = '-')  {
        $text = preg_replace('~[^\pL\d]+~u', $divider, $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, $divider);
        $text = preg_replace('~-+~', $divider, $text);
        $text = strtolower($text);
        if (empty($text)) {
            return 'n-a';
        }
        return $text;
    }
    
    function get_order( $oid ) {
        $order = array();
        $plist = $this->sis_query_args("SELECT * FROM `cart` WHERE oid='{$oid}';");
        $query = "SELECT orders.*, user.* FROM `orders` LEFT JOIN user on user.id = orders.uid WHERE orders.id='".$oid."';";
        $inv_data = $this->sis_query($query);
        $get_pay = unserialize($inv_data['payment_info']);
        $udata = unserialize($inv_data['user_info']);
        
        $product_list = '<ol>';
        while ($row = $plist->fetch_assoc()) {
            $product_list .= '<li>'.$row['product_name'].'[X'.$row['qty'].'] ['.($row['product_sale_price'] * $row['qty']).']</li>';
            }
            $product_list .= '</ol>';
    
        if(isset($udata['shipping']['0']['sname'])) {
            $shipping = $udata['shipping']['0']['sname'].'<br />'.$udata['shipping']['0']['saddr'].', '.$udata['shipping']['0']['scity'].', '.$udata['shipping']['0']['sstate'].', '.$udata['shipping']['0']['scountry'].', '.$udata['shipping']['0']['szip'].'<br />'.$udata['shipping']['0']['sphone'];
        } else {
            $shipping = 'Same as billing address';
        }
        $order['id'] = $inv_data['id'];
        $order['name'] = $udata['name'];
        $order['email'] = $inv_data['email'];
        $order['phone'] = $inv_data['phone'];
        $order['billing'] = $udata['name'].'<br>'.$inv_data['u_address'].', '.$inv_data['u_city'].', '.$inv_data['u_state'].', '.$inv_data['u_country'].', '.$inv_data['u_zip'];
        $order['shipping'] = $shipping;
        $order['payment_amount'] = $inv_data['payment_amount'];
        $order['product_list'] = $product_list;
        $order['payment_method'] = $inv_data['payment_method'];
        $order['payment_id'] = isset($get_pay['razorpay_payment_id']) ? $get_pay['razorpay_payment_id'] : '';
        $order['payment_status'] = $inv_data['payment_status'];
        $order['order_status'] = $inv_data['order_status'];
        $order['order_time'] = $inv_data['order_time'];
        return $order;
    }
    
    function get_menuparent_list()
    {
        $catlist[''] = '';
        $query = $this->sis_query_args("SELECT * FROM `menu`");
        if($query) {
            while ($row = mysqli_fetch_array($query)) {
                $catlist[$row['menu_slug']] = $row['menu_title'];
            }
        }
        return $catlist;
    }   
    
    function generateMenu($menuData, $parentMenu = null)
    {
        $menuHTML = '<ul class="menu_page nav navbar-nav">';
        foreach ($menuData as $menuItem) {
            if ($menuItem['parent_menu'] == $parentMenu) {
                // Check if the current item has submenus
                $hasSubmenus = false;
                foreach ($menuData as $submenu) {
                    if ($submenu['parent_menu'] == $menuItem['menu_slug']) {
                        $hasSubmenus = true;
                        break;
                    }
                }
                $menuHTML .= '<li class="nav-item';
                if ($hasSubmenus) {
                    $menuHTML .= ' submenu';
                }
                $menuHTML .= ' ' . $menuItem['menu_slug'] . '">';
                $menuHTML .= $menuItem['menu_title'] . ' <span><a href="?action=edit&id='.$menuItem['id'].'">Edit</a> <a href="?del=true&id='.$menuItem['id'].'&action=add_new">Delete</a></span>';
                if ($hasSubmenus) {
                    $menuHTML .= $this->generateMenu($menuData, $menuItem['menu_slug']);
                }
                $menuHTML .= '</li>';
            }
        }
        $menuHTML .= '</ul>';
        return $menuHTML;
    } 
    
    function generateMenuHead( $menuData, $parentMenu = null ) {
        $menuHTML = '';
        foreach ($menuData as $menuItem) {
            if ($menuItem['parent_menu'] == $parentMenu) {
                // Check if the current item has submenus
                $hasSubmenus = false;
                foreach ($menuData as $submenu) {
                    if ($submenu['parent_menu'] == $menuItem['menu_slug']) {
                        $hasSubmenus = true;
                        break;
                    }
                }
                $menuHTML .= '<li class="nav-item';
                if ($hasSubmenus) {
                    $menuHTML .= ' dropdown';
                }
                $menuHTML .= ' ' . $menuItem['menu_slug'] . '">';
                
                $menuHTML .= '<a class="nav-link';
                if ($hasSubmenus) {
                    $menuHTML .= ' dropdown-toggle';
                }
                $menuHTML .= ' ' . $menuItem['menu_slug'] . '" href="'. $menuItem['menu_link'] .'"';
                if ($hasSubmenus) {
                    $menuHTML .= ' data-bs-toggle="dropdown" aria-expanded="false"';
                }
                $menuHTML .= '>'. $menuItem['menu_title'] .'</a>';
                if ($hasSubmenus) {
                    $parentM = $menuItem['menu_slug'];
                    $submenuHTML = '';
                    foreach ($menuData as $submenu) {
                        if ($submenu['parent_menu'] == $parentM) {
                            $submenuHTML .= '<li class="' . $submenu['menu_slug'] . '">';
                            $submenuHTML .= '<a class="dropdown-item ' . $submenu['menu_slug'] . '" href="'. $submenu['menu_link'] .'">'.$submenu['menu_title'].'</a>';
                            $submenuHTML .= '</li>';
                        }
                    }
                    $menuHTML .= '<ul class="dropdown-menu dropdown-menu-arrow menu_' . $parentM . '" aria-labelledby="navbarDropdown">'.$submenuHTML.'</ul>';
                }
                $menuHTML .= '</li>';
            }
        }
        return $menuHTML;
    }
    
    function get_tax_price($price, $id) {
        $ret = ['tax' => '0', 'tax_val' => '0' ];
        $per = $this->sis_query("SELECT tax_value FROM `taxclass` WHERE id='{$id}'");
        if(isset($per['tax_value'])) {
            $percentage = $per['tax_value'];
            $tax = $price - $price / (1 + ($percentage / 100));
            $ret = ['tax' => round($tax), 'tax_val' => $percentage ];
        }
        return $ret;
    }
    
    function isVideo($url) {
        $videoExtensions = array("mp4", "avi", "mov", "mkv", "flv", "webm");
        $urlParts = pathinfo($url);
        $fileExtension = strtolower($urlParts["extension"]);
        return in_array($fileExtension, $videoExtensions);
    }

    function sis_get_tags($tags) {
        if ($tags === null) {
            return "";
        }    
        $dataArray = json_decode($tags, true);
        $commaSeparatedValues = "";  
        if(is_array($dataArray)) {
            foreach ($dataArray as $item) {
                $commaSeparatedValues .= $item['value'] . ', ';
            }   
        }   
        $commaSeparatedValues = rtrim($commaSeparatedValues, ', ');
        return $commaSeparatedValues;
    }
    
    function sis_get_prop($tags) {
        if ($tags === null) {
            return "";
        }    
        $dataArray = json_decode($tags, true);
        $commaSeparatedValues = array();   
        if(is_array($dataArray)) {
            foreach ($dataArray as $item) {
                $commaSeparatedValues[] = $item['value'];
            }
        }
        return $commaSeparatedValues;
    }
    
    function sis_insert_variation($pro_type, $pro_color, $pro_size, $pro_stock, $id) {  
        $types = $this->sis_get_prop($pro_type);
        $colors = $this->sis_get_prop($pro_color);
        $sizes = $this->sis_get_prop($pro_size);
        $combinations = [];

        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                foreach ($types as $type) {
                    $combinations[] = [
                        'color' => $color,
                        'size' => $size,
                        'type' => $type,
                    ];
                }
            }
        }      
        // $var_sql = "ALTER TABLE `productvariation` ADD CONSTRAINT `unique_location_id` UNIQUE (`var_type`, `var_color`, `var_size`, `var_pid`);";
        $var_sql = '';
        $var_sql .= "INSERT IGNORE INTO `productvariation` (`var_id`, `var_type`, `var_color`, `var_size`, `var_pid`, `var_price`, `var_sale_price`, `var_image`, `var_gallery`, `var_sku`, `var_qty`, `var_weight`) VALUES";

        foreach ($combinations as $index => $combination) {
            $var_sql .= " (NULL, '{$combination['type']}', '{$combination['color']}', '{$combination['size']}', '{$id}', '', '', '', '', '', '{$pro_stock}', '')";

            // Add a comma and newline unless it's the last combination
            if ($index < count($combinations) - 1) {
                $var_sql .= ",";
            }
            $var_sql .= "";
        }
        $var_sql .= ";";
        $ins_var = $this->sis_query_dir($var_sql);
        return $ins_var;
    }

    function sis_get_filter($type, $val, $label, $pid) {
        $lowercaseString = strtolower($label);
        $finalString = str_replace(" ", "-", $lowercaseString);
        $var = '';
    
        if (!empty($type)) {
            $var .= '<div class="variant mb-3"><strong class="form-label">' . $label . ':</strong> <span class="' . $finalString . '">' . $type . '</span><br>';
    
            $query = "SELECT * FROM `productvariation` WHERE var_pid='{$pid}'";
            $varType = $this->sis_query_args($query);
    
            if ($varType) {
                $var .= '<div class="my-3">';
                $var .= '<select class="form-select variant-select" name="variant" id="' . $finalString . '">';
                $uniqueVariants = array();
    
                while ($row = $varType->fetch_assoc()) {
                    $variant = $row['var_type'];
                    $price = $row['var_price'];
                    $sale_price = $row['var_sale_price'];
                    $selected = ($type == $variant) ? 'selected' : '';
    
                    if (!in_array($variant, $uniqueVariants)) {
                        $uniqueVariants[] = $variant;
                        $var .= '<option value="' . $variant . '" data-price="' . $sale_price . '" ' . $selected . '>' . ucfirst($variant) . '</option>';
                    }
                }
    
                $var .= '</select>';
                $var .= '</div>';
            }
    
            $var .= '</div>';
            $var .= '<script>
                        document.querySelector(".variant-select").addEventListener("change", function() {
                            const selectedOption = this.options[this.selectedIndex];
                            const price = selectedOption.getAttribute("data-price");
                            document.querySelector(".salePrice").innerText = price;
                            document.querySelector(".' . $finalString . '").innerText = this.value;
                        });
                    </script>';
        }
    
        return $var;
    }



    function sis_get_filtercolor($type, $val, $label, $pid) {                 
        $lowercaseString = strtolower($label);
        $finalString = str_replace(" ", "-", $lowercaseString);   
        $var = '';   
        if(!empty($type)) {
            $var .= '<div class="variant mb-3"><strong class="form-label">'.$label.':</strong> <span class="'.$finalString.'">'.$type.'</span><br>';
            $varType = $this->sis_query_args("SELECT productvariation.var_color, productcolor.color_code FROM `productvariation` LEFT JOIN productcolor ON productcolor.color_name = productvariation.var_color WHERE productvariation.var_pid='{$pid}'");
            if($varType) {
                $var .= '<div class="my-3">';
                $uniqueColors = array();
                $ie = '0';
                while($row = $varType->fetch_assoc()) {
                    $color = $row[$val];
                    $checked = ($type == $color) ? 'checked' : '';
                    if (!in_array($color, $uniqueColors)) {
                        $uniqueColors[] = $color;
                        $var .= '<input type="radio" class="btn-check colorval" name="color" id="'.$color.'" value="'.$color.'" autocomplete="off" '.$checked.'>
                        <label class="p-1 m-0" for="'.$color.'"><span class="py-1 px-3" style="background-color: '.$row['color_code'].';"></span></label>';
                    }
                }
                $var .= '</select>';
            }
            $var .= '</div>';
        }
        return $var;
    }

    function sis_get_color($pid) {                 
        $var = '';   
        $varType = $this->sis_query_args("SELECT productvariation.var_color, productcolor.color_code FROM `productvariation` LEFT JOIN productcolor ON productcolor.color_name = productvariation.var_color WHERE productvariation.var_pid='{$pid}'");
        $var .= '<div class="prod_color pt-2">';
        if($varType) {
            $uniqueColors = array();
            while($row = $varType->fetch_assoc()) {
                $color = $row['var_color'];
                if (!in_array($color, $uniqueColors)) {
                    $uniqueColors[] = $color;
                    $var .= '<span class="rounded-circle border" style="background-color: '.$row['color_code'].';"></span>';
                }
            }
        }
        $var .= '</div>';
        return $var;
    }
    function generateNonce() {
        $nonce = bin2hex(random_bytes(32)); // Generates a random token
        $_SESSION['nonce'] = $nonce; // Stores it in session
        return $nonce;
    }

    function verifyNonce($submittedNonce) {
        if (isset($_SESSION['nonce']) && $submittedNonce === $_SESSION['nonce']) {
            unset($_SESSION['nonce']); // Prevent reuse
            return true;
        }
        return false;
    }
    function sis_currency( $value ) {
        return '₹'.$value;
    }

    function get_currency( ) {
        return '₹';
    }

    function shop_page_link( ) {
        // return SITEURL.'category?id='.$id;
        return SITEURL.'shop';
    }

    function get_category_link( $id ) {
        // return SITEURL.'category.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT slug FROM `productcategory` WHERE id=".$id);
        return SITEURL.$get_postslug['slug'];
    }
    function get_blog_link( $id ) {
        // return SITEURL.'category.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT slug FROM `blogs` WHERE id=".$id);
        return SITEURL.$get_postslug['slug'];
    }

    function get_subcategory_link( $id ) {
        // return SITEURL.'sub-category.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT productsubcategory.slug as sc_slug, productcategory.slug as c_slug FROM `productsubcategory` LEFT JOIN productcategory on productcategory.id = productsubcategory.categoryid WHERE productsubcategory.id = ".$id);
        return SITEURL.$get_postslug['c_slug'].'/'.$get_postslug['sc_slug'];
    }

    function get_product_link( $id ) {
        // return SITEURL.'product-detail.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT slug FROM `product` WHERE id=".$id);
        if(isset($get_postslug['slug'])) {
            return SITEURL.$get_postslug['slug'];
        } else {
            return SITEURL.'404';
        }
    }
    
    function get_offer_link($id) {
        // return SITEURL.'post.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT slug FROM `offers` WHERE id=".$id);
        return SITEURL.$get_postslug['slug'];
    }
    
    function get_page_link($id) {
        // return SITEURL.'post.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT slug FROM `page` WHERE id=".$id);
        return SITEURL.$get_postslug['slug'];
    }
    function get_city_link($id) {
        // return SITEURL.'post.php?id='.$id;
        $get_postslug = $this->sis_query("SELECT slug FROM `city` WHERE id=".$id);
        return SITEURL.$get_postslug['slug'];
    }
    
    function is_serialized($data) {
        // If it is not a string, it can't be serialized
        if (!is_string($data)) {
            return false;
        }
        $data = trim($data);
        if ($data === 'N;') {
            return true;
        }
        if (preg_match('/^([adObis]):/', $data, $badions)) {
            switch ($badions[1]) {
                case 'a': case 'O': case 's':
                    return (bool)preg_match("/^{$badions[1]}:[0-9]+:.*[;}]\$/s", $data);
                case 'b': case 'i': case 'd':
                    return (bool)preg_match("/^{$badions[1]}:[0-9.E-]+;\$/", $data);
            }
        }
        return false;
    }

}
