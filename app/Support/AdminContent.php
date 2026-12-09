<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\CeoMessage;
use App\Models\Client;
use App\Models\CoreValue;
use App\Models\FocusArea;
use App\Models\GalleryPhoto;
use App\Models\HomeItem;
use App\Models\Project;
use App\Models\Publication;
use App\Models\RelatedLink;
use App\Models\Service;
use App\Models\Slider;
use App\Models\SiteContent;
use App\Models\Team;
use App\Models\Testimony;
use App\Models\Vacancy;

/**
 * Lists edited in the admin menu: type => [heading, model, fields, photo is required (null: no photo)].
 * Fields: key => [label, input, required, longest].
 */
class AdminContent
{
    public static function types(): array
    {
        $caption = ['image_caption' => ['Photo caption (clear this when the photo shows the real project)', 'text', false, 255]];

        return [
            'slider' => ['Hero Photos (Sliders)', Slider::class, ['title' => ['Name (only for you)', 'text', true, 255]], true],
            'client' => ['Clients', Client::class, ['name' => ['Partner name', 'text', true, 255], 'url' => ['Website link (optional)', 'url', false, 255]], false],
            'principle' => ['Principles', HomeItem::class, ['title' => ['Title', 'text', true, 255], 'icon' => ['Icon', 'select', false, 30], 'summary' => ['Text', 'textarea', true, 3000]] + $caption, false],
            'offering' => ['Service Offerings', HomeItem::class, ['title' => ['Service name', 'text', true, 255], 'tag' => ['Small heading', 'text', false, 255], 'summary' => ['Summary', 'textarea', true, 3000], 'bullets' => ['Points (one per line)', 'textarea', false, 3000]] + $caption, false],
            'project' => ['Highlighted Projects', HomeItem::class, [
                'title' => ['Project name', 'text', true, 255], 'tag' => ['Label (e.g. THINK–DO)', 'text', false, 255], 'client' => ['Client and funder', 'text', false, 255],
                'category' => ['Category', 'select', true, 100], 'metric' => ['Key figure', 'text', false, 50], 'metric_label' => ['What the figure means', 'text', false, 255],
                'summary' => ['Summary', 'textarea', true, 3000], 'impact' => ['Strategic impact', 'textarea', false, 3000], 'quote' => ['Quote (optional, replaces impact)', 'textarea', false, 3000],
                'quote_author' => ['Quote author', 'text', false, 255], 'cta_label' => ['Link text (empty: the text used for all projects)', 'text', false, 255], 'note' => ['Small note (empty: the note used for all projects)', 'text', false, 255],
                'location' => ['Location', 'text', false, 255], 'period' => ['Period (e.g. 2017–2022)', 'text', false, 255], 'challenge' => ['Project page: the challenge', 'textarea', false, 5000], 'approach' => ['Project page: our approach', 'textarea', false, 5000], 'results' => ['Project page: results, one per line (Figure | What it means, or just a sentence)', 'textarea', false, 5000],
                'details' => ['Project page: full description', 'rich', false, 200000],
            ] + $caption, false],
            'publication' => ['Publications', Publication::class, [
                'title' => ['Title', 'text', true, 255], 'organization' => ['Organisation', 'text', false, 255], 'year' => ['Year', 'text', false, 20], 'type' => ['Type', 'text', false, 100],
                'summary' => ['Summary', 'textarea', false, 2000], 'link' => ['Document link', 'url', true, 2048], 'keywords' => ['Search keywords', 'text', false, 255],
            ], true],
            'testimony' => ['Testimony', Testimony::class, ['name' => ['Name', 'text', true, 255], 'position' => ['Position and organisation', 'text', true, 255], 'description' => ['What they said', 'textarea', true, 3000], 'context' => ['Occasion (only for you)', 'text', false, 255]], true],
            'projects' => ['Projects', Project::class, [
                'title' => ['Project name', 'text', true, 255], 'category' => ['Category', 'select', true, 255], 'start_date' => ['Start date', 'date', true, 10], 'end_date' => ['End date', 'date', true, 10],
                'amount_funded' => ['Amount funded', 'text', true, 255], 'client' => ['Client and funder', 'text', false, 255],
                'location' => ['Location', 'text', false, 255], 'challenge' => ['Project page: the challenge', 'textarea', false, 5000], 'approach' => ['Project page: our approach', 'textarea', false, 5000], 'results' => ['Project page: results, one per line (Figure | What it means, or just a sentence)', 'textarea', false, 5000], 'keywords' => ['Search keywords', 'text', false, 2000], 'description' => ['Description', 'rich', true, 200000],
            ], true],
            'services' => ['Services', Service::class, ['title' => ['Service name', 'text', true, 255], 'category' => ['Category', 'select', true, 255], 'keywords' => ['Search keywords', 'text', false, 2000], 'description' => ['Description', 'rich', true, 200000]], true],
            'blogs' => ['News & Updates', Blog::class, ['title' => ['Title', 'text', true, 255], 'category' => ['Category', 'select', true, 255], 'published_on' => ['Date shown on the website', 'date', true, 10], 'keywords' => ['Search keywords', 'text', false, 2000], 'description' => ['Text', 'rich', true, 200000]], true],
            'vacancies' => ['Vacancies', Vacancy::class, [
                'title' => ['Job title', 'text', true, 255], 'contract' => ['Contract type', 'select', true, 255], 'department' => ['Department', 'select', true, 255], 'report_to' => ['Reporting to', 'text', true, 255],
                'positions' => ['Number of positions', 'number', true, 9999], 'post_date' => ['Post date', 'date', true, 10], 'due_date' => ['Due date', 'date', true, 10], 'keywords' => ['Search keywords', 'text', false, 2000], 'description' => ['Description', 'rich', true, 200000],
            ], true],
            'team' => ['Team', Team::class, [
                'name' => ['Name', 'text', true, 255], 'salute' => ['Title', 'select', true, 255], 'position' => ['Position', 'text', true, 255], 'email' => ['Email (not shown on the website)', 'email', false, 255],
                'facebook' => ['Facebook', 'url', false, 255], 'twitter' => ['X (Twitter)', 'url', false, 255], 'linkedin' => ['LinkedIn', 'url', false, 255], 'instagram' => ['Instagram', 'url', false, 255], 'youtube' => ['YouTube', 'url', false, 255],
                'keywords' => ['Search keywords', 'text', false, 2000], 'description' => ['Profile', 'rich', true, 200000],
            ], true],
            'core-values' => ['Core Values', CoreValue::class, ['title' => ['Title', 'text', true, 255], 'icon' => ['Icon (Font Awesome name, e.g. fa-users)', 'text', false, 60], 'summary' => ['Summary', 'textarea', true, 3000], 'details' => ['Details', 'textarea', false, 3000]], false],
            'focus-areas' => ['Focus Areas', FocusArea::class, ['title' => ['Title', 'text', true, 255], 'icon' => ['Icon (Font Awesome name, e.g. fa-brain)', 'text', false, 60], 'summary' => ['Summary', 'textarea', true, 3000], 'details' => ['Details', 'textarea', false, 3000]], false],
            'gallery' => ['Gallery', GalleryPhoto::class, ['caption' => ['Caption', 'text', false, 255], 'project_id' => ['Project (optional; also shown on its page)', 'select', false, 20], 'home_item_id' => ['Highlighted project (optional; also shown on its page)', 'select', false, 20]], true],
            'related-links' => ['Related Links', RelatedLink::class, ['title' => ['Link text', 'text', true, 255], 'url' => ['Address (https://… or a page here, such as /projects)', 'link', true, 2048]], null],
            'ceo-message' => ['CEO Message', CeoMessage::class, ['team_id' => ['Team member', 'select', true, 20], 'message' => ['Message', 'textarea', true, 1000], 'is_active' => ['Show on the website (only one message is shown)', 'check', false, 1]], null],
        ];
    }

