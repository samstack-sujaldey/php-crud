<?php
namespace App\Models;
use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    
    // These are the fields the frontend is allowed to insert into the database
    protected $allowedFields = ['name', 'email', 'course'];
}