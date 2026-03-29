@extends('layouts.app')

@section('title', 'قوائم التشغيل')

@section('content')

    <div class="container page-wrapper">
        <div class="top-brand text-start">
            أداة جمع الدورات التعليمية <strong>YouTube Course Scraper</strong>
        </div>

        <section class="hero-section text-start">
            <h1 class="hero-title">جميع الدورات التعليمية من يوتيوب</h1>
            <p class="hero-subtitle">
                أدخل التصنيفات واضغط ابداء - النظام سيجمع الدورات المناسبة تلقائيًا باستخدام الذكاء الاصطناعي
            </p>
        </section>

        <section class="search-card col-lg-10">
            <form method="POST" action="{{ route('playlists.fetch') }}" id="searchForm">
                @csrf

                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-4">
                        <div class="search-actions">
                            <button type="submit" class="btn btn-search" id="submitBtn">
                                <span id="submitText">ابدأ الجمع</span>
                                <span id="submitSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            </button>

                            <button type="button" class="btn btn-stop" disabled>
                                إيقاف
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <label for="categories" class="search-label">
                            أدخل التصنيفات (كل تصنيف في سطر منفصل)
                        </label>

                        <textarea
                            name="categories"
                            id="categories"
                            class="form-control custom-textarea @error('categories') is-invalid @enderror"
                            placeholder="التسويق&#10;البرمجة&#10;الجرافيكس &#10;اللغة الإنجليزية"
                        >{{ old('categories') }}</textarea>

                        @error('categories')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </form>
        </section>

        @if(!empty($selectedCategories))
            @if(session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <section class="mb-4">
                <h2 class="section-title">الدورات المكتشفة</h2>
                <p class="section-subtitle">
                    تم العثور على {{ $selectedCategories?->sum('playlists_count') ?? 0 }} دورة فى {{ trans_choice('categories.count', count($selectedCategories), [], 'ar') }}
                </p>

                <div class="categories-wrap">
                    {{-- ALL --}}
                    <a href="{{ route('playlists.index', [
                        'categories' => request('categories'),
                        'filter' => 'all'
                    ]) }}"
                    class="category-chip {{ ($activeFilter ?? 'all') === 'all' ? 'active' : '' }}">
                        الكل ({{ $selectedCategories->sum('playlists_count') ?? 0 }})
                    </a>

                    @foreach($selectedCategories as $category)
                        <a href="{{ route('playlists.index', [
                            'categories' => request('categories'),
                            'filter' => $category->name
                        ]) }}"
                        class="category-chip {{ ($activeFilter === $category->name) ? 'active' : '' }}">
                            {{ $category->name }} ({{ $category->playlists_count  }})
                        </a>
                    @endforeach

                </div>
            </section>
        @endif

        @if(!empty($selectedCategories) && $playlists && $playlists->count())
            <section>
                <div class="row g-4">
                    @foreach($playlists as $playlist)
                        <div class="col-lg-3 col-md-6">
                            <div class="course-card">
                                <img
                                    src="{{ $playlist->thumbnail ?: 'https://via.placeholder.com/640x360?text=No+Image' }}"
                                    alt="{{ $playlist->title }}"
                                    class="course-thumbnail"
                                >

                                <div class="course-body">
                                    <div class="course-categories">
                                        @foreach($playlist->categories as $category)
                                            <span class="course-category-badge">{{ $category->name }}</span>
                                        @endforeach
                                    </div>

                                    <h3 class="course-title">{{ $playlist->title }}</h3>

                                    <div class="course-channel">
                                        {{ $playlist->channel_name }}
                                    </div>

                                    <p class="course-description">
                                        {{ \Illuminate\Support\Str::limit($playlist->description, 110) }}
                                    </p>

                                    <a
                                        href="https://www.youtube.com/playlist?list={{ $playlist->playlist_id }}"
                                        target="_blank"
                                        class="course-link"
                                    >
                                        عرض القائمة
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    {{ $playlists->links() }}
                </div>
            </section>
        @elseif(!empty($selectedCategories))
            <div class="empty-state">
                <h3 class="mb-2">لا توجد نتائج</h3>
                <p class="mb-0">لم يتم العثور على دورات مطابقة للتصنيفات المدخلة.</p>
            </div>
        @endif
    </div>

@endsection

@section('scripts')
    <script>
        const searchForm = document.getElementById('searchForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitSpinner = document.getElementById('submitSpinner');

        searchForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitText.classList.add('d-none');
            submitSpinner.classList.remove('d-none');
        });
    </script>
@endsection