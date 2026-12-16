@extends('layouts.frontbase')

@section('title', 'Website handover & user guide')

@section('meta_description', 'Handover report and CMS user guide for the Abahizi Rwanda website — what was delivered, how to manage content, and how to send feedback.')

@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@php
    $demoUrl = 'https://web.iremetech.com';
    $liveUrl = 'https://abahizirwanda.org';
    $loginUrl = url('/login');
    $adminEmail = 'admin@abahizirwanda.org';
    $adminPassword = 'Abahizi@2026';
    $openFeedback = $errors->any() || session('success');
    $startTab = $openFeedback ? 'feedback' : 'overview';
@endphp

@section('content')

<div class="ho-page" data-ho-start="{{ $startTab }}">
    <section class="ho-hero">
        <div class="container">
            <p class="ho-kicker">Prepared for Abahizi Rwanda management</p>
            <h1 class="ho-hero__title">Website handover &amp; user guide</h1>
            <p class="ho-hero__lead">On a phone, pick a section from the list. On a larger screen, use the tabs. You do not need to read everything at once.</p>
        </div>
    </section>

    <div class="ho-shell">
        <div class="container">
            <div class="ho-layout">
                <div class="ho-jump">
                    <label for="ho-jump-select">Go to section</label>
                    <select id="ho-jump-select">
                        <option value="overview">1. Overview</option>
                        <option value="access">2. Log in</option>
                        <option value="guide">3. User guide</option>
                        <option value="requests">4. Requests</option>
                        <option value="next">5. After approval</option>
                        <option value="feedback">6. Send feedback</option>
                    </select>
                </div>
                <nav class="ho-tabs" role="tablist" aria-label="Handover sections">
                    <button type="button" class="ho-tabs__btn is-active" role="tab" aria-selected="true" aria-controls="panel-overview" id="tab-overview" data-ho-tab="overview"><span class="ho-tabs__full">Overview</span><span class="ho-tabs__short">Overview</span></button>
                    <button type="button" class="ho-tabs__btn" role="tab" aria-selected="false" aria-controls="panel-access" id="tab-access" data-ho-tab="access"><span class="ho-tabs__full">Log in &amp; try</span><span class="ho-tabs__short">Log in</span></button>
                    <button type="button" class="ho-tabs__btn" role="tab" aria-selected="false" aria-controls="panel-guide" id="tab-guide" data-ho-tab="guide"><span class="ho-tabs__full">User guide</span><span class="ho-tabs__short">Guide</span></button>
                    <button type="button" class="ho-tabs__btn" role="tab" aria-selected="false" aria-controls="panel-requests" id="tab-requests" data-ho-tab="requests"><span class="ho-tabs__full">Visitor requests</span><span class="ho-tabs__short">Requests</span></button>
                    <button type="button" class="ho-tabs__btn" role="tab" aria-selected="false" aria-controls="panel-next" id="tab-next" data-ho-tab="next"><span class="ho-tabs__full">After approval</span><span class="ho-tabs__short">Go live</span></button>
                    <button type="button" class="ho-tabs__btn" role="tab" aria-selected="false" aria-controls="panel-feedback" id="tab-feedback" data-ho-tab="feedback"><span class="ho-tabs__full">Send feedback</span><span class="ho-tabs__short">Feedback</span></button>
                </nav>

                <div class="ho-panels">
                    <section class="ho-panel is-active" role="tabpanel" id="panel-overview" aria-labelledby="tab-overview" data-ho-panel="overview">
                        <h2>What has been delivered</h2>
                        <p class="ho-intro">The public website and the admin panel now work as one system. Your team can change text, photos, products, and settings in a browser. After you click Save, visitors see the update.</p>
                        <div class="ho-grid ho-grid--3">
                            <article class="ho-card">
                                <h3>Homepage that tells the story</h3>
                                <p>Full-screen banner, credentials strip, Our Story, products, “Meet the Heroines” stories and films, the ownership model, impact numbers, values, partner quotes, and two clear paths: one for brands, one for partners and donors.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Factory &amp; products</h3>
                                <p>Each factory admin tab is a public section: overview and process, what we offer, community impact, training, and gallery. The production steps can show a photo each. The product catalog can be shown or hidden.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Impact &amp; community</h3>
                                <p>A featured impact figure, a timeline of milestones, the latest impact report, community initiatives with family, education and home themes, testimonials, and downloadable reports.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Updates with galleries</h3>
                                <p>News stories with a cover photo, summary, chosen date, and a captioned photo gallery below the story.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Found and shared</h3>
                                <p>Each page has its own search description. Links shared on WhatsApp, LinkedIn or Facebook show a title, summary and photo. Search engines are told who Abahizi is and where it is.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Fast on mobile</h3>
                                <p>Large photos are shrunk on upload, and the site serves lighter copies of photos to visitors, so pages load faster on mobile data.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Easy editing</h3>
                                <p>Almost every heading, text and photo is editable. After saving you stay on the same page and tab. Many photos can be uploaded at once.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Brand look</h3>
                                <p>The site uses the logo colours: yellow, black, and white. You can change colours and fonts under Site settings → Colors.</p>
                            </article>
                            <article class="ho-card">
                                <h3>Request inbox</h3>
                                <p>Contact, product, and initiative requests are saved in the admin. Visitors submit with WhatsApp or email in one click.</p>
                            </article>
                        </div>
                        <p class="ho-callout">This is a web application, not only a brochure site. The public website is what is included now. Internal tools such as leave management, HR, orders, and stock can be added later if you agree them as separate work — they are not part of this project.</p>
                    </section>

                    <section class="ho-panel" role="tabpanel" id="panel-access" aria-labelledby="tab-access" data-ho-panel="access" hidden>
                        <h2>Log in and test the demo</h2>
                        <p class="ho-intro">Use these details to open the admin and try updating content. After you sign in, change the password under <strong>My profile</strong>.</p>
                        <div class="ho-access">
                            <div class="ho-access__note">
                                <p><strong>Demo now:</strong> <a href="{{ $demoUrl }}" target="_blank" rel="noopener noreferrer">web.iremetech.com</a></p>
                                <p class="mb-0"><strong>After approval:</strong> the site moves to <a href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer">abahizirwanda.org</a>. Login will be <code>abahizirwanda.org/login</code>.</p>
                            </div>
                            <div class="ho-creds">
                                <div class="ho-cred">
                                    <span class="ho-cred__label">Login page</span>
                                    <span class="ho-cred__value">{{ $demoUrl }}/login</span>
                                    <button type="button" class="ho-copy" data-copy="{{ $demoUrl }}/login">Copy</button>
                                </div>
                                <div class="ho-cred">
                                    <span class="ho-cred__label">Email</span>
                                    <span class="ho-cred__value">{{ $adminEmail }}</span>
                                    <button type="button" class="ho-copy" data-copy="{{ $adminEmail }}">Copy</button>
                                </div>
                                <div class="ho-cred">
                                    <span class="ho-cred__label">Password</span>
                                    <span class="ho-cred__value">{{ $adminPassword }}</span>
                                    <button type="button" class="ho-copy" data-copy="{{ $adminPassword }}">Copy</button>
                                </div>
                            </div>
                            <a class="ho-btn ho-btn--primary" href="{{ $loginUrl }}">Sign in to the admin</a>
                            <p class="ho-fine">Demo review only. Please change this password after your first login.</p>
                        </div>
                    </section>

                    <section class="ho-panel" role="tabpanel" id="panel-guide" aria-labelledby="tab-guide" data-ho-panel="guide" hidden>
                        <h2>User guide</h2>
                        <p class="ho-intro">The public site is what visitors see. The admin is where your team writes. You never edit code.</p>

                        <div class="ho-subtabs" role="tablist" aria-label="User guide topics">
                            <button type="button" class="ho-subtabs__btn is-active" data-ho-sub="start">First steps</button>
                            <button type="button" class="ho-subtabs__btn" data-ho-sub="content">Change content</button>
                            <button type="button" class="ho-subtabs__btn" data-ho-sub="homephotos">Homepage photos</button>
                            <button type="button" class="ho-subtabs__btn" data-ho-sub="news">Publish news</button>
                            <button type="button" class="ho-subtabs__btn" data-ho-sub="photos">Photos</button>
                        </div>

                        <div class="ho-subpanel is-active" data-ho-subpanel="start">
                            <ol class="ho-steps">
                                <li><strong>Sign in</strong> with the email and password on the Log in tab. You land in the dashboard.</li>
                                <li><strong>Open the menu.</strong> On a computer it is on the left. On a phone, tap the menu icon at the top left, then choose a page.</li>
                                <li><strong>Edit and save.</strong> Type new text or choose a photo, then tap Save. This is the same on every page. After saving you stay on the same page and tab.</li>
                                <li><strong>Check the public site</strong> in another tab and refresh. What you saved is what visitors see.</li>
                            </ol>
                            <p class="ho-callout">Add extra people under <strong>Users</strong> so more than one person can manage the site. Day-to-day publishing does not need a developer. A short step-by-step guide is also inside the admin, under <strong>User guide</strong> at the top of the menu.</p>
                            <ul class="ho-list">
                                <li>An empty text field shows the original default wording.</li>
                                <li>Type a single dash (<code>-</code>) in a heading field to hide that line on the site.</li>
                            </ul>
                        </div>

                        <div class="ho-subpanel" data-ho-subpanel="content" hidden>
                            <p class="ho-intro">Find what you want to change, open that menu, then save.</p>
                            <div class="ho-guide-list">
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Logo, phones, email, map, colours, fonts</p>
                                    <p class="ho-guide-item__menu">Site settings</p>
                                    <p>Edit the fields and save. Open the <strong>Colors</strong> tab to change accent, text, and muted colours, plus the fonts. Phone, email and address also appear in the footer.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">“Work with us” block (brands and partners)</p>
                                    <p class="ho-guide-item__menu">Site settings → Contacts</p>
                                    <p>Edit both paths: label, title, bullet points and button. Each button opens the contact form with the right topics already ticked.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Homepage banner, headline and buttons</p>
                                    <p class="ho-guide-item__menu">Homepage hero</p>
                                    <p>Set the headline and choose sliding images, one photo, or a video. The four short facts under the banner are in the <strong>Credentials strip</strong> box on the same screen.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Our Story, mission, vision and values</p>
                                    <p class="ho-guide-item__menu">About &amp; homepage</p>
                                    <p>Each tab has its own Save button. Write each core value as “Title — one-line meaning”.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Impact numbers (jobs, families, training hours)</p>
                                    <p class="ho-guide-item__menu">About &amp; homepage → Impact numbers</p>
                                    <p>Change figures and labels, or add rows. They appear on the homepage impact band and the Impact page.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Impact cards, ownership model, Impact page timeline</p>
                                    <p class="ho-guide-item__menu">Impact pillars</p>
                                    <p>Cards for health, education and so on; the homepage “how the money flows” steps; the featured figure, timeline and report card on the Impact page; and the three Community themes.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Factory page sections</p>
                                    <p class="ho-guide-item__menu">Our factory</p>
                                    <p>Each tab is a public section: intro and process, what we offer, community impact, training, and gallery photos.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Homepage product cards and catalog</p>
                                    <p class="ho-guide-item__menu">Products</p>
                                    <p>Homepage cards and Our Craft titles are under <strong>Homepage cards</strong>. Real catalog products, categories, and the Products page gallery are on the same menu.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Artisan stories, films, partner quotes</p>
                                    <p class="ho-guide-item__menu">Testimonials</p>
                                    <p>Published stories become “Meet the Heroines” on the homepage. The films (YouTube links) and up to four partner quotes are in the boxes on the same screen.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Community initiatives</p>
                                    <p class="ho-guide-item__menu">Community programs</p>
                                    <p>Add each initiative with a story, cover photo and gallery.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">PDF reports</p>
                                    <p class="ho-guide-item__menu">Impact reports</p>
                                    <p>Upload a report with its PDF and photos. The newest one is also featured on the Impact page.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">News</p>
                                    <p class="ho-guide-item__menu">Updates</p>
                                    <p>See <em>Publish news</em>.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Team</p>
                                    <p class="ho-guide-item__menu">Our team</p>
                                    <p>Add, replace, reorder, or hide people.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Page banners (photo and title at the top of each page)</p>
                                    <p class="ho-guide-item__menu">The screen for that page</p>
                                    <p>Each page’s banner is in the <strong>Public page header</strong> box on its own admin screen. Site settings → Default header is only the fallback.</p>
                                </article>
                            </div>
                        </div>

                        <div class="ho-subpanel" data-ho-subpanel="homephotos" hidden>
                            <p class="ho-intro">Match the homepage section with the admin screen below. After you save, refresh the public site.</p>
                            <div class="ho-guide-list">
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Banner (top of the homepage)</p>
                                    <p class="ho-guide-item__menu">Homepage hero</p>
                                    <p>Sliding photos, one photo, or a video. Landscape, 1920×1080 or larger.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Our Story photo (or three-photo collage)</p>
                                    <p class="ho-guide-item__menu">About &amp; homepage → Section photos</p>
                                    <p>Upload <strong>Homepage story photo</strong>, landscape about 1200×960. When at least three different photos are available (this photo, the Our Story images, and factory gallery photos), the block shows a collage of three.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Product cards</p>
                                    <p class="ho-guide-item__menu">Products → Homepage cards</p>
                                    <p>Three portrait photos, about 900×1200. These are not catalog items.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Meet the Heroines</p>
                                    <p class="ho-guide-item__menu">Testimonials</p>
                                    <p>The photo of each published story. Without a photo the card shows the person’s initials. The films use their YouTube picture.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Impact band</p>
                                    <p class="ho-guide-item__menu">About &amp; homepage → Section photos</p>
                                    <p><strong>Homepage impact photos</strong>, wide, 1920×875 or larger. The numbers are on the Impact numbers tab.</p>
                                </article>
                                <article class="ho-guide-item">
                                    <p class="ho-guide-item__need">Follow Our Journey (three photos)</p>
                                    <p class="ho-guide-item__menu">Site gallery</p>
                                    <p>The three newest Site gallery photos.</p>
                                </article>
                            </div>
                            <p class="ho-callout">Real photos of your artisans and factory make the strongest impression. Replace any stock or placeholder photo as soon as you have your own.</p>
                        </div>

                        <div class="ho-subpanel" data-ho-subpanel="news" hidden>
                            <ol class="ho-steps">
                                <li>Open <strong>Updates</strong> in the admin menu.</li>
                                <li>Add a story: title, story text, and a cover photo. Add a short summary if you like — it is shown on update cards and when the link is shared.</li>
                                <li>Pick the date to show on the update, or leave it empty for today.</li>
                                <li>Select several gallery photos at once and add a caption. They appear below the story.</li>
                                <li>Publish it. It appears on <a href="{{ route('posts') }}">Updates</a> and on the homepage.</li>
                                <li>Open it again with <strong>Edit</strong> to change any text, edit or delete single gallery photos, remove the cover, or use <strong>View on site</strong>.</li>
                                <li>Unpublish or delete it later from the same list. No developer is required.</li>
                            </ol>
                        </div>

                        <div class="ho-subpanel" data-ho-subpanel="photos" hidden>
                            <p class="ho-intro">On any image field you can upload, reuse, or let the site resize the file.</p>
                            <div class="ho-grid ho-grid--3">
                                <article class="ho-card">
                                    <h3>Upload new</h3>
                                    <p>Choose one or several files. Anything larger than 700 KB is resized automatically before saving. Transparent logos stay transparent.</p>
                                </article>
                                <article class="ho-card">
                                    <h3>Choose from library</h3>
                                    <p>Pick a photo already on the site — hero slides, factory shots, products, and more.</p>
                                </article>
                                <article class="ho-card">
                                    <h3>Media gallery</h3>
                                    <p>See every file, where it is used, replace a photo everywhere, or delete unused files.</p>
                                </article>
                            </div>
                            <p class="ho-callout">Landscape photos around 1920×1080 work well for banners. Portrait photos around 900×1200 work well for homepage product cards. Visitors are sent a lighter copy of each photo automatically, so pages stay fast on mobile data.</p>
                        </div>
                    </section>

                    <section class="ho-panel" role="tabpanel" id="panel-requests" aria-labelledby="tab-requests" data-ho-panel="requests" hidden>
                        <h2>How visitor requests work</h2>
                        <p class="ho-intro">Every public form uses the same two buttons: <strong>Submit with WhatsApp</strong> or <strong>Submit via Email</strong>. The request is saved first. A confirmation appears, then WhatsApp or the email app opens so the visitor can send the prepared message.</p>
                        <div class="ho-grid ho-grid--2">
                            <article class="ho-card">
                                <h3>What the visitor does</h3>
                                <ol class="ho-steps ho-steps--compact">
                                    <li>Opens Contact, a product order form, or Get involved. The homepage “Work with us” buttons open Contact with brand or partner topics already ticked.</li>
                                    <li>Enters name, phone, email, and message.</li>
                                    <li>Taps <strong>Submit with WhatsApp</strong> or <strong>Submit via Email</strong>.</li>
                                    <li>Sees a confirmation on the page.</li>
                                    <li>Sends the prepared message in WhatsApp or their email app.</li>
                                </ol>
                            </article>
                            <article class="ho-card">
                                <h3>Where you find it</h3>
                                <ol class="ho-steps ho-steps--compact">
                                    <li><strong>Messages</strong> — general contact inquiries. Use Reply to email them.</li>
                                    <li><strong>Products → Order requests</strong> — questions about a specific product.</li>
                                    <li>Initiative “get involved” requests stay with that community programme.</li>
                                </ol>
                            </article>
                        </div>
                        <p class="ho-callout">Both a WhatsApp number and a site email must be filled in under Site settings, or public forms stay closed so messages are not lost.</p>
                    </section>

                    <section class="ho-panel" role="tabpanel" id="panel-next" aria-labelledby="tab-next" data-ho-panel="next" hidden>
                        <h2>After this demo is approved</h2>
                        <div class="ho-next">
                            <ul class="ho-list">
                                <li>The demo at <strong>web.iremetech.com</strong> moves to <strong>abahizirwanda.org</strong>.</li>
                                <li>The developer will need <strong>cPanel access</strong> (hosting login) to migrate files, the database, and email settings.</li>
                                <li>On the server, a scheduled task (cron) is set up so lighter copies of new photos are made every hour.</li>
                                <li>The live site’s Site settings should be checked: real address, phone, email and social links, which also appear in search results and link previews.</li>
                                <li>Source code can be shared when you need it — for backup, another developer, or your archive.</li>
                                <li>The developer stays available for future upgrades, training, and fixes. You are not left alone after go-live.</li>
                            </ul>
                            <p class="ho-callout">This website is a web application that can later support internal management — for example leave management, HR, orders, and stock. Those modules are <strong>not included in this project</strong>. They can be designed and built later if you agree them separately.</p>
                            <p class="ho-support">
                                Questions during review:<br>
                                <strong>Phone / WhatsApp:</strong> <a href="tel:+250783807409">0783 807 409</a><br>
                                <strong>Email:</strong> <a href="mailto:info@iremetech.com">info@iremetech.com</a>
                            </p>
                        </div>
                    </section>

                    <section class="ho-panel" role="tabpanel" id="panel-feedback" aria-labelledby="tab-feedback" data-ho-panel="feedback" hidden>
                        <h2>Send feedback</h2>
                        <p class="ho-intro">Choose the next step, then rate the same review questions from 1 (poor) to 5 (excellent). That gives a clear way forward before go-live.</p>

                        @if(session('success'))
                            <div class="ho-alert ho-alert--ok">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="ho-alert ho-alert--err">
                                {{ $errors->first('form') ?: 'Please complete the highlighted fields below.' }}
                            </div>
                        @endif

                        <form class="ho-form" action="{{ route('handoverFeedback') }}" method="POST" id="ho-feedback-form">
                            @csrf
                            <div class="site-hp-field" aria-hidden="true">
                                <label for="ho_hp_url">Company URL</label>
                                <input type="text" name="hp_url" id="ho_hp_url" value="" tabindex="-1" autocomplete="off">
                            </div>

                            <fieldset class="ho-fieldset">
                                <legend>1. How can we reach you?</legend>
                                <div class="ho-form__grid">
                                    <label class="ho-field">
                                        <span>Your name <em>*</em></span>
                                        <input type="text" name="names" required maxlength="255" value="{{ old('names') }}" autocomplete="name" placeholder="Full name">
                                        @error('names')<span class="ho-field__error">{{ $message }}</span>@enderror
                                    </label>
                                    <label class="ho-field">
                                        <span>Email <em>*</em></span>
                                        <input type="email" name="email" required maxlength="255" value="{{ old('email') }}" autocomplete="email" placeholder="you@abahizirwanda.org">
                                        @error('email')<span class="ho-field__error">{{ $message }}</span>@enderror
                                    </label>
                                </div>
                            </fieldset>

                            <fieldset class="ho-fieldset">
                                <legend>2. What should we do next?</legend>
                                <p class="ho-field__hint ho-field__hint--block">Select one decision. This is how we know the way forward.</p>
                                <div class="ho-choices" role="radiogroup" aria-label="What should we do next?">
                                    @foreach(\App\Models\HandoverFeedback::decisionOptions() as $value => $label)
                                        <label class="ho-choice">
                                            <input type="radio" name="intent" value="{{ $value }}" required @checked(old('intent') === $value)>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('intent')<span class="ho-field__error">{{ $message }}</span>@enderror
                            </fieldset>

                            <fieldset class="ho-fieldset">
                                <legend>3. Rate this review</legend>
                                <p class="ho-field__hint ho-field__hint--block">1 = Poor &nbsp;·&nbsp; 3 = Good &nbsp;·&nbsp; 5 = Excellent</p>
                                @foreach(\App\Models\HandoverFeedback::ratingQuestions() as $name => $question)
                                    <div class="ho-rating-block">
                                        <p class="ho-rating-q" id="label-{{ $name }}">{{ $question }} <em>*</em></p>
                                        <div class="ho-rating" role="radiogroup" aria-labelledby="label-{{ $name }}">
                                            @foreach(\App\Models\HandoverFeedback::ratingScale() as $score => $scoreLabel)
                                                <label class="ho-rating__opt">
                                                    <input type="radio" name="{{ $name }}" value="{{ $score }}" required @checked((string) old($name) === (string) $score)>
                                                    <span title="{{ $scoreLabel }}">{{ $score }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        <p class="ho-rating__scale" aria-hidden="true"><span>Poor</span><span>Excellent</span></p>
                                        @error($name)<span class="ho-field__error">{{ $message }}</span>@enderror
                                    </div>
                                @endforeach
                            </fieldset>

                            <fieldset class="ho-fieldset">
                                <legend>4. Notes</legend>
                                <label class="ho-field">
                                    <span>Anything we should know?</span>
                                    <textarea name="message" id="ho-feedback-notes" rows="5" maxlength="20000" placeholder="Example: Keep the homepage as it is. Or: Please change the factory heading, and here is what it should say.">{{ old('message') }}</textarea>
                                    <span class="ho-field__hint" id="ho-notes-hint">Optional if you chose to keep as is or to go live. Required if you requested changes or wish to discuss ending the partnership.</span>
                                    @error('message')<span class="ho-field__error">{{ $message }}</span>@enderror
                                </label>
                            </fieldset>

                            <button type="submit" class="ho-btn ho-btn--primary ho-btn--block">Send feedback</button>
                        </form>
                    </section>
                </div>
                <div class="ho-pager">
                    <button type="button" class="ho-pager__btn" data-ho-prev>Back</button>
                    <button type="button" class="ho-pager__btn ho-pager__btn--next" data-ho-next>Next</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var root = document.querySelector('.ho-page');
        if (!root) return;

        var order = ['overview', 'access', 'guide', 'requests', 'next', 'feedback'];
        var nextLabels = {
            overview: 'Next: Log in',
            access: 'Next: Guide',
            guide: 'Next: Requests',
            requests: 'Next: Go live',
            next: 'Next: Feedback',
            feedback: ''
        };

        function activateTab(name) {
            var buttons = root.querySelectorAll('[data-ho-tab]');
            var panels = root.querySelectorAll('[data-ho-panel]');
            buttons.forEach(function (btn) {
                var on = btn.getAttribute('data-ho-tab') === name;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
                if (on && btn.scrollIntoView) {
                    btn.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
                }
            });
            panels.forEach(function (panel) {
                var on = panel.getAttribute('data-ho-panel') === name;
                panel.classList.toggle('is-active', on);
                if (on) {
                    panel.removeAttribute('hidden');
                } else {
                    panel.setAttribute('hidden', '');
                }
            });
            var jump = document.getElementById('ho-jump-select');
            if (jump && jump.value !== name) {
                jump.value = name;
            }
            var idx = order.indexOf(name);
            var prevBtn = root.querySelector('[data-ho-prev]');
            var nextBtn = root.querySelector('[data-ho-next]');
            if (prevBtn) {
                prevBtn.disabled = idx <= 0;
            }
            if (nextBtn) {
                nextBtn.hidden = idx >= order.length - 1;
                nextBtn.textContent = nextLabels[name] || 'Next';
            }
            if (history.replaceState) {
                history.replaceState(null, '', '#' + name);
            }
        }

        root.querySelectorAll('[data-ho-tab]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateTab(btn.getAttribute('data-ho-tab'));
            });
        });

        var jump = document.getElementById('ho-jump-select');
        if (jump) {
            jump.addEventListener('change', function () {
                activateTab(jump.value);
            });
        }

        var prevBtn = root.querySelector('[data-ho-prev]');
        var nextBtn = root.querySelector('[data-ho-next]');
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                var current = (window.location.hash || '').replace('#', '') || 'overview';
                var idx = order.indexOf(current);
                if (idx > 0) {
                    activateTab(order[idx - 1]);
                    window.scrollTo({ top: root.offsetTop - 12, behavior: 'smooth' });
                }
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                var current = (window.location.hash || '').replace('#', '') || 'overview';
                var idx = order.indexOf(current);
                if (idx < order.length - 1) {
                    activateTab(order[idx + 1]);
                    window.scrollTo({ top: root.offsetTop - 12, behavior: 'smooth' });
                }
            });
        }

        root.querySelectorAll('[data-ho-sub]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var name = btn.getAttribute('data-ho-sub');
                root.querySelectorAll('[data-ho-sub]').forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
                root.querySelectorAll('[data-ho-subpanel]').forEach(function (panel) {
                    var on = panel.getAttribute('data-ho-subpanel') === name;
                    panel.classList.toggle('is-active', on);
                    if (on) {
                        panel.removeAttribute('hidden');
                    } else {
                        panel.setAttribute('hidden', '');
                    }
                });
            });
        });

        var start = root.getAttribute('data-ho-start') || 'overview';
        var hash = (window.location.hash || '').replace('#', '');
        if (order.indexOf(hash) !== -1) {
            start = hash;
        }
        activateTab(start);

        document.querySelectorAll('[data-copy]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var value = btn.getAttribute('data-copy') || '';
                var done = function () {
                    var original = btn.textContent;
                    btn.textContent = 'Copied';
                    window.setTimeout(function () { btn.textContent = original; }, 1400);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(value).then(done).catch(done);
                } else {
                    done();
                }
            });
        });

        var form = document.getElementById('ho-feedback-form');
        var notes = document.getElementById('ho-feedback-notes');
        var notesHint = document.getElementById('ho-notes-hint');
        function syncNotesRequired() {
            if (!form || !notes) return;
            var checked = form.querySelector('input[name="intent"]:checked');
            var needs = checked && (checked.value === 'changes' || checked.value === 'end');
            notes.required = !!needs;
            if (needs) {
                notes.setAttribute('minlength', '10');
            } else {
                notes.removeAttribute('minlength');
            }
            if (notesHint) {
                notesHint.textContent = needs
                    ? 'Please add a short note (at least 10 characters) so we know what to change or discuss.'
                    : 'Optional if you chose to keep as is or to go live. Required if you requested changes or wish to discuss ending the partnership.';
            }
        }
        if (form) {
            form.querySelectorAll('input[name="intent"]').forEach(function (input) {
                input.addEventListener('change', syncNotesRequired);
            });
            syncNotesRequired();
        }
    })();
</script>

@endsection
