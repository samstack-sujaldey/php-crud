<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\StudentModel;

class StudentController extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        $model = new StudentModel();
        return $this->respond($model->findAll());
    }

    public function create()
    {
        $model = new StudentModel();

        $data = [
            'name'   => $this->request->getVar('name'),
            'email'  => $this->request->getVar('email'),
            'course' => $this->request->getVar('course')
        ];

        $model->insert($data);

        // Send a success response back
        $response = [
            'status'   => 201,
            'message'  => 'Student added successfully!'
        ];
        return $this->respondCreated($response);
    }

    public function delete($id = null)
    {
        $model = new StudentModel();

        $student = $model->find($id);

        if (!$student) {
            return $this->failNotFound("Student not found with id : " . $id);
        }

        if ($model->delete($id)) {
            return $this->respondDeleted([
                'status' => 200,
                'message' => 'Student deleted successfully'
            ]);
        }

        return $this->failServerError('Could not delete student record.');
    }

    public function update($id = null)
    {
        $model = new StudentModel();

        $student = $model->find($id);

        if (!$student) {
            return $this->failNotFound("Student not found with id : " . $id);
        }

        $input = $this->request->getRawInput();

        $data = [
            'name' => $input['name'] ?? $student['name'],
            'email' => $input['email'] ?? $student['email'],
            'course' => $input['course'] ?? $student['course'],
        ];

        if ($model->update($id, $data)) {
            return $this->respondUpdated([
                'status' => 200,
                'message' => 'Student updated successfully',
            ]);
        }

        return $this->failServerError('Failed to update student record');
    }
}
