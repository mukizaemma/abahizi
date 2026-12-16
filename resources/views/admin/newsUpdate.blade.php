@extends('layouts.adminbase')

@section('title', 'Edit Update')

@section('sidebar')
    @parent
@endsection

@section('content')
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        @include('admin.includes.sidenav')
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 py-4">
                <div class="admin-page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h1>Edit Update</h1>
                        <p class="text-muted mb-0">Everything on this update's page can be changed here: text, cover photo, gallery photos and captions.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @if($blog->published_at && $blog->slug)
                            <a href="{{ route('postSingle', $blog->slug) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="fas fa-external-link-alt me-1"></i> View on site</a>
                        @endif
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">Back to Updates</a>
                    </div>
                </div>

                <form action="{{ route('updateBlog', $blog->id) }}" method="POST" enctype="multipart/form-data" data-turbo="false">
                    @csrf
                    <div class="card mb-4">
                        <div class="card-header">Story</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" value="{{ old('title', $blog->title) }}" required>
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label">Author <small class="text-muted">(optional)</small></label>
                                    <input type="text" name="author" class="form-control" value="{{ old('author', $blog->author) }}">
                                </div>
                                <div class="col-lg-8">
                                    <label class="form-label">Short summary <small class="text-muted">(optional, up to 300 characters)</small></label>
                                    <textarea class="form-control" rows="2" name="excerpt" maxlength="300" placeholder="Shown on update cards and when the link is shared. Leave empty to use the start of the story.">{{ old('excerpt', $blog->excerpt) }}</textarea>
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label">Date shown on the update</label>
                                    <input type="date" name="published_on" class="form-control" value="{{ old('published_on', optional($blog->published_at)->toDateString()) }}">
                                    <small class="text-muted">Used when you publish. Empty means today.</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Story text</label>
                                    <textarea class="form-control" rows="10" name="body" data-editor="rich">{!! old('body', $blog->body) !!}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">Cover photo <small class="text-muted">(the large photo at the top of the page)</small></div>
                        <div class="card-body">
                            <div class="row g-3 align-items-start">
                                <div class="col-lg-4">
                                    @if($blog->coverUrl())
                                        <img src="{{ $blog->coverUrl() }}" alt="{{ $blog->title }}" class="img-fluid rounded border mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="remove_cover">
                                            <label class="form-check-label" for="remove_cover">Remove the cover photo</label>
                                        </div>
                                    @else
                                        <span class="text-muted">No cover photo yet. The page shows a plain title banner.</span>
                                    @endif
                                </div>
                                <div class="col-lg-8">
                                    <label class="form-label">{{ $blog->coverUrl() ? 'Replace cover photo' : 'Add a cover photo' }}</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    <small class="text-muted">Photos over 700 KB are made smaller automatically.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">Photo gallery ({{ $blog->blogimages->count() }}) <small class="text-muted">— shown below the story</small></div>
                        <div class="card-body">
                            @if($blog->blogimages->isNotEmpty())
                                <div class="row g-3 mb-4">
                                    @foreach($blog->blogimages as $image)
                                        <div class="col-xl-3 col-md-4 col-sm-6">
                                            <div class="border rounded p-2 h-100 d-flex flex-column">
                                                <img src="{{ $image->imageUrl() }}" class="img-fluid rounded mb-2" alt="{{ $image->caption ?: $blog->title }}" style="aspect-ratio:4/3;object-fit:cover;">
                                                <input type="text" class="form-control form-control-sm mb-2" name="gallery_captions[{{ $image->id }}]" value="{{ old('gallery_captions.' . $image->id, $image->caption) }}" placeholder="Caption (optional)" maxlength="255">
                                                <a href="{{ route('deleteBlogImage', $image->id) }}" class="btn btn-outline-danger btn-sm w-100 mt-auto" onclick="return confirm('Delete this gallery photo?')">Delete photo</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <label class="form-label">Add photos <small class="text-muted">(you can select several at once)</small></label>
                                    <input type="file" class="form-control" name="gallery[]" accept="image/*" multiple>
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label">Caption for the new photos <small class="text-muted">(optional)</small></label>
                                    <input type="text" class="form-control" name="new_gallery_caption" maxlength="255" value="{{ old('new_gallery_caption') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <button type="submit" name="status" value="draft" class="btn btn-outline-secondary">{{ $blog->published_at ? 'Unpublish & save as draft' : 'Save as draft' }}</button>
                        <button type="submit" name="status" value="publish" class="btn btn-primary">{{ $blog->published_at ? 'Save changes' : 'Publish now' }}</button>
                    </div>
                </form>

                @include('admin.includes.landing-copy-form', ['group' => 'updates_page', 'title' => 'Labels on every update page'])
            </div>
        </main>
        @include('admin.includes.footer')
    </div>
</div>
@endsection
