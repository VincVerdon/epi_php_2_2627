<?php
namespace controller;
use dao\TypeDao;
use view\TypeView;
use model\Type;
use view\DefaultView;


/**
 * Contrôleur pour la vue TypeView
 *
 * Routeur de l'interface web des types (?route=types) :
 * liste avec panneau de saisie, ajout, modification et suppression
 * (page de confirmation puis traitement POST).
 *
 * @brief Contrôleur web de gestion des types de matériel
 * @author Samson HOUNDEGLA
 * @version 20261218
 */
class TypeCtrl extends Controller {
    
    /**
     * Constructeur du contrôleur
     * Choisit l'action à exécuter selon la méthode HTTP et le paramètre action
     */
    public function __construct() {
        
        //parent constructor call
        parent::__construct();
        
        /**
         * On tente la transformation en int pour obtenir un id
         * @warning Code sensible aux attaques
         * @todo Attention prévoir de protéger le code des injections !
         */
        $id = 0;
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
        }
        
        if ($this->method=='GET' && $this->action=='') {
            $this->listAll();
        } elseif ($this->method=='GET' && $this->action=='add') {
            $this->addForm();
        } elseif ($this->method=='GET' && $this->action=='update') {
            $this->updateForm($id);
        } elseif ($this->method=='GET' && $this->action=='delete') {
            $this->deleteForm($id);
        } elseif ($this->method=='POST' && $this->action=='add') {
            $this->addProcessing();
        } elseif ($this->method=='POST' && $this->action=='update') {
            $this->updateProcessing();
        } elseif ($this->method=='POST' && $this->action=='delete') {
            $this->deleteProcessing();
        } else {
            $view = new DefaultView();
            $view->error404();
        }
        
    }
    
    
    /**
     * Affichage de la vue donnant la liste des types
     * (le panneau de droite propose la création d'un type)
     */
    public function listAll() {
        $dao = new TypeDao();
        $view = new TypeView();
        $view->listAll($dao->readAll());
    }
    
    
    /**
     * Affichage de la liste avec le panneau de création d'un type
     */
    public function addForm() {
        $this->listAll();
    }
    
    
    /**
     * Affichage de la liste avec le panneau de modification d'un type
     * @param int $id l'id du type à modifier
     */
    public function updateForm(int $id) {
        $dao = new TypeDao();
        $type = $dao->read($id);
        if ($type != null) {
            $view = new TypeView();
            $view->listAll($dao->readAll(), $type);
        } else {
            //no result found
            $view = new DefaultView();
            $view->error404();
        }
    }
    
    
    /**
     * Affichage de la page de confirmation de suppression d'un type
     * @param int $id l'id du type à supprimer
     */
    public function deleteForm(int $id) {
        $dao = new TypeDao();
        $type = $dao->read($id);
        if ($type != null) {
            $view = new TypeView();
            $view->deleteForm($type);
        } else {
            //no result found
            $view = new DefaultView();
            $view->error404();
        }
    }
    
    
    /**
     * Traitement des données saisies dans le formulaire d'ajout d'un type
     * Génère l'écriture dans la base
     */
    public function addProcessing() {
        $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
        if ($name === '') {
            $this->notify('Le nom du type est obligatoire.', 'error');
            $this->redirect('?route=types&action=add');
        }
        
        $dao = new TypeDao();
        $dao->create(new Type($name));
        $this->notify('Type « ' . $name . ' » ajouté.');
        $this->redirect('?route=types');
    }
    
    
    /**
     * Traitement des données saisies dans le formulaire d'update d'un type
     * Génère l'écriture dans la base
     */
    public function updateProcessing() {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
        
        $dao = new TypeDao();
        if ($dao->read($id) == null) {
            $this->notify('Type introuvable.', 'error');
            $this->redirect('?route=types');
        }
        if ($name === '') {
            $this->notify('Le nom du type est obligatoire.', 'error');
            $this->redirect('?route=types&action=update&id=' . $id);
        }
        
        $dao->update(new Type($name, $id));
        $this->notify('Type « ' . $name . ' » modifié.');
        $this->redirect('?route=types');
    }
    
    
    /**
     * Traitement de la suppression d'un type
     * Si le type est encore utilisé par un modèle (clé étrangère), la
     * suppression est refusée et un message est affiché (cas du code 409 de l'API)
     */
    public function deleteProcessing() {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        
        $dao = new TypeDao();
        if ($dao->read($id) == null) {
            $this->notify('Type introuvable.', 'error');
            $this->redirect('?route=types');
        }
        
        try {
            $dao->delete($id);
            $this->notify('Type supprimé.');
        } catch (\DomainException $e) {
            $this->notify('Ce type est utilisé par un ou plusieurs modèles : impossible de le supprimer.', 'error');
        }
        $this->redirect('?route=types');
    }
    
    
    /**
     * Mémorise un message affiché au prochain chargement de page (voir header.php)
     * @param string $message le texte du message
     * @param string $type success ou error
     */
    private function notify(string $message, string $type = 'success') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['notification'] = $message;
        $_SESSION['notification_type'] = $type;
    }
    
    
    /**
     * Redirige vers une adresse puis arrête le script
     * @param string $url
     */
    private function redirect(string $url) {
        header('Location: ' . $url);
        exit;
    }
    
}
