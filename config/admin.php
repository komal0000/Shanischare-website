<?php

use App\Models\Album;
use App\Models\Download;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Person;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;

/*
| Every admin section is described here. AdminResourceController reads this
| and builds the list, the form and the validation. Field types: text, textarea,
| editor, number, date, datetime, select, checkbox, image, images, file, password.
*/

$image = ['type' => 'image', 'label' => 'Image', 'rules' => 'nullable|image|max:5120'];
$file = ['type' => 'file', 'label' => 'Attachment (PDF, Word, Excel, image)', 'rules' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,zip|max:20480'];
$published = ['type' => 'datetime', 'label' => 'Publish date', 'rules' => 'required|date', 'help' => 'Set a future date to schedule it.'];

$post = fn (string $type, array $extra) => [
    'model' => Post::class,
    'where' => ['type' => $type],
    'search' => ['title'],
    'columns' => ['title' => 'Title', 'published_at' => 'Published'],
    'order' => ['published_at', 'desc'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'Title', 'rules' => 'required|string|max:255'],
        ...$extra,
        'published_at' => $published,
        'excerpt' => ['type' => 'textarea', 'label' => 'Short summary', 'rules' => 'nullable|string|max:500', 'help' => 'Shown in lists. Optional.'],
        'body' => ['type' => 'editor', 'label' => 'Full text', 'rules' => 'nullable|string'],
        'image' => $image,
        'attachment' => ['help' => 'Visitors can read and download it.'] + $file,
        'is_pinned' => ['type' => 'checkbox', 'label' => 'Pin to top'],
    ],
];

