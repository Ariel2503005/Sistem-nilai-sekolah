<?php
class Nilai {
    private $conn;
    private $table = "nilai";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Hitung grade otomatis
    private function calculateGrade($nilai) {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 70) return 'B';
        if ($nilai >= 55) return 'C';
        if ($nilai >= 40) return 'D';
        return 'E';
    }

    // CREATE nilai
    public function create($user_id, $matkul_id, $nilai_angka) {
        $grade = $this->calculateGrade($nilai_angka);
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, matkul_id, nilai_angka, grade) VALUES (?,?,?,?)");
        return $stmt->execute([$user_id, $matkul_id, $nilai_angka, $grade]);
    }

    // UPDATE nilai
    public function update($id, $nilai_angka) {
        $grade = $this->calculateGrade($nilai_angka);
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nilai_angka=?, grade=? WHERE id=?");
        return $stmt->execute([$nilai_angka, $grade, $id]);
    }


public function getAll()
{
    $sql = "SELECT n.id, n.user_id, u.username, n.matkul_id, m.nama AS matkul, n.nilai_angka, n.grade
            FROM {$this->table} n
            JOIN users u ON n.user_id = u.id
            JOIN matkul m ON n.matkul_id = m.id
            ORDER BY n.id ASC";

    return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


public function getById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT n.id, n.user_id, u.username, n.matkul_id, m.nama AS matkul, n.nilai_angka, n.grade
         FROM {$this->table} n
         JOIN users u ON n.user_id = u.id
         JOIN matkul m ON n.matkul_id = m.id
         WHERE n.id = ?"
    );
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }
}
