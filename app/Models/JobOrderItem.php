<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOrderItem extends Model
{
    protected $fillable = [
        'job_order_id', 'test_parameter_id', 'lab_reference_number', 'sample_description', 
        'price', 'status', 'reason', 'result', 'received_at', 'released_at'];
        
        public function jobOrder(){
            return $this->belongsTo(JobOrder::class);
        }
        public function testParameter(){
            return $this->belongsTo(TestParameter::class);
        }
        public function tester(){
            return $this->belongsTo(User::class, 'tested_by', 'id');
        }
    
}