    /** Values that stored columns need but the form does not ask for. */
    public static function fixed(string $type): array
    {
        return match ($type) {
            'principle', 'offering', 'project' => ['type' => $type],
            'slider' => ['group' => 'home'],
            'ceo-message' => ['scroll_trigger_percent' => 30],
            default => [],
        };
    }

    /** @return array<string, string> saved value => label */
    public static function choices(string $type, string $key): array
    {
        $used = fn (string $column) => static::types()[$type][1]::query()->where(array_intersect_key(static::fixed($type), ['type' => 1]))->distinct()->pluck($column)->all();
        $list = fn (string $text) => SiteContent::choices($text, ...$used($key));
        $values = match ("$type.$key") {
            'principle.icon' => HomeItem::ICONS,
            'project.category' => $list('project_filters'),
            'projects.category' => $list('project_categories'),
            'services.category' => $list('service_categories'),
            'blogs.category' => $list('news_categories'),
            'vacancies.contract' => $list('vacancy_contracts'),
            'vacancies.department' => $list('vacancy_departments'),
            'team.salute' => $list('team_titles'),
            'gallery.project_id' => Project::orderBy('sort_order')->pluck('title', 'id')->all(),
            'gallery.home_item_id' => HomeItem::ofType('project')->pluck('title', 'id')->all(),
            'ceo-message.team_id' => Team::orderBy('sort_order')->pluck('name', 'id')->all(),
        };

        return array_is_list($values) ? array_combine($values, $values) : $values;
    }

