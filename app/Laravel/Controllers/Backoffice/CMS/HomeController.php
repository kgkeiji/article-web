<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Http\Controllers\Controller;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Requests\Backoffice\CmsPageRequest;
use App\Laravel\Requests\PageRequest;
use DB;

class HomeController extends Controller

{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['sections'] = [
            'card_1' => [
                'label' => 'Card 1',
                'description' => 'Manage the title and content for homepage card 1.',
                'title' => 'Content Creation',
                'content' => 'Create, edit, and publish articles effortlessly with an organized content management system.',
                'icon' => 'bi-pencil-square',
            ],
            'card_2' => [
                'label' => 'Card 2',
                'description' => 'Manage the title and content for homepage card 2.',
                'title' => 'Fresh Experience',
                'content' => 'Keep your website engaging with regularly updated articles and fresh content.',
                'icon' => 'bi-stars',
            ],
            'card_3' => [
                'label' => 'Card 3',
                'description' => 'Manage the title and content for homepage card 3.',
                'title' => 'Great Community',
                'content' => 'Build stronger connections with your audience through informative and engaging articles.',
                'icon' => 'bi-people',
            ],
            'card_4' => [
                'label' => 'Card 4',
                'description' => 'Manage the title and content for homepage card 4.',
                'title' => 'Modern Design',
                'content' => 'Enjoy a clean, user-friendly, and responsive interface designed for seamless content management',
                'icon' => 'bi-palette',
            ],
        ];

        $this->data['page_title'] = 'Backoffice Home Page';
        $this->data['homeSections'] = Home::latestActiveBySection();
        return view('backoffice.cms.home', $this->data);
    }

    public function store(CmsPageRequest $request)
    {
        $sections = ['card_1', 'card_2', 'card_3', 'card_4'];

        DB::beginTransaction();

        try {
            foreach ($sections as $section) {
                $record = Home::latestActiveForSection($section) ?? new Home([
                    'section' => $section,
                    'is_active' => true,
                ]);
                $record->title = $request->input('title.' . $section);
                $record->content = $request->input('answer.' . $section);
                $record->save();
            }

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Successfully updated section content.");
            return redirect()->route('backoffice.cms.home.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back();
        }
    }
}
