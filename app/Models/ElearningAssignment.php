<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ElearningAssignment extends Model
{
    protected $fillable = ['title', 'file_path', 'external_link', 'description', 'due_date', 'teacher_name'];
}