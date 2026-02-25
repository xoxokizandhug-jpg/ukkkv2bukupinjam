<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'log_type',
        'activity',
        'description',
        'module',
        'performed_by',
        'performed_by_type',
        'target_id',
        'target_type',
        'metadata',
        'ip_address'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    public function performedBy()
    {
        if ($this->performed_by_type === 'admin') {
            return $this->belongsTo(Admin::class, 'performed_by');
        } else {
            return $this->belongsTo(Member::class, 'performed_by');
        }
    }

    public function target()
    {
        if ($this->target_type === 'admin') {
            return $this->belongsTo(Admin::class, 'target_id');
        } else {
            return $this->belongsTo(Member::class, 'target_id');
        }
    }
}
