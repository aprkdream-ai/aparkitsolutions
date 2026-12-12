<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminSchema;
use App\Support\Cms;
use App\Support\Content;
use App\Support\LegalText;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function settings()
    {
        return view('admin.settings', ['groups' => AdminSchema::settings(), 'builtIn' => collect(['privacy', 'terms', 'cookies'])->mapWithKeys(fn ($p) => ['legal.'.$p => LegalText::builtIn($p)])->all()]);
    }

    public function updateSettings(Request $request)
    {
        $fields = collect(AdminSchema::settings())->collapse()->all();
        $names = collect($fields)->mapWithKeys(fn ($f, $n) => ['f.'.str_replace('.', '__', $n) => mb_strtolower($f[1])])->all();
        $request->validate(AdminSchema::rules($fields), [], $names);

        foreach ($fields as $key => $field) {
            $value = AdminSchema::fromInput($field, $request->input('f.'.str_replace('.', '__', $key)));
            if (str_starts_with($key, 'legal.') && $value === LegalText::builtIn(Str::after($key, '.'))) {
                $value = null; // unchanged: keep the built-in page, which follows the cookie settings
            }
            Cms::put('site.'.$key, $value, Cms::baseline($key));
        }
        Cms::flush();

        return back()->with('saved', 'Settings saved.');
    }

    public function texts(string $page)
    {
        return view('admin.texts', ['page' => $page, 'texts' => $this->pageTexts($page)]);
    }

    public function updateTexts(Request $request, string $page)
    {
        $request->validate(['t' => ['required', 'array'], 't.*' => ['nullable', 'string', 'max:3000']]);

        foreach ($this->pageTexts($page) as $key => $default) {
            $value = trim(str_replace("\r\n", "\n", (string) $request->input('t.'.Str::after($key, '.'))));
            Cms::put('txt.'.$key, $value === '' ? $default : $value, $default); // empty restores the default
        }
        Cms::flush();

        return back()->with('saved', 'Texts saved.');
    }

    protected function pageTexts(string $page): array
    {
        $texts = array_filter(require Content::path('texts.php'), fn ($k) => str_starts_with($k, $page.'.'), ARRAY_FILTER_USE_KEY);
        abort_if(! $texts, 404);

        return $texts;
    }
}
