<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct($db){ $this->conn=$db; }

    public function findByUsername($username){
        $stmt = $this->conn->prepare("SELECT u.id, u.username, u.password, r.role_name as role FROM users u JOIN roles r ON u.role_id=r.id WHERE u.username=? LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll(){
        $sql="SELECT u.id,u.username,r.role_name as role,u.email,u.created_at FROM users u JOIN roles r ON u.role_id=r.id";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt=$this->conn->prepare("SELECT u.id,u.username,r.role_name as role,u.email FROM users u JOIN roles r ON u.role_id=r.id WHERE u.id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $password, $role_name){
 
    $stmt = $this->conn->prepare("SELECT id FROM roles WHERE role_name = ?");
    $stmt->execute([$role_name]);
    $role = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$role) {
        throw new Exception("Role '$role_name' tidak ditemukan");
    }

    $role_id = $role['id'];
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO {$this->table} (username, password, role_id) VALUES (?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$username, $hash, $role_id]);
}


    public function update($id,$username,$role_id){
        $stmt=$this->conn->prepare("UPDATE users SET username=?,role_id=? WHERE id=?");
        return $stmt->execute([$username,$role_id,$id]);
    }

    public function updatePassword($id,$password){
        $hash=password_hash($password,PASSWORD_DEFAULT);
        $stmt=$this->conn->prepare("UPDATE users SET password=? WHERE id=?");
        return $stmt->execute([$hash,$id]);
    }

    public function delete($id){
        $stmt=$this->conn->prepare("DELETE FROM users WHERE id=?");
        return $stmt->execute([$id]);
    }
}
