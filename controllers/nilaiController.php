<?php
require_once "../models/Nilai.php";
require_once "../helpers/response.php";

class NilaiController {
    private $nilai;
    public function __construct($db){ $this->nilai = new Nilai($db); }

    public function index(){ jsonResponse($this->nilai->getAll()); }
    public function show($id){
        $data = $this->nilai->getById($id);
        $data?jsonResponse($data):jsonResponse(["message"=>"Not found"],404);
    }

    public function store($data){
        if(!$data['user_id'] || !$data['matkul_id'] || !isset($data['nilai_angka'])) jsonResponse(["message"=>"Invalid data"],422);
        $this->nilai->create($data['user_id'],$data['matkul_id'],$data['nilai_angka']);
        jsonResponse(["message"=>"Nilai created"]);
    }

    public function update($id,$data){
        if(!isset($data['nilai_angka'])) jsonResponse(["message"=>"Invalid data"],422);
        $this->nilai->update($id,$data['nilai_angka']);
        jsonResponse(["message"=>"Nilai updated"]);
    }

    public function destroy($id){
        $this->nilai->delete($id);
        jsonResponse(["message"=>"Nilai deleted"]);
    }
}