    /** One line under the title of each admin screen. */
    public const ABOUT = [
        'Dashboard' => 'Visits and searches on the website.',
        'Users' => 'People who can sign in to this admin, their roles and passwords.',
        'Social Media' => 'Links to your social media pages. Switched-on pages show as icons on the website.',
        'Roles & Permissions' => 'Roles decide which admin screens a user can open and change.',
        'Hero Photos (Sliders)' => 'Photos and headline at the top of the home page.',
        'Clients' => 'Partner logos and names.',
        'Who We Are' => 'The Who we are section of the home page.',
        'Principles' => 'Cards in the Who we are section.',
        'Service Offerings' => 'Service cards on the home page.',
        'Highlighted Projects' => 'Project cards and key figures on the home page.',
        'Gallery' => 'Photo gallery on the home page.',
        'Testimony' => 'What partners say.',
        'About Us' => 'Who We Are page, photos and website logo.',
        'Core Values' => 'Core values on the Who We Are page.',
        'Focus Areas' => 'Focus areas on the Who We Are page.',
        'CEO Message' => 'Leadership message on the Who We Are page.',
        'Team' => 'Team members and their profiles.',
        'Services' => 'The Services pages.',
        'Projects' => 'The project archive.',
        'Publications' => 'Resources and publications.',
        'News & Updates' => 'News posts.',
        'Vacancies' => 'Open positions.',
        'Contact us' => 'Address, phone, social links and map.',
        'Business Inquiries' => 'Messages and call requests from visitors.',
        'Live Chat' => 'Conversations with visitors.',
        'Related Links' => 'Links shown in the website footer.',
        'General Settings' => 'Header, footer, search engines and icons.',
        'Maintenance' => 'Take pages or the whole website offline.',
    ];

    /** Side menu: heading => [label => [url, icon]]. */
    /** The admin menu: heading => [label => [url, icon, permission]]. Every link is one permission. */
    public static function menu(): array
    {
        $list = fn (string $type, string $icon) => [route('admin.content', $type), $icon, 'content.'.$type];
        $page = fn (string $name, string $icon) => [route('admin.'.$name), $icon, 'admin.'.$name];

        return [
            '' => ['Dashboard' => $page('dashboard', 'layout-dashboard')],
            'Home page' => [
                'Hero Photos (Sliders)' => $list('slider', 'images'), 'Clients' => $list('client', 'handshake'), 'Who We Are' => $page('who-we-are', 'building-2'), 'Principles' => $list('principle', 'sparkles'),
                'Service Offerings' => $list('offering', 'briefcase'), 'Highlighted Projects' => $list('project', 'star'), 'Gallery' => $list('gallery', 'image'), 'Testimony' => $list('testimony', 'quote'),
            ],
            'Pages' => [
                'About Us' => [route('admin.about'), 'users', 'admin.about'], 'Core Values' => $list('core-values', 'heart'), 'Focus Areas' => $list('focus-areas', 'target'), 'CEO Message' => $list('ceo-message', 'message-square-quote'), 'Team' => $list('team', 'user-round'),
                'Services' => $list('services', 'wrench'), 'Projects' => $list('projects', 'folder-kanban'), 'Publications' => $list('publication', 'book-open'), 'News & Updates' => $list('blogs', 'newspaper'), 'Vacancies' => $list('vacancies', 'badge-check'),
            ],
            'Contact' => ['Contact us' => $page('contacts', 'phone'), 'Social Media' => $page('social-media', 'share-2'), 'Business Inquiries' => $page('business-inquiries', 'inbox'), 'Live Chat' => $page('chat', 'messages-square')],
            'Users & access' => ['Users' => $page('users', 'user-cog'), 'Roles & Permissions' => $page('roles', 'shield-check')],
            'System' => ['Related Links' => $list('related-links', 'link'), 'General Settings' => $page('settings', 'settings'), 'Maintenance' => $page('maintenance', 'construction')],
        ];
    }

    /** Admin menu screens that control a part of the website: name => url. */
    public static function screens(string $part): array
    {
        $items = fn (string $type) => route('admin.content', ['type' => $type, 'texts' => 1]);
        $screen = fn (string $name) => route('admin.'.$name, ['texts' => 1]);

        return match ($part) {
            'hero' => ['Hero' => $items('slider'), 'Logo' => $screen('about'), 'Header' => $screen('settings')],
            'logos' => ['Clients' => $items('client')],
            'who' => ['Who We Are' => $screen('who-we-are'), 'Principles' => $items('principle')],
            'services' => ['Service Offerings' => $items('offering')],
            'projects' => ['Highlighted Projects' => $items('project')],
            'gallery' => ['Gallery' => $items('gallery')],
            'resources' => ['Publications' => $items('publication')],
            'testimonials' => ['Testimony' => $items('testimony')],
            'news' => ['News & Updates' => $items('blogs')],
            'contact' => ['Contact us' => $screen('contacts'), 'Forms' => $screen('business-inquiries')],
            'footer' => ['Footer' => $screen('settings'), 'Related Links' => $items('related-links')],
        };
    }
}
