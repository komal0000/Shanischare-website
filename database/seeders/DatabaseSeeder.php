<?php

namespace Database\Seeders;

use Anuzpandey\LaravelNepaliDate\LaravelNepaliDate;
use App\Models\Album;
use App\Models\Page;
use App\Models\Person;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Real campus content. Text, people, notices, news and photos come from the campus's own
 * website (shanischaremultiplecampus.edu.np, read from the Internet Archive in Dec 2026,
 * because the site was down). History and programs come from Edusanjal and CollegeNP.
 * The campus office must check everything before launch.
 *
 * Safe to run again and again: every record is created only when it is missing, so
 * rows already in the database (and any edits made in the admin panel) are left alone.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            ['name' => 'Campus Admin', 'password' => env('ADMIN_PASSWORD') ?: throw new \RuntimeException('Set ADMIN_PASSWORD in .env first.')],
        );

        $settings = [
            'site_name' => 'Shanischare Multiple Campus',
            'site_name_np' => 'शनिश्चरे बहुमुखी क्याम्पस',
            'tagline' => 'A community campus at Shanischare, Jhapa',
            'affiliation' => 'Affiliated to Tribhuvan University',
            'established' => '2064 BS (2007 AD)',
            'logo' => $this->image('logo.png', 'settings'),
            'hero_title' => 'Study at | Shanischare',
            'hero_text' => 'A community campus at Shanischare Bazar, Arjundhara-7, Jhapa. We have taught Tribhuvan University degrees here since 2064 BS.',
            'hero_image' => $this->image('slide-5640222666923c3d9b1dc8.jpg', 'settings'),
            'hero_image_2' => $this->image('campus-overview.jpg', 'settings'),
            'hero_image_3' => $this->image('big-159344263366cacdef237bc.jpg', 'settings'),
            'hero_image_4' => $this->image('big-12228757566cacdef5ba12.jpg', 'settings'),
            'hero_captions' => implode("\n", [
                'Students and teachers in front of the campus, Mangsir 2082',
                'The campus at Shanischare Bazar, Arjundhara-7',
                'Educational tour to Muktinath',
                'Students with their prizes',
            ]),
            'about_image' => $this->image('galbig-11855979536923c36adc5d5.jpg', 'settings'),
            'about_title' => 'Built by the people of Shanischare',
            'about_text' => 'Local people, teachers and organisations started this campus in 2064 BS with their own donations. They wanted young people here to earn a degree at a cost their families can pay. It is a non-profit public campus on its own land.',
            'about_points' => implode("\n", [
                'Four blocks, built by the community | Block A rose from a Maha Puran in 2067 BS, with help from Arjundhara Municipality, the parliamentary fund and UGC Nepal. Blocks B, C and D came from the Koshi Province government and UGC Nepal.',
                'Unity in diversity | Danuwar, Dhimal, Rajbanshi, Santhal, Meche, Limbu, Rai, Tamang, Magar, Brahmin, Chhetri, Newar and Dalit families send their children here.',
            ]),
            'feature_title' => 'Most students are women',
            'feature_figure' => '73',
            'feature_unit' => '%',
            'feature_caption' => '431 of our 592 students were women at the last count.',
            'feature_image' => $this->image('galbig-210331604167ad5842d0a24.jpg', 'settings'),
            'stats' => "2064 | Established (BS)\n592 | Students\n26 | Teachers\n29 | Rooms in four blocks",
            'facilities' => implode("\n", [
                'Library | Textbooks, journals and reference books, with a reading room.',
                'College buses | Buses on routes to Jhukekhadi, Sadhutar, Hokse, Birtamod and Khudunabari.',
                'Multimedia hall | A hall with laptops and projectors.',
                'Scholarships | Discounts for good +2 results, cash prizes for toppers, and 25% to 50% off tuition for 15% of students.',
            ]),
            'gpa_discounts' => "3.20 | 3.60 | 2000\n3.61 | 4.00 | 3000",
            'admission_text' => 'Send us your name, phone and +2 GPA. The campus office will call you back about admission.',
            'address' => 'Shanischare, Arjundhara Municipality-7, Jhapa, Koshi Province, Nepal',
            'phone' => '023-465027',
            'phone_2' => '023-465388, 9825942950, 9827932450',
            'email' => 'shanischarecampus@gmail.com',
            'office_hours' => 'Sunday to Friday, 6:30 AM to 4:00 PM',
            'map_embed' => 'https://maps.google.com/maps?q=Shanishchare%20Multiple%20Campus%2C%20Arjundhara%2C%20Jhapa&z=15&output=embed',
            'facebook' => 'https://www.facebook.com/SMCJhapa',
            'important_links' => implode("\n", [
                'Tribhuvan University | https://tu.edu.np',
                'TU Examinations | https://tuexam.edu.np',
                'University Grants Commission | https://ugcnepal.edu.np',
                'Ministry of Education | https://moe.gov.np',
                'National Examinations Board | https://neb.gov.np',
            ]),
        ];
        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->pages();
        $this->programs();
        $this->people();
        $this->notices();
        $this->news();
        $this->albums();
    }

    /** Copies a photo from database/seeders/images to the public disk once, and returns its path. */
    private function image(string $file, string $dir): ?string
    {
        $from = database_path("seeders/images/{$file}");
        if (! is_file($from)) {
            return null;
        }
        $path = "{$dir}/{$file}";
        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($from));
        }

        return $path;
    }

    private function bs(string $date): Carbon
    {
        return Carbon::parse(LaravelNepaliDate::from($date, 'Y-m-d', 'np')->toEnglishDate())->setTime(10, 0);
    }

    private function pages(): void
    {
        $pages = [
            ['about', 'Introduction', 'Who we are, where we are, and who studies here.', '<p>Shanischare Multiple Campus stands at Shanischare Bazar, Arjundhara Municipality-7, Jhapa, in Koshi Province of eastern Nepal. It is about 20 km north of Chandragadhi, the district headquarters, and 5 km north of the East-West Highway near Birtamode.</p><p>The campus started in 2064 BS (2007 AD). Local people, organisations and donors built it together, to give bachelor\'s-level education at a low cost, with special help for good students. It is a non-profit, community-based public campus, affiliated to Tribhuvan University.</p><h3>Land and buildings</h3><p>The campus owns its land: one bigha, one kattha and nine and a half dhur. It has four two-storey RCC buildings:</p><ul><li><strong>Block A</strong>: built with local contributions through a Maha Puran (2067 BS), Arjundhara Municipality, the Parliamentary Regional Development Fund and the University Grants Commission (UGC) Nepal.</li><li><strong>Block B</strong>: built with funds from the Ministry of Social Development, Koshi Province, and UGC Nepal.</li><li><strong>Blocks C and D</strong>: funded by UGC Nepal.</li></ul><p>There are 29 rooms for the administration, the library, the Free Students\' Union, the departments and study areas, and seven temporary rooms. The campus has drinking water, toilets and furniture.</p><h3>Programs</h3><ul><li><strong>Bachelor of Business Studies (BBS)</strong>: four years, yearly system.</li><li><strong>Bachelor of Education (B.Ed.)</strong>: four years, yearly system, with English, Nepali and Economics.</li></ul><h3>Teachers and students</h3><p>26 teachers and 7 non-teaching staff work here. 592 students study here: 431 girls and 161 boys (72.80% and 27.19%).</p><h3>Our community</h3><p>Shanischare is a place of unity in diversity. Danuwar, Dhimal, Majhi, Rajbanshi, Santhal (Satar), Meche and Kumal peoples live here, with Limbu, Rai, Tamang, Gurung, Magar and Sunuwar communities, Kami, Damai and Sarki families, and Brahmin, Chhetri and Newar families. People follow Hinduism, Buddhism, Islam and Christianity, and celebrate Dashain, Tihar, Holi, Id, Buddha Jayanti, Christmas, Lhosar, Udhauli and Ubhauli.</p><p>Most families work as labourers or farmers, and many young people go abroad for work. About 85% of people in the area can read and write.</p>'],
            ['about', 'History', 'From a school dream to a university campus.', '<p>The roots of the campus are in Shanischare Secondary School, one of the oldest schools in the area. Grade 11 and 12 classes started at the school in 2056 BS.</p><p>Around 2063–2064 BS, teachers and former students of the school felt the need for a campus, so that local students would not have to travel far for higher education. A former students\' meeting chaired by Uddhav Thapa agreed on the plan, and the school chairperson and principal supported it. A 15-member ad hoc committee then worked for Tribhuvan University affiliation.</p><h3>Milestones</h3><ul><li><strong>Ashwin 16, 2064 BS</strong>: Tribhuvan University gives affiliation for the Management and Education faculties.</li><li><strong>2067 BS</strong>: a Maha Puran raises money for Block A.</li><li><strong>Shrawan 2074 BS</strong>: the campus moves from the school to its own buildings.</li><li><strong>2081 BS</strong>: the 11th general assembly marks the 18th establishment day.</li><li><strong>Mangsir 5, 2082 BS</strong>: the 12th general assembly.</li></ul>'],
            ['about', 'Mission and Vision', 'What we work for.', '<h3>Vision</h3><p>A model of inclusive, innovative and useful education, open to students from rural and underserved communities.</p><h3>Mission</h3><ul><li>Give local young people a quality university education close to home, at a cost their families can pay.</li><li>Grow knowledge, character and skills together.</li><li>Strengthen research and technical education, and add market-oriented courses such as BBA, B.Ed. ICT and BIM.</li><li>Earn Quality Assurance and Accreditation (QAA) from the University Grants Commission.</li></ul>'],
            ['about', 'Quality Assurance (QAA)', 'Our path to UGC accreditation.', '<p>The campus is working for Quality Assurance and Accreditation (QAA) from the University Grants Commission (UGC) Nepal. On Poush 16, 2081 BS, all teachers and staff met to discuss the Self-Study Report (SSR).</p><p>QAA and IQAC documents are in the <a href="/downloads">Downloads</a> section.</p>'],
            ['academics', 'Scholarships and Fees', 'Help for good students and for those who need it.', '<h3>GPA discount at admission</h3><p>Only during the admission period:</p><ul><li>+2 GPA 3.20 to 3.60: Rs 2,000 discount.</li><li>+2 GPA 3.61 to 4.00: Rs 3,000 discount.</li></ul><h3>Prizes</h3><ul><li>Rs 6,000 for the highest marks in the final examination, in both Management and Education.</li><li>Rs 4,000 for the top student of any year, in both streams.</li></ul><h3>Tuition discount</h3><p>15% of students get 25% to 50% off tuition, by merit and need.</p><p>For the fee schedule, please call or visit the campus office.</p><p>Students can also apply for government and Tribhuvan University scholarships. The campus posts each call in the <a href="/notices?category=Scholarship">scholarship notices</a>.</p>'],
            ['academics', 'Admission', 'Who can join, how to apply, and what to bring.', '<h3>Who can apply</h3><p>Students who passed +2 (NEB) or an equivalent course can apply. See each <a href="/programs">program</a> for its own rules.</p><h3>How to apply</h3><ol><li>Read the latest <a href="/notices?category=Admission">admission notice</a>.</li><li>Send an <a href="/contact#inquiry">online inquiry</a>, or visit the campus office.</li><li>Fill in the admission form at the office and pay the fee.</li></ol><h3>Documents to bring</h3><p>Bring copies of your SEE and +2 mark sheets, transcript, character certificate, migration certificate, citizenship or birth certificate, and passport-size photos. Ask the office for the current list.</p><p>For fees and discounts, see <a href="/about/scholarships-and-fees">Scholarships and Fees</a>.</p>'],
            ['academics', 'Exams and Results', 'Exam forms, routines and Tribhuvan University results.', '<p>Tribhuvan University runs the final examinations. The campus runs internal examinations during the year.</p><ul><li><strong>Exam form fill-up</strong>: watch the <a href="/notices?category=Examination">examination notices</a> for dates and fees.</li><li><strong>Exam routines</strong>: see the <a href="/notices?category=Routine">routine notices</a>.</li><li><strong>Results</strong>: TU results come out on the <a href="https://tuexam.edu.np" target="_blank" rel="noopener">Office of the Controller of Examinations</a> website. The campus also posts them in the <a href="/notices?category=Result">result notices</a>.</li><li><strong>Faculty offices</strong>: <a href="https://fom.tu.edu.np" target="_blank" rel="noopener">Faculty of Management</a> and <a href="https://foe.tu.edu.np" target="_blank" rel="noopener">Faculty of Education</a>.</li></ul><p>Old question papers are in the <a href="/downloads">Downloads</a> section.</p>'],
            ['academics', 'Academic Calendar and Routines', 'When classes, exams and holidays happen.', '<p>The campus follows the Tribhuvan University academic calendar for the yearly system.</p><ul><li>Class routines: <a href="/notices?category=Routine">routine notices</a>.</li><li>Holidays: <a href="/notices?category=Holiday">holiday notices</a>.</li><li>Syllabus for each program: <a href="/downloads?category=Syllabus">Downloads, Syllabus</a>, and the TU faculty websites.</li></ul>'],
            ['departments', 'Department of Management', 'Teaches the Bachelor of Business Studies (BBS).', '<p>The Department of Management runs the <a href="/programs/bbs">Bachelor of Business Studies (BBS)</a> program of the Faculty of Management, Tribhuvan University.</p><p>It teaches accounting, finance, marketing, business statistics, economics and management.</p><p>Meet the teachers on the <a href="/team">Team and committee</a> page.</p>'],
            ['departments', 'Department of English', 'Teaches English Education in the B.Ed. program.', '<p>The Department of English teaches English Education in the <a href="/programs/bed">Bachelor of Education (B.Ed.)</a> program of the Faculty of Education, Tribhuvan University.</p><p>It also teaches the compulsory English courses.</p><p>Meet the teachers on the <a href="/team">Team and committee</a> page.</p>'],
            ['departments', 'Department of Nepali', 'Teaches Nepali Education in the B.Ed. program.', '<p>The Department of Nepali teaches Nepali Education in the <a href="/programs/bed">Bachelor of Education (B.Ed.)</a> program of the Faculty of Education, Tribhuvan University.</p><p>It also teaches the compulsory Nepali courses.</p><p>Meet the teachers on the <a href="/team">Team and committee</a> page.</p>'],
            ['departments', 'Department of Social Studies', 'Teaches social studies and economics courses.', '<p>The Department of Social Studies teaches social studies and Economics Education in the <a href="/programs/bed">Bachelor of Education (B.Ed.)</a> program of the Faculty of Education, Tribhuvan University.</p><p>Meet the teachers on the <a href="/team">Team and committee</a> page.</p>'],
            ['students', 'Library', 'Books, a reading room and free online journals.', '<p>The campus library has textbooks, reference books and journals, and a reading room. Ask the librarian about timings and borrowing rules.</p><h3>Online resources</h3><ul><li><a href="https://www.nepjol.info" target="_blank" rel="noopener">Nepal Journals Online (NepJOL)</a></li><li><a href="https://www.inasp.info" target="_blank" rel="noopener">INASP</a></li><li><a href="https://tucl.edu.np" target="_blank" rel="noopener">TU Central Library</a></li></ul>'],
            ['students', 'Student Services', 'Buses, clubs, the students\' union and more.', '<ul><li><strong>College buses</strong>: routes to Jhukekhadi, Sadhutar, Hokse, Birtamod and Khudunabari.</li><li><strong>Multimedia hall</strong>: a hall with laptops and projectors.</li><li><strong>Free Students\' Union</strong>: elected student representatives with their own room on campus.</li><li><strong>Sports and extra activities</strong>: tours, volunteer work and training. See <a href="/news">News</a> and the <a href="/gallery">Gallery</a>.</li></ul><p>For other help, ask the campus office.</p>'],
            ['students', 'Alumni', 'Former students of Shanischare Multiple Campus.', '<p>Former students helped start this campus, and they still help it grow.</p><p>Are you a former student? Send your name, program, batch and phone number through the <a href="/contact#inquiry">contact form</a>, so the campus can stay in touch.</p>'],
            ['transparency', 'Right to Information', 'Ask for public information, or make a complaint.', '<p>Under the Right to Information Act, 2064, anyone can ask the campus for public information. Contact the campus information officer at the campus office.</p><h3>Complaints and suggestions</h3><p>Send a complaint or a suggestion through the <a href="/contact#inquiry">contact form</a>, or give it in writing at the campus office. The campus management looks at each one.</p>'],
            ['transparency', 'Reports and Public Notices', 'Annual reports, audits, tenders and vacancies.', '<ul><li>Annual reports, audit reports and financial statements: <a href="/downloads?category=Reports">Downloads, Reports</a>.</li><li>Quality assurance documents: <a href="/downloads?category=QAA%20%2F%20IQAC">Downloads, QAA / IQAC</a>.</li><li>Tenders and procurement: <a href="/notices?category=Tender">tender notices</a>.</li><li>Vacancies: <a href="/notices?category=Vacancy">vacancy notices</a>.</li></ul>'],
            ['transparency', 'Policies and Rules', 'Campus rules, code of conduct and anti-ragging policy.', '<p>Every student, teacher and staff member must follow the campus rules and code of conduct. Ragging and harassment are not allowed on campus.</p><p>The full policies are at the campus office and in <a href="/downloads?category=Reports">Downloads</a>. To report ragging or harassment, use the <a href="/contact#inquiry">contact form</a> or tell the campus office.</p>'],
        ];
        foreach ($pages as $i => [$menu, $title, $excerpt, $body]) {
            Page::firstOrCreate(['title' => $title], compact('menu', 'excerpt', 'body') + ['sort' => $i + 1]);
        }
    }

    private function programs(): void
    {
        Program::firstOrCreate(['short_name' => 'BBS'], [
            'name' => 'Bachelor of Business Studies',
            'faculty' => 'Faculty of Management, TU',
            'duration' => '4 years, yearly system',
            'sort' => 1,
            'summary' => 'A four-year Tribhuvan University degree in business. Learn accounting, finance, marketing, economics and management, and get ready for a job, a business of your own or an MBS.',
            'eligibility' => 'Pass +2 (NEB) or equivalent in any stream. With letter grades, a minimum of D+ in every subject.',
            'subjects' => "Accounting\nFinance\nMarketing\nBusiness Statistics\nEconomics\nManagement",
            'body' => '<p>The Bachelor of Business Studies (BBS) is a four-year, full-time program of the Faculty of Management, Tribhuvan University. It runs in the yearly system, with internal assessment and a final TU examination each year.</p><h3>After BBS</h3><p>Graduates work in banks, cooperatives, offices and schools, run their own businesses, sit for Lok Sewa exams, or study further for an MBS or MBA.</p>',
        ]);
        Program::firstOrCreate(['short_name' => 'B.Ed.'], [
            'name' => 'Bachelor of Education',
            'faculty' => 'Faculty of Education, TU',
            'duration' => '4 years, yearly system',
            'sort' => 2,
            'summary' => 'A four-year Tribhuvan University degree for future teachers, with English, Nepali or Economics.',
            'eligibility' => 'Pass +2 (NEB) or equivalent in any stream.',
            'subjects' => "English Education\nNepali Education\nEconomics Education",
            'body' => '<p>The Bachelor of Education (B.Ed.) is a four-year program of the Faculty of Education, Tribhuvan University. It prepares students to teach in schools, with subject knowledge and teaching practice.</p><h3>After B.Ed.</h3><p>Graduates teach in schools, sit for the Teacher Service Commission exam, or study further for an M.Ed.</p>',
        ]);
    }

    private function people(): void
    {
        $chairman = '<p>Dear Students, Parents, Teachers, Staff, and Esteemed Guests,</p><p>On behalf of the Shanischare Multiple Campus Management Committee, I extend a warm welcome to each and every one of you. Our campus was established through the unwavering dedication of social workers, intellectuals, educators, religious leaders, and political figures who all contributed to its creation, particularly within the catchment area.</p><p>Shanischare Multiple Campus has consistently played a pivotal role in delivering higher education, especially to the children from marginalized and underserved communities in the northern regions of Jhapa district and neighboring areas such as Tehrathum, Taplejung, Panchthar, and Ilam in the eastern hills. Since its inception in 2064, we have seen this campus grow into a beacon of hope and opportunity.</p><p>Looking ahead, we are committed to enhancing our campus\'s physical infrastructure as well as its financial and administrative capacities. Our future plans include introducing technical programs such as BBA, BEd ICT, BIM, and more. Additionally, we aim to secure funding through strategic policy formulation and loans to support our campus\'s growth.</p><p>We are also focused on achieving the QAA Certificate, which will further affirm the quality of our education. We are confident that the graduates from Shanischare Multiple Campus will not only excel locally but will also compete and succeed on a global scale.</p><p>Thank you for your continued support and belief in our mission.</p><p>Sincerely,<br>Hem Prasad Kharel<br>Chairman, Campus Management Committee</p>';
        $chief = '<p>Dear Students, Parents, Teachers, Staff, and Well-Wishers,</p><p>It is with great honor and enthusiasm that I welcome you to Shanischare Multiple Campus. As I take on the responsibility of Campus Chief, I am inspired by the remarkable legacy this institution has built over the years and deeply committed to leading it toward new horizons of academic excellence and innovation.</p><p>Shanischare Multiple Campus was founded with the vision of making higher education accessible to all, particularly to students from rural and underprivileged communities. Today, it stands as a trusted center of learning where knowledge, character, and skills are nurtured together. Our progress is the result of the dedication of educators, the trust of parents, and the relentless efforts of community leaders who have always believed in the power of education to transform lives.</p><p>In the years ahead, my focus will be on strengthening our academic programs, expanding research and technical education, and ensuring that our students are equipped with the competencies required in the global era. Plans are underway to introduce new market-oriented courses, improve digital learning resources, and foster partnerships with national and international institutions. At the same time, we remain fully committed to achieving Quality Assurance and Accreditation (QAA), as a mark of our dedication to quality and accountability.</p><p>I firmly believe that education is not only about acquiring degrees but also about cultivating critical thinking, creativity, and a sense of social responsibility. Shanischare Multiple Campus will continue to provide an environment where students can thrive academically while also growing into responsible citizens who can contribute meaningfully to society.</p><p>I extend my heartfelt gratitude to all who support this mission: our teachers, staff, parents, alumni, and well-wishers. With your continued encouragement, we will build on our achievements and create even greater opportunities for the coming generations.</p><p>Together, let us envision a future where Shanischare Multiple Campus becomes a model of inclusive, innovative, and impactful education.</p><p>Warm regards,<br>Krishna Bahadur Thapa<br>Campus Chief</p>';

        // [name, designation, group, photo file, message]
        $people = [
            ['Hem Prasad Kharel', 'Chairman, Campus Management Committee', 'committee', 'chairman.jpeg', $chairman],
            ['Krishna Bahadur Thapa', 'Campus Chief', 'admin', 'chief.jpg', $chief],
            ['Jiwan Timsina', 'Assistant Campus Chief', 'admin', 'team-103300255966cacd791d856.jpeg'],
        ];
        $teachers = [
            'Tilachan Dhungel' => '210688346866cacd7920834', 'Narayan Prasad Poudel' => '61623724066cacd7924dc7',
            'Surendra Dahal' => '169764275366cacd792ce82', 'Kamalkanta Poudel' => '21697899466cacd792f47b',
            'Navin Oli' => '27803476566cacd7931aa8', 'Lila Raj Nepal' => '91681398866cacd7933dbb',
            'Dilli Ram Adhikari' => '17306299566cacd79357f5', 'Rajan Kumar Karki' => '58877082466cacd793670e',
            'Minita Kafle' => '32332151666cacd7938639', 'Tejaswi Poudel' => '175243529166cacd793a98f',
            'Mitra Prasad Bhandari' => '12065730166cacd793c85b', 'Dinesh Kumar Baskota' => '165639653066cacd793d805',
            'Yuvaraj Niroula' => '129810786766cacd793f755', 'Laxmi Rijal' => '15136685466cacd79411de',
            'Ram Prasad Dahal' => '91144612866cacd7942988', 'Santosh Rai' => '1677720166cacd79449cb',
            'Chandra Prasad Gautam' => '72616586366cacd7946d57', 'Bhagwati Pokhrel' => '135892188766cacd794989a',
            'Parshuram Bhattarai' => '13669523466cacd794b0b3', 'Yogendra Rijal' => '181878694466cacd794c41b',
            'Yagya Dev Ingnam' => '16146622166cacd794dfac', 'Binita Neupane' => '11953598266cacd795dfa1',
            'Rajesh Karki' => '107861275566cacd795ff45',
        ];
        foreach ($teachers as $name => $photo) {
            $people[] = [$name, 'Assistant Lecturer', 'teaching', "team-{$photo}.jpeg"];
        }
        $people[] = ['Sarita Raut', 'Assistant Accountant', 'non_teaching', 'team-195624875866cacd79176bf.jpeg'];
        $people[] = ['Manju Ghimire', 'Librarian', 'non_teaching', 'team-102455077866cacd7959ddd.jpeg'];
        $people[] = ['Tek Bahadur Karki', 'Office Assistant', 'non_teaching', 'team-214507908866cacd79621eb.jpeg'];
        $people[] = ['Chandra Bahadur Tamang', 'Bus Driver', 'non_teaching', 'team-112791083066cacd7964673.jpeg'];

        foreach ($people as $i => [$name, $designation, $group, $photo]) {
            Person::firstOrCreate(['name' => $name], [
                'designation' => $designation,
                'group' => $group,
                'photo' => $this->image($photo, 'people'),
                'message' => $people[$i][4] ?? null,
                'sort' => $i + 1,
            ]);
        }
    }

    private function notices(): void
    {
        // [BS date, title, category, scanned letter]. For the newer notices the archive kept only
        // the title; the office should attach their letters. The older ones come with their scans.
        $notices = [
            ['2080-09-26', 'सम्पूर्ण प्राध्यापक, कर्मचारी तथा विद्यार्थीहरूमा विदा सम्बन्धी सूचना', 'Holiday', '190205777966cacdae69efa'],
            ['2080-11-22', 'आन्तरिक परीक्षा सम्बन्धी सूचना', 'Examination', '211698680166cacdae6f59a'],
            ['2081-02-27', '४ वर्षे स्नातक तह प्रथम वर्ष (२०७९) को आंशिक परीक्षा दिने परीक्षार्थीहरूका लागि परीक्षा आवेदन फारम भर्ने बारेको सूचना', 'Examination', '13053198866cacdae76edc'],
            ['2081-02-30', 'छात्रवृत्ति आवेदन फाराम भर्ने सम्बन्धी सूचना', 'Scholarship', '14880351966cacdae74dc4'],
            ['2081-02-32', 'छात्रवृत्ति आवेदन फाराम भरेका विद्यार्थीहरूको अन्तर्वार्ता हुने बारेको सूचना (तेस्रो वर्ष)', 'Scholarship', '92341781066cacdae7857b'],
            ['2081-03-04', 'छात्रवृत्ति आवेदन फाराम भरेका विद्यार्थीहरूको अन्तर्वार्ता हुने बारेको सूचना (प्रथम वर्ष)', 'Scholarship', '101151393566cacdae7a426'],
            ['2081-03-05', 'विदा सम्बन्धी सूचना', 'Holiday', '17639676666cacdae7bdbd'],
            ['2081-03-18', 'अभिमुखीकरण कार्यक्रम सम्बन्धी सूचना', 'General', '141930106366cacdae7d3c7'],
            ['2081-03-21', 'वर्षे विदा सम्बन्धी सूचना', 'Holiday', '170159880466cacdae7f42f'],
            ['2081-04-27', 'विदा सम्बन्धी सूचना', 'Holiday', '35433222566cacdae805b4'],
            ['2081-05-20', 'विदा सम्बन्धी सूचना', 'Holiday', '95797100366d927bc97a6b'],
            ['2081-08-18', 'भर्ना सम्बन्धी सूचना', 'Admission'],
            ['2081-12-11', 'बाह्य प्रयोगात्मक परीक्षा सञ्चालन हुने बारे सुचना', 'Examination', '102147388367e0d508a0a96'],
            ['2082-04-25', 'कक्षा संचालन सम्बन्धी सूचना', 'General'],
            ['2082-04-27', 'छात्रवृत्ति अन्तर्वार्ता सम्बन्धी सूचना', 'Scholarship'],
            ['2082-04-27', 'भर्ना सम्बन्धी सूचना', 'Admission'],
            ['2082-04-30', 'बिदा सम्बन्धी सूचना', 'Holiday'],
            ['2082-05-06', 'परीक्षा आवेदन फाराम भर्ने सम्बन्धी सूचना', 'Examination'],
            ['2082-05-23', 'बिदा सम्बन्धी सूचना', 'Holiday'],
            ['2082-05-23', 'परीक्षा स्थगित भएको सूचना', 'Examination'],
            ['2082-09-18', 'बिदा सम्बन्धी सूचना', 'Holiday'],
        ];
        foreach ($notices as $i => $notice) {
            [$date, $title, $category] = $notice;
            $scan = isset($notice[3]) ? $this->image("notice-{$notice[3]}.jpg", 'posts') : null;
            $publishedAt = $this->bs($date);
            $alreadySeeded = Post::where('type', 'notice')
                ->where('title', $title)
                ->whereDate('published_at', $publishedAt->toDateString())
                ->exists();
            if (! $alreadySeeded) {
                Post::create([
                    'type' => 'notice',
                    'title' => $title,
                    'published_at' => $publishedAt->addMinutes($i),
                    'category' => $category,
                    'attachment' => $scan,
                ]);
            }
        }
    }

    private function news(): void
    {
        // [file, title, published, images]
        $news = [
            ['news-tour', 'घान्द्रुकको मुस्कान, मुक्तिनाथको आशिर्वाद र मार्फा भिलेजको नृत्य', '2024-11-08', ['816517705672d8191b6899']],
            ['news-volunteers', 'अर्जुनधारा जलेश्वरधाममा विद्यार्थी स्वयंसेवक', '2024-12-04', ['2028968138674fbca6a8121', '1781081780674fbcc2bf73f', '1168455927674fbcd39ea37', '405188658674fbcdd879b7']],
            ['news-training', '३ दिने क्षमता बिकास कार्यक्रम', $this->bs('2082-01-29')->toDateString(), ['9864366786854bca12442d', '15963114146854bce11059e', '4546762706854bcf71b455']],
        ];
        foreach ($news as [$file, $title, $date, $images]) {
            $paths = array_values(array_filter(array_map(fn ($f) => $this->image("news-{$f}.jpg", 'posts'), $images)));
            $body = file_get_contents(database_path("seeders/content/{$file}.html"));
            foreach (array_slice($paths, 1) as $path) {
                $body .= '<p><img src="/storage/'.$path.'" alt=""></p>';
            }
            Post::firstOrCreate(['type' => 'news', 'title' => $title], [
                'image' => $paths[0] ?? null,
                'body' => $body,
                'published_at' => Carbon::parse($date)->setTime(10, 0),
            ]);
        }
    }

    private function albums(): void
    {
        $albums = json_decode(file_get_contents(database_path('seeders/content/albums.json')), true);
        foreach ($albums as $album) {
            // The old site stored only one photo per album that the archive kept: its cover.
            $image = $this->image('galbig-'.$album['image'], 'albums') ?? $this->image('gal-'.$album['image'], 'albums');
            if (! $image) {
                continue; // the archive did not keep this cover
            }
            // Upload names start with a PHP uniqid(), so they carry the upload time.
            $uploaded = Carbon::createFromTimestamp(hexdec(substr(pathinfo($album['image'], PATHINFO_FILENAME), -13, 8)));
            Album::firstOrCreate(['title' => $album['title']], [
                'description' => $album['text'],
                'images' => [$image],
                'album_date' => $uploaded->toDateString(),
            ]);
        }
    }
}
