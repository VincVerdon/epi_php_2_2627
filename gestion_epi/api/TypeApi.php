<?php
namespace api;
use dao\TypeDao;
use model\Type;

/**
 * API REST proposant l'accès aux types de matériel
 *
 * Routes : GET /types, GET /types/{id}, POST /types,
 * PUT /types/{id}, DELETE /types/{id}
 *
 * @author Samson HOUNDEGLA
 * @version 20261216
 */
class TypeApi extends Api {
    
    /**
     * Constructeur classe TypeApi
     * Sert de routeur pour les différentes actions
     * En fonction de la méthode et des options
     */
    public function __construct() {
        
        //Appel constructeur classe mère Api
        //Un corps JSON absent ou invalide provoque une TypeError dans Api
        try {
            parent::__construct();
        } catch (\TypeError $e) {
            $this->sendError(400, 'Invalid JSON body');
            return;
        }
        
        /**
         * l'option doit être un id. On tente la transformation
         * @warning Code sensible aux attaques
         * @todo Attention prévoir de protéger le code des injections !
         */
        $id = (int) $this->option;
        
        //we decide what to do with the request
        if ($this->method=='GET' && $this->option=='') {
            $this->listAll();
        } elseif ($this->method=='GET' && $id!=0) {
            $this->listOne($id);
        } elseif ($this->method=='POST') {
            $this->addOne();
        } elseif ($this->method=='PUT') {
            $this->updateOne($id);
        } elseif ($this->method=='DELETE') {
            $this->deleteOne($id);
        } else {
            new ErrorApi();
        }
    }
    
    /**
     * Envoie une réponse d'erreur JSON avec le code HTTP demandé
     * @param int $code code HTTP (400, 404, 409...)
     * @param string $message message d'erreur renvoyé au client
     */
    private function sendError(int $code, string $message) {
        http_response_code($code);
        header("Content-Type: application/json");
        echo json_encode(array('message' => $message));
    }
    
    /**
     * Fournit la liste des types
     */
    public function listAll() {
        $dao = new TypeDao();
        $types_list = $dao->readAll();
        $json = json_encode($types_list);
        header("Content-Type: application/json");
        echo $json;
    }
    
    /**
     * Fournit un type en fonction de son id
     * @param int $id du type
     */
    public function listOne(int $id) {
        $dao = new TypeDao();
        $type = $dao->read($id);
        if ($type != null) {
            $json = json_encode($type);
            header("Content-Type: application/json");
            echo $json;
        } else {
            //no result found
            new ErrorApi();
        }
    }
    
    /**
     * Traite les données reçues pour créer un nouveau type
     * Répond 400 si le nom est absent ou vide
     */
    public function addOne() {
        $name = trim((string) ($this->data['name'] ?? ''));
        if ($name === '') {
            $this->sendError(400, 'Missing name');
            return;
        }
        $type = new Type($name);
        $dao = new TypeDao();
        $dao->create($type);
    }
    
    /**
     * Supprime un type en fonction de son id reçu
     * Répond 404 si le type n'existe pas,
     * 409 s'il est encore utilisé par un modèle
     * @param int $id du type
     */
    public function deleteOne(int $id) {
        $dao = new TypeDao();
        if ($dao->read($id) == null) {
            $this->sendError(404, 'Not Found');
            return;
        }
        try {
            $dao->delete($id);
        } catch (\DomainException $e) {
            $this->sendError(409, 'Type is still used by a model');
        }
    }
    
    /**
     * Update un type en fonction de son id reçu
     * Répond 404 si le type n'existe pas, 400 si le nom est absent
     * @param int $id du type
     */
    public function updateOne(int $id) {
        $dao = new TypeDao();
        if ($dao->read($id) == null) {
            $this->sendError(404, 'Not Found');
            return;
        }
        $name = trim((string) ($this->data['name'] ?? ''));
        if ($name === '') {
            $this->sendError(400, 'Missing name');
            return;
        }
        $dao->update(new Type($name, $id));
    }
    
}
