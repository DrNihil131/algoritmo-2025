<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\TaskModel;

class Tasks extends Controller
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $taskModel = new TaskModel();
        $tasks = $taskModel->where('user_id', $session->get('user_id'))
                           ->orderBy('created_at', 'DESC')
                           ->findAll();

        $data = [
            'title' => 'Mis tareas',
            'tasks' => $tasks
        ];

        echo view('tasks/index', $data);
    }

    public function create()
    {
        helper(['form']);
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = ['description' => 'required|min_length[3]'];

            if ($this->validate($rules)) {
                $taskModel = new TaskModel();
                $taskModel->save([
                    'description' => $this->request->getVar('description'),
                    'user_id' => $session->get('user_id')
                ]);

                return redirect()->to('/tasks')->with('success', 'Tarea creada correctamente');
            }
        }

        echo view('tasks/create');
    }

    public function edit($id)
    {
        helper(['form']);
        $session = session();
        $taskModel = new TaskModel();
        $task = $taskModel->find($id);

        if (!$task || $task['user_id'] != $session->get('user_id')) {
            return redirect()->to('/tasks');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = ['description' => 'required|min_length[3]'];

            if ($this->validate($rules)) {
                $taskModel->update($id, [
                    'description' => $this->request->getVar('description')
                ]);
                return redirect()->to('/tasks')->with('success', 'Tarea actualizada correctamente');
            }
        }

        echo view('tasks/edit', ['task' => $task]);
    }

    public function delete($id)
    {
        $session = session();
        $taskModel = new TaskModel();
        $task = $taskModel->find($id);

        if ($task && $task['user_id'] == $session->get('user_id')) {
            $taskModel->delete($id);
        }

        return redirect()->to('/tasks')->with('success', 'Tarea eliminada');
    }
}