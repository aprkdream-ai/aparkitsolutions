<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Enquiry extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'won' => 'Won', 'closed' => 'Closed'];

    public const FORMS = ['contact' => 'Contact form', 'project_brief' => 'Project brief', 'server_enquiry' => 'Server enquiry'];

    protected $guarded = ['id'];

    protected $casts = ['data' => 'array', 'read_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleting(fn (Enquiry $e) => Storage::disk('local')->delete(array_column($e->data['attachments'] ?? [], 'path')));
    }

    public static function record(array $data, ?string $at = null): static
    {
        $enquiry = new static(['form' => $data['form'] ?? 'contact', 'name' => $data['name'], 'email' => $data['email'], 'data' => $data]);
        if ($at) {
            $enquiry->created_at = $at;
        }
        $enquiry->save();

        return $enquiry;
    }
}
