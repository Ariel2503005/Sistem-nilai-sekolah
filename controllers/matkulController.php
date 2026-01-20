<?php
require_once "../models/Matkul.php";
require_once "../helpers/response.php";

class MatkulController {
    private $matkul;
    public function __construct($db){ $this->matkul=new Matkul($db); }

    public function index(){ jsonResponse($this->matkul->getAll()); }
    public function show($id){ 
        $data=$this->matkul->getById($id);
        $data?jsonResponse($data):jsonResponse(["message"=>"Not found"],404);
    }
    public function store($data){
        if(!$data['nama']||!$data['kode']) jsonResponse(["message"=>"Invalid data"],422);
        $this->matkul->create($data['nama'],$data['kode'],$data['deskripsi']??'');
        jsonResponse(["message"=>"Mata Kuliah created"]);
    }
    public function update($id,$data){
        $this->matkul->update($id,$data['nama'],$data['kode'],$data['deskripsi']??'');
        jsonResponse(["message"=>"Mata Kuliah updated"]);
    }
    public function destroy($id){
        $this->matkul->delete($id);
        jsonResponse(["message"=>"Mata Kuliah deleted"]);
    }
}
