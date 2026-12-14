<?php

use App\Models\ContentEntry;
use App\Support\Cms;
use Illuminate\Database\Migrations\Migration;

/** Copies case-study fields from content/projects.php into portfolio entries. Only empty fields are filled. */
return new class extends Migration
{
    public function up(): void
    {
        $files = require base_path('content/projects.php');
        foreach (ContentEntry::where('collection', 'projects')->get() as $entry) {
            $data = $entry->data;
            foreach (['challenge', 'solution', 'image'] as $field) {
                if (empty($data[$field]) && ! empty($files[$entry->slug][$field])) {
                    $data[$field] = $files[$entry->slug][$field];
                }
            }
            if ($data !== $entry->data) {
                $entry->update(['data' => $data]);
            }
        }
        Cms::flush();
    }
};
