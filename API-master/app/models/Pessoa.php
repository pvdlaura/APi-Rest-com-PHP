<?php

require_once __DIR__ . '/../core/Database.php';

class Pessoa {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM julia")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOne($id) {
        $stmt = $this->db->prepare("SELECT * FROM julia WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO julia (nome, idade, altura, cor_cabelo, cor_olho) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nome'],
            $data['idade'],
            $data['altura'],
            $data['cor_cabelo'],
            $data['cor_olho']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE julia SET nome=?, idade=?, altura=?, cor_cabelo=?, cor_olho=? WHERE id=?");
        return $stmt->execute([
            $data['nome'],
            $data['idade'],
            $data['altura'],
            $data['cor_cabelo'],
            $data['cor_olho'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM julia WHERE id=?");
        return $stmt->execute([$id]);
    }
}