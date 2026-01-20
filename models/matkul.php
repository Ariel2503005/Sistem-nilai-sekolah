<?php
class Matkul {
    private $conn;
    private $table = "mata_kuliah";

    public function __construct($db) { $this->conn = $db; }

    public function getAll() {
        return $this->conn->query("SELECT * FROM {$this->table}")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nama, $kode, $deskripsi) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama,kode,deskripsi) VALUES (?,?,?)");
        return $stmt->execute([$nama,$kode,$deskripsi]);
    }

    public function update($id,$nama,$kode,$deskripsi){
        $stmt=$this->conn->prepare("UPDATE {$this->table} SET nama=?, kode=?, deskripsi=? WHERE id=?");
        return $stmt->execute([$nama,$kode,$deskripsi,$id]);
    }

    public function delete($id){
        $stmt=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }
}
