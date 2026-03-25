<?php

require_once __DIR__ . '/../models/Pessoa.php';

class PessoaController {

    private $model;

    public function __construct() {
        $this->model = new Pessoa();
    }

    public function get() {
        echo json_encode($this->model->getAll());
    }

    public function getOne($id) {
        echo json_encode($this->model->getOne($id));
    }

    public function post() {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->model->create($data);
        echo json_encode(["msg" => "Criado com sucesso"]);
    }

    public function put($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->model->update($id, $data);
        echo json_encode(["msg" => "Atualizado com sucesso"]);
    }

    public function delete($id) {
        $this->model->delete($id);
        echo json_encode(["msg" => "Deletado com sucesso"]);
    }
}