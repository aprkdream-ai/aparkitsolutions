<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\Seo;

class ServiceController extends Controller
{
    public function index()
    {
        return view('services.index', [
            'seo' => Seo::make(
                txt('seo.software-server-devops-services'),
                txt('seo.custom-software-saas-erp-crm-and'),
                ['breadcrumbs' => ['Services' => null]]
            ),
            'services' => Content::services(),
            'groups' => Content::serviceGroups(),
        ]);
    }

    public function show(string $slug)
    {
        $service = Content::find('services', $slug) ?? abort(404);

        return empty($service['root']) ? $this->page($service) : redirect(service_url($service), 301);
    }

    /** Services that live at the site root, e.g. /server-management. */
    public function landing(string $slug)
    {
        $service = Content::find('services', $slug) ?? abort(404);

        return empty($service['root']) ? redirect(service_url($service), 301) : $this->page($service);
    }

    protected function page(array $service)
    {
        $slug = $service['slug'];
        $projects = Content::projects()->filter(fn ($p) => in_array($slug, $p['services'] ?? []))->take(3);
        if ($projects->isEmpty()) {
            $projects = collect($service['work']['projects'] ?? [])->map(fn ($p) => Content::find('projects', $p))->filter();
        }

        $seo = Seo::make($service['meta_title'], $service['meta_description'], [
            'breadcrumbs' => ['All Services' => route('services.index'), $service['title'] => null],
        ])->schema([
            '@type' => 'Service',
            'name' => $service['title'],
            'description' => $service['meta_description'],
            'serviceType' => $service['title'],
            'url' => service_url($service),
            'provider' => Seo::organization(),
        ]);
        if ($service['draft']) {
            $seo->noindex();
        }

        return view('services.show', [
            'seo' => $seo,
            'service' => $service,
            'related' => collect($service['related'] ?? [])->map(fn ($s) => Content::find('services', $s))->filter(),
            'projects' => $projects,
            'posts' => Content::posts()->filter(fn ($p) => in_array($slug, $p['services']))->take(3),
            'solutions' => Content::solutions()->filter(fn ($s) => $s['services']->contains('slug', $slug))->take(3),
        ]);
    }
}
