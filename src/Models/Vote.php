<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $table = 'contensio_qa_votes';

    public $timestamps = false;

    protected $fillable = [
        'votable_type', 'votable_id', 'user_id', 'ip_address', 'value', 'created_at',
    ];

    protected $casts = [
        'value'      => 'integer',
        'created_at' => 'datetime',
    ];
}
