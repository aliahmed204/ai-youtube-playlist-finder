<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'YouTube Course Scraper')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3f3f3;
            font-family: Tahoma, Arial, sans-serif;
            color: #1f1f1f;
        }

        .page-wrapper {
            padding: 32px 0 60px;
        }

        .top-brand {
            font-size: 13px;
            color: #777;
            margin-bottom: 10px;
        }

        .top-brand strong {
            color: #d84b3e;
        }

        .hero-section {
            background: linear-gradient(135deg, #12193d 0%, #17295f 100%);
            color: #fff;
            border-radius: 0;
            padding: 34px 30px 110px;
            position: relative;
        }

        .hero-title {
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .hero-subtitle {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0;
        }

        .search-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin: -72px auto 36px;
            position: relative;
            z-index: 2;
            padding: 24px;
        }

        .search-label {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }

        .form-control.custom-textarea {
            min-height: 180px;
            resize: vertical;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 15px;
            line-height: 1.9;
        }

        .btn-search {
            background: #dc4d3f;
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            height: 48px;
        }

        .btn-search:hover,
        .btn-search:focus {
            background: #c84336;
            color: #fff;
        }

        .btn-stop {
            background: #f8f8f8;
            border: 1px solid #ddd;
            color: #555;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 14px;
            width: 100%;
        }

        .search-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            height: 100%;
            justify-content: flex-end;
        }

        .section-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .section-subtitle {
            color: #8b8b8b;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .categories-wrap {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .category-chip {
            background: #f1f1f1;
            color: #444;
            border-radius: 999px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .category-chip.active {
            background: #dc4d3f;
            color: #fff;
        }

        .course-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            height: 100%;
            background: #fff;
        }

        .course-thumbnail {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #ddd;
        }

        .course-body {
            padding: 14px;
        }

        .course-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }

        .course-category-badge {
            background: #1f1f1f;
            color: #fff;
            font-size: 11px;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .course-title {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.6;
            min-height: 52px;
            margin-bottom: 8px;
        }

        .course-channel {
            color: #888;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .course-description {
            font-size: 13px;
            color: #666;
            line-height: 1.7;
            min-height: 65px;
            margin-bottom: 14px;
        }

        .course-link {
            font-size: 13px;
            font-weight: 700;
            color: #dc4d3f;
            text-decoration: none;
        }

        .course-link:hover {
            color: #c84336;
        }

        .empty-state {
            background: #fff;
            border-radius: 14px;
            padding: 50px 20px;
            text-align: center;
            color: #777;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .pagination {
            justify-content: center;
            margin-top: 28px;
        }

        .page-link {
            color: #444;
            border-radius: 8px !important;
            margin: 0 3px;
            border: 1px solid #e2e2e2;
        }

        .page-item.active .page-link {
            background-color: #dc4d3f;
            border-color: #dc4d3f;
        }

        .category-chip {
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .category-chip:hover {
            background: #e5e5e5;
        }

        @media (max-width: 991.98px) {
            .hero-section {
                padding: 28px 20px 95px;
            }

            .hero-title {
                font-size: 28px;
            }

            .search-card {
                margin-top: -55px;
            }

            .search-actions {
                margin-top: 18px;
            }
        }
    </style>

    @yield('styles')
</head>
