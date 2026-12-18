<?php

namespace controller;

use dao\ControlDao;
use view\ControlView;
use view\DefaultView;

/**
 * Controller for material controls.
 */
class ControlCtrl extends Controller
{
    /**
     * Dispatches incoming HTTP requests.
     */
    public function __construct()
    {
        parent::__construct();

        if ($this->method == 'GET' && $this->action == '') {
            $this->listAll();
        } else {
            $view = new DefaultView();
            $view->error404();
        }
    }

    /**
     * Displays all controls.
     */
    public function listAll(): void
    {
        $dao = new ControlDao();

        $controls_list = $dao->readAll();

        $view = new ControlView();

        $view->listAll($controls_list);
    }
}
