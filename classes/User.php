<?php

require_once 'Database.php';

class User extends Database{

  public function store($request){
      $first_name = $request['first_name'];
      $last_name = $request['last_name'];
      $username= $request['username'];
      $password = $request['password'];  // john.smith-> 129sdfifwe

      $password = password_hash($password, PASSWORD_DEFAULT);

      $sql ="INSERT INTO users(`first_name`,`last_name`,`username`,`password`) VALUES ('$first_name','$last_name','$username','$password')";

      //$this->conn -->server_name, username, password, database name
      if ($this->conn->query($sql)) { // if the execution is true (no error)
      header('location: ../views/index.php'); // go to indes.php (login page)
      exit;
      } else {
      die('Error in creating the user: ' . $this->conn->error);
      }
  }

  //method that handles the login
  public function login($request){
    $username = $request['username'];
    $password = $request['password'];

    // query string
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $this->conn->query($sql);

    // check if username exists
    if ($result->num_rows == 1){   //true.  if false is not found
      // check if the password is correct
      $user = $result->fetch_assoc();
      //$user = ['id' =.1, 'username' => 'jhon', 'password' => $wuoiusdf...]

      if (password_verify($password, $user['password'])){
        //create session variables for future use
        session_start();
        $_SESSION['id']        = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

        header('location: ../views/dashboard.php');
        exit;

      }else {
        die('Password is incorrect');
      }
    } else {
      die('Username not found');
    }
  }
  //method to handle logout

  public function logout(){
    session_start();
    session_unset();
    session_destroy();

    header('location: ../views');
    exit;
  }

  // retrieved all the users from the users

  public function getAllUsers(){
    $sql = "SELECT id, first_name, last_name, username, photo FROM  users";
    if($result = $this->conn->query($sql)){
    return $result;

  }else {
    die('Error retrieving all users: ' . $this->conn->error);
  }
}

// retrieve details of the login user

public function getUser($id){
  $sql = "SELECT * FROM users WHERE id = $id";
  if($result = $this->conn->query($sql)){
    return $result->fetch_assoc();
  } else {
    die("Error retrieving the user: " . $this->conn->error);
  }
}


// method/function to hadle the actual update

public function update($request,$files){
      session_start();
      $id = $_SESSION['id'];  // id of the current loged-in user
      $first_name = $request['first_name'];
      $last_name = $request['last_name'];
      $username = $request['username'];
      $photo = $files['photo']['name'];
      $tmp_photo = $files['photo']['tmp_name'];

      $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name',username = '$username' WHERE id= $id";

      if($this->conn->query($sql)){ // true or okay
        $_SESSION['username'] = $username;
        $_SESSION['fullname'] = "$first_name $last_name";

        // check if the user uploaded a photo, save it to the db and save the file to the images folder
        if($photo){ // true
          $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
          $destination = "../assets/images/$photo";

          // save the image to the db
          if($this->conn->query($sql)){
            // save the image to the images folder
            if(move_uploaded_file($tmp_photo, $destination)){
              header('location: ../views/dashboard.php');
              exit;
            }else {
              die('Error moving the photo');
            }
          }else {
            die('Error uploading the photo' . $this->conn->error);
          }
        }

          header('location: ../views/dashboard.php');
          exit;
        } else {
          die('Error update the user: ' . $this->conn->error);
        }
      }

      // method responsible 

      public function delete(){
        session_start();
        $id = $_SESSION['id'];
        $sql = "DELETE FROM users WHERE id = $id";

        if ($this->conn->query($sql)){
          $this->logout(); //call the logout function to delete session, and redirect to login page
        }else {
          die('Error deleting your account: ' . $this->conn->error);
        }
      }
    }
  ?>