<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// The class name matches your file.
// For best practices, consider renaming the file to EmailCampaign.php
// and the class to EmailCampaign.
class email_campaings extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subject',
        'body',
        'recipients',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'recipients' => 'array',
    ];

    // It's good practice to explicitly set the table name
    // if the model name doesn't follow convention.
    protected $table = 'email_campaigns';
}