return [
    'resources' => [
        'notices' => ['label' => 'Notices', 'icon' => 'megaphone'] + $post('notice', [
            'category' => ['type' => 'select', 'label' => 'Category', 'rules' => 'nullable|string', 'options' => ['General', 'Admission', 'Examination', 'Result', 'Scholarship', 'Routine', 'Holiday', 'Tender', 'Vacancy']],
            'is_popup' => ['type' => 'checkbox', 'label' => 'Show as popup on the home page'],
        ]),
        'news' => ['label' => 'News', 'icon' => 'newspaper'] + $post('news', []),
        'events' => ['label' => 'Events', 'icon' => 'calendar'] + $post('event', [
            'event_date' => ['type' => 'datetime', 'label' => 'Event date and time', 'rules' => 'nullable|date'],
            'venue' => ['type' => 'text', 'label' => 'Venue', 'rules' => 'nullable|string|max:255'],
        ]),
        'programs' => [
            'label' => 'Programs', 'icon' => 'academic',
            'model' => Program::class,
            'search' => ['name', 'short_name'],
            'columns' => ['short_name' => 'Code', 'name' => 'Name', 'sort' => 'Order'],
            'order' => ['sort', 'asc'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Full name', 'rules' => 'required|string|max:255'],
                'short_name' => ['type' => 'text', 'label' => 'Short name (BBS, B.Ed.)', 'rules' => 'required|string|max:30'],
                'faculty' => ['type' => 'text', 'label' => 'Faculty', 'rules' => 'nullable|string|max:255'],
                'duration' => ['type' => 'text', 'label' => 'Duration', 'rules' => 'nullable|string|max:100'],
                'seats' => ['type' => 'number', 'label' => 'Seats', 'rules' => 'nullable|integer|min:0'],
                'summary' => ['type' => 'textarea', 'label' => 'Short summary', 'rules' => 'nullable|string|max:600'],
                'eligibility' => ['type' => 'textarea', 'label' => 'Eligibility', 'rules' => 'nullable|string'],
                'subjects' => ['type' => 'textarea', 'label' => 'Majors / subjects', 'rules' => 'nullable|string', 'help' => 'One per line.'],
                'body' => ['type' => 'editor', 'label' => 'Full details', 'rules' => 'nullable|string'],
                'image' => $image,
                'sort' => ['type' => 'number', 'label' => 'Order', 'rules' => 'nullable|integer'],
            ],
        ],
        'pages' => [
            'label' => 'Pages', 'icon' => 'document',
            'model' => Page::class,
            'search' => ['title'],
            'columns' => ['title' => 'Title', 'menu' => 'Menu', 'sort' => 'Order'],
            'order' => ['sort', 'asc'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Title', 'rules' => 'required|string|max:255'],
                'menu' => ['type' => 'select', 'label' => 'Show in menu', 'rules' => 'nullable|in:'.implode(',', array_keys(Page::MENUS)), 'options' => Page::MENUS],
                'excerpt' => ['type' => 'textarea', 'label' => 'Short summary', 'rules' => 'nullable|string|max:500'],
                'body' => ['type' => 'editor', 'label' => 'Content', 'rules' => 'nullable|string'],
                'image' => $image,
                'sort' => ['type' => 'number', 'label' => 'Order', 'rules' => 'nullable|integer'],
                'is_published' => ['type' => 'checkbox', 'label' => 'Published', 'default' => true],
            ],
        ],
        'people' => [
            'label' => 'Team & Committee', 'icon' => 'users',
            'model' => Person::class,
            'search' => ['name', 'designation'],
            'columns' => ['name' => 'Name', 'designation' => 'Designation', 'group' => 'Group', 'sort' => 'Order'],
            'order' => ['sort', 'asc'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Name', 'rules' => 'required|string|max:255'],
                'designation' => ['type' => 'text', 'label' => 'Designation', 'rules' => 'required|string|max:255'],
                'group' => ['type' => 'select', 'label' => 'Group', 'rules' => 'required|in:'.implode(',', array_keys(Person::GROUPS)), 'options' => Person::GROUPS],
                'department' => ['type' => 'text', 'label' => 'Department / subject', 'rules' => 'nullable|string|max:255'],
                'qualification' => ['type' => 'text', 'label' => 'Qualification', 'rules' => 'nullable|string|max:255'],
                'photo' => ['label' => 'Photo'] + $image,
                'phone' => ['type' => 'text', 'label' => 'Phone (public)', 'rules' => 'nullable|string|max:30'],
                'email' => ['type' => 'text', 'label' => 'Email (public)', 'rules' => 'nullable|email|max:255'],
                'message' => ['type' => 'editor', 'label' => 'Message', 'rules' => 'nullable|string', 'help' => 'Fill this for the Campus Chief or Chairperson. It shows as "Message from ..." on the website.'],
                'sort' => ['type' => 'number', 'label' => 'Order', 'rules' => 'nullable|integer'],
            ],
        ],
        'albums' => [
            'label' => 'Gallery', 'icon' => 'camera',
            'model' => Album::class,
            'search' => ['title'],
            'columns' => ['title' => 'Album', 'album_date' => 'Date'],
            'order' => ['album_date', 'desc'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Album title', 'rules' => 'required|string|max:255'],
                'album_date' => ['type' => 'date', 'label' => 'Date', 'rules' => 'nullable|date'],
                'description' => ['type' => 'textarea', 'label' => 'Description', 'rules' => 'nullable|string'],
                'images' => ['type' => 'images', 'label' => 'Photos', 'rules' => 'nullable|array', 'help' => 'Pick many photos at once. Tick a photo to remove it.'],
            ],
        ],
        'downloads' => [
            'label' => 'Downloads', 'icon' => 'download',
            'model' => Download::class,
            'search' => ['title'],
            'columns' => ['title' => 'Title', 'category' => 'Category', 'published_at' => 'Published'],
            'order' => ['published_at', 'desc'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Title', 'rules' => 'required|string|max:255'],
                'category' => ['type' => 'select', 'label' => 'Category', 'rules' => 'nullable|string', 'options' => ['Forms', 'Syllabus', 'Old question papers', 'Notes', 'Results', 'Reports', 'QAA / IQAC', 'Publications', 'Others']],
                'file' => ['label' => 'File', 'rules' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,zip|max:20480'] + $file,
                'published_at' => $published,
            ],
        ],
        'inquiries' => [
            'label' => 'Inquiries', 'icon' => 'inbox',
            'model' => Inquiry::class,
            'create' => false,
            'search' => ['name', 'phone', 'message'],
            'columns' => ['name' => 'Name', 'phone' => 'Phone', 'program' => 'Program', 'created_at' => 'Received', 'is_read' => 'Read'],
            'order' => ['created_at', 'desc'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Name', 'rules' => 'required|string|max:255'],
                'phone' => ['type' => 'text', 'label' => 'Phone', 'rules' => 'required|string|max:30'],
                'email' => ['type' => 'text', 'label' => 'Email', 'rules' => 'nullable|email'],
                'program' => ['type' => 'text', 'label' => 'Program', 'rules' => 'nullable|string'],
                'message' => ['type' => 'textarea', 'label' => 'Message', 'rules' => 'required|string'],
                'is_read' => ['type' => 'checkbox', 'label' => 'Mark as handled'],
            ],
        ],
        'users' => [
            'label' => 'Admin Users', 'icon' => 'key',
            'model' => User::class,
            'search' => ['name', 'email'],
            'columns' => ['name' => 'Name', 'email' => 'Email'],
            'order' => ['name', 'asc'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Name', 'rules' => 'required|string|max:255'],
                'email' => ['type' => 'text', 'label' => 'Email', 'rules' => 'required|email|unique:users,email,{id}'],
                'password' => ['type' => 'password', 'label' => 'Password', 'rules' => 'required|string|min:8', 'help' => 'Leave empty to keep the current password.'],
            ],
        ],
    ],

    'settings' => [
        'Campus identity' => [
            'site_name' => ['type' => 'text', 'label' => 'Campus name'],
            'site_name_np' => ['type' => 'text', 'label' => 'Campus name in Nepali'],
            'tagline' => ['type' => 'text', 'label' => 'Tagline'],
            'affiliation' => ['type' => 'text', 'label' => 'Affiliation line'],
            'established' => ['type' => 'text', 'label' => 'Established'],
            'logo' => ['type' => 'image', 'label' => 'Logo', 'help' => 'Square PNG works best. Empty shows a text badge.'],
        ],
        'Home page' => [
            'hero_title' => ['type' => 'text', 'label' => 'Big heading', 'help' => 'Two short lines. Put | where the line should break. Example: Study at | Shanischare'],
            'hero_text' => ['type' => 'textarea', 'label' => 'Sentence under the heading'],
            'hero_image' => ['type' => 'image', 'label' => 'Slider photo 1', 'help' => 'Wide photos, at least 1600 px wide. Empty slots are skipped.'],
            'hero_image_2' => ['type' => 'image', 'label' => 'Slider photo 2'],
            'hero_image_3' => ['type' => 'image', 'label' => 'Slider photo 3'],
            'hero_image_4' => ['type' => 'image', 'label' => 'Slider photo 4'],
            'hero_captions' => ['type' => 'textarea', 'label' => 'Slider captions', 'help' => 'One line for each photo, in the same order.'],
            'about_image' => ['type' => 'image', 'label' => 'Photo in the "about" panel'],
            'about_title' => ['type' => 'text', 'label' => 'About panel heading'],
            'about_text' => ['type' => 'textarea', 'label' => 'About text (short)'],
            'about_points' => ['type' => 'textarea', 'label' => 'About panel blocks', 'help' => 'Two lines: title | text'],
            'feature_title' => ['type' => 'text', 'label' => 'Big number: claim', 'help' => 'Example: Most of our students are women'],
            'feature_figure' => ['type' => 'text', 'label' => 'Big number: figure', 'help' => 'Example: 73'],
            'feature_unit' => ['type' => 'text', 'label' => 'Big number: unit', 'help' => 'Example: %'],
            'feature_caption' => ['type' => 'textarea', 'label' => 'Big number: what was counted, and when'],
            'feature_image' => ['type' => 'image', 'label' => 'Big number: photo beside it'],
            'stats' => ['type' => 'textarea', 'label' => 'Small numbers', 'help' => 'One per line: value | label. Example: 2064 | Established (BS)'],
            'facilities' => ['type' => 'textarea', 'label' => 'Facilities', 'help' => 'One per line: title | short description'],
            'gpa_discounts' => ['type' => 'textarea', 'label' => 'Admission discounts by +2 GPA', 'help' => 'One per line: lowest GPA | highest GPA | discount in rupees. Example: 3.20 | 3.60 | 2000'],
            'admission_text' => ['type' => 'textarea', 'label' => 'Admission inquiry text'],
        ],
        'Contact' => [
            'address' => ['type' => 'text', 'label' => 'Address'],
            'phone' => ['type' => 'text', 'label' => 'Phone'],
            'phone_2' => ['type' => 'text', 'label' => 'Other phones'],
            'email' => ['type' => 'text', 'label' => 'Email'],
            'office_hours' => ['type' => 'text', 'label' => 'Office hours'],
            'map_embed' => ['type' => 'text', 'label' => 'Google Maps embed link', 'help' => 'In Google Maps: Share > Embed a map > copy only the src="..." link.'],
            'info_officer' => ['type' => 'text', 'label' => 'Information officer', 'help' => 'Name | phone'],
        ],
        'Links' => [
            'facebook' => ['type' => 'text', 'label' => 'Facebook page link'],
            'youtube' => ['type' => 'text', 'label' => 'YouTube link'],
            'important_links' => ['type' => 'textarea', 'label' => 'Important links (footer)', 'help' => 'One per line: label | https://link'],
        ],
    ],
];
