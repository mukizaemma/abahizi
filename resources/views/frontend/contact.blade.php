@extends('layouts.frontbase')

@section('title', __('site.nav.contact'))

@section('content')

    @include('frontend.includes.page-header', [
        'pageKey' => 'contact',
        'title' => __('site.nav.contact'),
        'caption' => 'You can contact us by phone, email, or at our workshop in Masoro.',
    ])

    @php
        $mapEmbedRaw = trim((string) ($setting->google_map_embed_code ?? ''));
        $mapSrc = '';
        $mapIframeHtml = '';

        if ($mapEmbedRaw !== '') {
            if (stripos($mapEmbedRaw, '<iframe') !== false) {
                $mapIframeHtml = $mapEmbedRaw;
            } else {
                $mapSrc = $mapEmbedRaw;
            }
        }

        $defaultMapSrc = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.434670504606!2d30.1565774!3d-1.9806325999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19dca75ea871adfd%3A0x807deb18c1a0592f!2sImpact%20Life%20Mission!5e0!3m2!1sen!2srw!4v1755602240867!5m2!1sen!2srw';
        $resolvedMapSrc = $mapSrc !== '' ? $mapSrc : $defaultMapSrc;
        $productReference = $product->title ?? old('product_reference');
        $channelsReady = $formChannels['channels_ready'] ?? false;
        $contactInterestOptions = \App\Support\FormChannelService::contactInterestLabels();
        $oldInterests = (array) old('interests', []);
        // Arriving from a homepage "Work with us" path: pre-tick the matching interests.
        $contactTopic = in_array(request('topic'), ['brand', 'partner'], true) ? request('topic') : null;
        if ($contactTopic && $oldInterests === []) {
            $oldInterests = $contactTopic === 'brand'
                ? ['manufacturing', 'wholesale']
                : ['partnership', 'fundraising'];
        }
    @endphp

    <section class="contact-page-shell pt-40 pb-50 grey-bg">
        <div class="container">
            <div class="contact-intro">
                <h2 class="contact-intro__title">{{ \App\Support\SiteCopy::get('contact_intro_title') }}</h2>
                <p class="contact-intro__lead">{{ \App\Support\SiteCopy::get('contact_intro_lead') }}</p>
            </div>

            <div class="row g-3 contact-page-shell__stats">
                <div class="col-md-4">
                    <article class="contact-stat-card h-100">
                        <span class="contact-stat-card__icon"><i class="flaticon-phone"></i></span>
                        <div>
                            <h3 class="contact-stat-card__title">Phone</h3>
                            <a class="contact-stat-card__value" href="tel:{{ $contact->phone ?? '' }}">{{ $contact->phone ?? '' }}</a>
                            @if(!empty($contact->phone2))
                                <a class="contact-stat-card__value" href="tel:{{ $contact->phone2 }}">{{ $contact->phone2 }}</a>
                            @endif
                        </div>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="contact-stat-card h-100">
                        <span class="contact-stat-card__icon"><i class="flaticon-email"></i></span>
                        <div>
                            <h3 class="contact-stat-card__title">Email</h3>
                            <a class="contact-stat-card__value" href="mailto:{{ $contact->email ?? '' }}">{{ $contact->email ?? '' }}</a>
                        </div>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="contact-stat-card h-100">
                        <span class="contact-stat-card__icon"><i class="flaticon-location"></i></span>
                        <div>
                            <h3 class="contact-stat-card__title">Visit</h3>
                            <p class="contact-stat-card__value mb-0">{{ $contact->address ?? 'Masoro, Rulindo District' }}, Rwanda</p>
                        </div>
                    </article>
                </div>
            </div>

            <div class="contact-split" id="contact-form">
                <div class="contact-split__form">
                    <div class="contact-form-zone__intro">
                        <h2 class="contact-form-zone__title">If it is easier, send the form below</h2>
                        <p class="contact-page-lead mb-0">Tell us more about how we can partner — custom bags, collaboration, training, or a visit. Submit with WhatsApp or email; we save your request, then open the app so you can send the prepared message.</p>
                    </div>

                    @if($contactTopic)
                        <div class="alert alert-light border contact-form-zone__alert contact-topic-note">
                            <i class="fas {{ $contactTopic === 'brand' ? 'fa-industry' : 'fa-hand-holding-heart' }} me-2" aria-hidden="true"></i>
                            {{ $contactTopic === 'brand' ? __('site.landing.path_brand_note') : __('site.landing.path_partner_note') }}
                        </div>
                    @endif

                    @if(!empty($product))
                        <div class="alert alert-light border contact-form-zone__alert">
                            You are inquiring about <strong>{{ $product->title }}</strong>. This will be included in your message.
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success contact-form-zone__alert">{{ session('success') }}</div>
                    @endif
                    @if(session('info'))
                        <div class="alert alert-info contact-form-zone__alert">{{ session('info') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger contact-form-zone__alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="contact-form-card site-form-card">
                        <div class="contact-form-card__accent" aria-hidden="true"></div>
                        <div class="contact-form-card__body">
                            @if(! $channelsReady)
                                <div class="alert alert-warning mb-0">
                                    <strong>Form temporarily unavailable.</strong>
                                    An administrator must configure a valid <strong>email</strong> and <strong>WhatsApp phone number</strong> in site settings before inquiries can be submitted.
                                </div>
                            @else
                                <form action="{{ route('sendMessage') }}" method="POST" class="row g-3 site-channel-form site-partner-form" data-form-type="contact" novalidate>
                                    @csrf
                                    <input type="hidden" name="started_at" value="{{ now()->timestamp }}">
                                    @if(!empty($productReference))
                                        <input type="hidden" name="product_reference" value="{{ $productReference }}">
                                    @endif
                                    <div class="site-hp-field" aria-hidden="true">
                                        <label for="website_contact">Website</label>
                                        <input type="text" name="website" id="website_contact" tabindex="-1" autocomplete="off">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Full name <span class="text-danger">*</span></label>
                                        <input type="text" name="names" class="form-control" required maxlength="255" value="{{ old('names') }}" autocomplete="name" placeholder="Your full name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                                        <input type="tel" name="phone" class="form-control" required minlength="10" maxlength="64" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" pattern="[\d\s\+\-\(\)]{10,}" placeholder="+250 …">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" required maxlength="255" value="{{ old('email') }}" autocomplete="email" placeholder="you@company.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Organisation <span class="text-muted small">(optional)</span></label>
                                        <input type="text" name="organization" class="form-control" maxlength="255" value="{{ old('organization') }}" placeholder="Company, brand, NGO…">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label mb-2">What is this about?</label>
                                        <div class="row g-2 get-involved-checks">
                                            @foreach($contactInterestOptions as $val => $label)
                                                <div class="col-sm-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="interests[]" value="{{ $val }}" id="contact_int_{{ $val }}" {{ in_array($val, $oldInterests, true) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="contact_int_{{ $val }}">{{ $label }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">How can we partner? <span class="text-danger">*</span></label>
                                        <textarea name="message" class="form-control" rows="4" required minlength="10" maxlength="20000" placeholder="Share your idea, timeline, quantities, or questions…">{{ old('message') }}</textarea>
                                    </div>
                                    @include('frontend.includes.form-channel-submit', ['formType' => 'contact', 'formSource' => 'contact'])
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <aside class="contact-split__map">
                    <div class="contact-map-card">
                        <div class="contact-map-wrap contact-map-wrap--beside">
                            @if($mapIframeHtml !== '')
                                <div class="contact-map-wrap__frame">
                                    {!! $mapIframeHtml !!}
                                </div>
                            @else
                                <iframe src="{{ $resolvedMapSrc }}" width="100%" height="100%" class="contact-map-wrap__iframe" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Abahizi CBC location map"></iframe>
                            @endif
                        </div>
                        <div class="contact-map-caption">
                            <span class="contact-map-caption__label">Workshop</span>
                            <span class="contact-map-caption__value">{{ $contact->address ?? 'Masoro, Rulindo District' }} · Rwanda</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@endsection
