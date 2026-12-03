<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Models\CMS\Home;

class HomeController extends SectionController
{
    protected string $modelClass = Home::class;
    protected string $page = 'home';
    protected array $sections = ['card_1', 'card_2', 'card_3', 'card_4'];
    protected array $titleSections = ['card_1', 'card_2', 'card_3', 'card_4'];
}
