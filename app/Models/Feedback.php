<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    //
    protected $table = 'feedback';
    
    public function feedbackSubmit() {
        return $this->belongsTo(FeedbackSubmit::class, 'feedback_id');
    }
}
