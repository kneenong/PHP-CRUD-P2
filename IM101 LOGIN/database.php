<?php
class Database {
    private $data_file = "data/users.json";
    
    public function getConnection() {
        return $this;
    }
    
    public function getUsers() {
        if (!file_exists($this->data_file)) {
            $this->createDefaultUsers();
        }
        $json = file_get_contents($this->data_file);
        return json_decode($json, true);
    }
    
    public function saveUsers($users) {
        $dir = dirname($this->data_file);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($this->data_file, json_encode($users, JSON_PRETTY_PRINT));
    }
    
    private function createDefaultUsers() {
        $users = [
            [
                'id' => 1,
                'full_name' => 'Admin User',
                'email' => 'admin@example.com',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->saveUsers($users);
    }
}
?>