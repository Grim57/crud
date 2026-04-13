<?php
namespace Crud\Controllers;

use Crud\Models\Record;
use Crud\Views\RecordView;

class RecordController
{
    public function get()
    {
        $model = new Record();
        
        if (isset($_GET['action'])) {
            if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
                $model->delete($_GET['id']);
                header('Location: ?');
                exit;
            }
            if ($_GET['action'] === 'edit' || $_GET['action'] === 'insert') {
                $rec = ($_GET['action'] === 'edit') ? $model->loadRecord($_GET['id']) : null;
                return RecordView::getForm($rec);
            }
        }
        
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
        return $this->getAll($page);
    }

    public function getAll(int $page = 1)
    {
        $model = new Record();
        $data = $model->loadData($page);
        $pagination = [
            'current' => $page,
            'total' => $model->getTotalPages(),
            'count' => $model->getTotalCount()
        ];
        return RecordView::getTemplate($data, $pagination);
    }

    public function post()
    {
        $model = new Record();
        $id = $_POST['id'] ?? null;
        $model->saveRecord($id);
        header('Location: ?');
        exit;
    }
}