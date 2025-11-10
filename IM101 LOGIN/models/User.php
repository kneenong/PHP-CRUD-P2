<?php
class User {
    private $db;
    private $table_name = "users";

    public $id;
    public $full_name;
    public $email;
    public $username;
    public $password;
    public $created_at;

    public function __construct($db) {
        $this->db = $db;
    }

    // Create user
    public function create() {
        $users = $this->db->getUsers();
        
        // Check if username or email already exists
        foreach ($users as $user) {
            if ($user['username'] === $this->username) {
                throw new Exception("Username already exists");
            }
            if ($user['email'] === $this->email) {
                throw new Exception("Email already exists");
            }
        }
        
        // Create new user
        $new_user = [
            'id' => count($users) + 1,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'username' => $this->username,
            'password' => password_hash($this->password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $users[] = $new_user;
        $this->db->saveUsers($users);
        return true;
    }

    // Read all users
    public function read() {
        $users = $this->db->getUsers();
        return new UserArrayIterator($users);
    }

    // Read single user
    public function readOne() {
        $users = $this->db->getUsers();
        foreach ($users as $user) {
            if ($user['id'] == $this->id) {
                $this->full_name = $user['full_name'];
                $this->email = $user['email'];
                $this->username = $user['username'];
                $this->created_at = $user['created_at'];
                return true;
            }
        }
        return false;
    }

    // Update user
    public function update() {
        $users = $this->db->getUsers();
        $updated = false;
        
        foreach ($users as &$user) {
            if ($user['id'] == $this->id) {
                // Check if new username conflicts with other users
                foreach ($users as $other_user) {
                    if ($other_user['id'] != $this->id && $other_user['username'] === $this->username) {
                        throw new Exception("Username already exists");
                    }
                    if ($other_user['id'] != $this->id && $other_user['email'] === $this->email) {
                        throw new Exception("Email already exists");
                    }
                }
                
                $user['full_name'] = $this->full_name;
                $user['email'] = $this->email;
                $user['username'] = $this->username;
                $updated = true;
                break;
            }
        }
        
        if ($updated) {
            $this->db->saveUsers($users);
            return true;
        }
        return false;
    }

    // Delete user
    public function delete() {
        $users = $this->db->getUsers();
        $new_users = [];
        $deleted = false;
        
        foreach ($users as $user) {
            if ($user['id'] != $this->id) {
                $new_users[] = $user;
            } else {
                $deleted = true;
            }
        }
        
        if ($deleted) {
            $this->db->saveUsers($new_users);
            return true;
        }
        return false;
    }

    // Check if username exists
    public function usernameExists() {
        $users = $this->db->getUsers();
        foreach ($users as $user) {
            if ($user['username'] === $this->username) {
                return true;
            }
        }
        return false;
    }

    // Check if email exists
    public function emailExists() {
        $users = $this->db->getUsers();
        foreach ($users as $user) {
            if ($user['email'] === $this->email) {
                return true;
            }
        }
        return false;
    }

    // Login verification
    public function login($username, $password) {
        $users = $this->db->getUsers();
        
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                if (password_verify($password, $user['password'])) {
                    $this->id = $user['id'];
                    $this->username = $user['username'];
                    $this->full_name = $user['full_name'];
                    $this->email = $user['email'];
                    return true;
                }
            }
        }
        return false;
    }
}

// Custom iterator class for users array
class UserArrayIterator {
    private $array;
    private $position = 0;
    
    public function __construct($array) {
        $this->array = $array;
    }
    
    public function fetchAll($type) {
        return $this->array;
    }
    
    public function fetch($type) {
        if ($this->position < count($this->array)) {
            return $this->array[$this->position++];
        }
        return false;
    }
    
    // Add method to get count
    public function rowCount() {
        return count($this->array);
    }
    
    // Add method to get all data as array
    public function getAll() {
        return $this->array;
    }
}
?>