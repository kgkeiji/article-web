<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Http\Controllers\Controller;
use App\Laravel\Models\CMS\About;
use App\Laravel\Requests\Backoffice\CmsPageRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class AboutController extends Controller

{
    public function __construct()
    {
        $this->data['sections'] = [
            'heading' => [
                'label' => 'Heading',
                'description' => 'The title and introductory text at the top of the About page.',
                'title' => 'About Us',
                'title_section' => 'heading',
                'content_section' => 'heading',
                'content' => 'Manage, organize, and publish articles with ease.',
                'icon' => 'bi-type',
            ],
            'intro' => [
                'label' => 'Intro',
                'description' => 'The introduction to the team.',
                'content_section' => 'intro',
                'content' =>
                'We are a team of passionate developers dedicated to creating amazing web applications with Laravel.',
                'icon' => 'bi-people',
            ],
            'body' => [
                'label' => 'Body',
                'description' => 'The main description of the platform.',
                'content_section' => 'body',
                'content' =>
                'TheArticle is a platform dedicated to sharing knowledge, exploring ideas, and bringing meaningful stories to readers. We believe that every article has the power to inform, inspire, and spark conversations. Our goal is to make discovering and sharing valuable content a simple and enjoyable experience. Whether you are looking for fresh perspectives, informative reads, or interesting topics, TheArticle brings stories together in one place.',
                'icon' => 'bi-book',
            ],
            'mission' => [
                'label' => 'Our Mission',
                'description' => 'The mission statement shown at the bottom of the page.',
                'content_section' => 'mission',
                'content' =>
                'We aim to create a space where information is accessible, ideas are celebrated, and stories can reach the people who need them. Through thoughtful content and a seamless reading experience, we strive to make every visit worthwhile.',
                'icon' => 'bi-bullseye',
            ],
        ];
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Backoffice About Page';
        $this->data['aboutSections'] = About::latestActiveBySection();

        return view('backoffice.cms.about', $this->data);
    }

    public function store(CmsPageRequest $request)
    {
        DB::transaction(function () use ($request) {
            $heading = About::latestActiveForSection('heading') ?? new About([
                'section' => 'heading',
                'is_active' => true,
            ]);
            $heading->title = $request->input('title.heading');
            $heading->content = $request->input('answer.heading');
            $heading->save();

            foreach (['intro', 'body', 'mission'] as $section) {
                $record = About::latestActiveForSection($section) ?? new About([
                    'section' => $section,
                    'is_active' => true,
                ]);
                $record->content = $request->input('answer.' . $section);
                $record->save();
            }
        });

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Successfully updated About page.');

        return redirect()->route('backoffice.cms.about.index');
    }
}
