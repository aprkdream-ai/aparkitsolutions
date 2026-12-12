<?php

namespace App\Http\Requests;

use App\Support\Content;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/** Same protections as the contact form (captcha, consent, cleaning), with the project brief's fields. */
class ProjectBriefRequest extends ContactRequest
{
    public const FILE_TYPES = 'pdf,doc,docx,xls,xlsx,png,jpg,jpeg,webp,txt';

    protected array $cleaned = [
        'name', 'email', 'phone', 'company', 'country', 'existing_site', 'project_type', 'industry', 'challenge', 'solution',
        'integrations', 'budget', 'timeline', 'requirements',
    ];

    public function rules(): array
    {
        return Arr::only(parent::rules(), ['name', 'email', 'phone', 'company', 'budget', 'consent', 'captcha']) + [
            'project_type' => ['required', 'string', Rule::in(array_keys(config('site.contact.project_types')))],
            'industry' => ['nullable', 'string', Rule::in(Content::industries()->keys()->push('other')->all())],
            'challenge' => ['required', 'string', 'min:20', 'max:3000'],
            'solution' => ['nullable', 'string', 'max:3000'],
            'integrations' => ['nullable', 'string', 'max:1000'],
            'timeline' => ['nullable', 'string', Rule::in(config('site.contact.timelines'))],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'country' => ['nullable', 'string', 'max:80', 'not_regex:/https?:\/\//i'],
            'existing_site' => ['nullable', 'string', 'max:200', 'regex:/^(https?:\/\/)?[\w\-]+(\.[\w\-]+)+([\/?#]\S*)?$/iu'],
            'attachments' => ['nullable', 'array', 'max:3'],
            // Checked by content (mimes) and by file name (extensions)
            'attachments.*' => ['file', 'max:4096', 'mimes:'.self::FILE_TYPES, 'extensions:'.self::FILE_TYPES],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'project_type.required' => 'Please choose the type of project.',
            'existing_site.regex' => 'Please enter a website address such as example.com.',
            'attachments.max' => 'Please attach no more than three files.',
            'attachments.*.uploaded' => 'A file could not be uploaded. Please keep each file under 4 MB.',
            'attachments.*.max' => 'Each file must be 4 MB or smaller.',
            'attachments.*.mimes' => 'Please attach PDF, Word, Excel, text, or image files only.',
            'attachments.*.extensions' => 'Please attach PDF, Word, Excel, text, or image files only.',
            'challenge.required' => 'Please describe the business challenge.',
            'challenge.min' => 'Please tell us a little more about the challenge (at least 20 characters).',
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + ['project_type' => 'project type', 'challenge' => 'business challenge'];
    }
}
