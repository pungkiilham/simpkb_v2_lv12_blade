<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIM PKB v2.1.1 By Estro Hutama</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="icon" type="image/png" href="{{ asset('assets/logodishub.png') }}">
    <!-- Scripts -->
    {{-- <script src="{{ asset('assets_admin/vendors/jquery/jquery-3.6.1.min.js') }}"></script> --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    {{-- Alpine CDN DIHAPUS di v2.1: Livewire 4 sudah membundel Alpine (hindari dua instance) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        /* ===== Select2 Tailwind Override ===== */
        /* Match style: rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 */

        .select2-container--default .select2-selection--single {
            border: 2px solid #D1D5DB;
            /* border-gray-300 */
            border-radius: 0.5rem;
            /* rounded-lg */
            height: auto;
            min-height: 2rem;
            padding: 2px 8px;
            /* py-1 px-2 */
            transition: all 0.15s ease-in-out;
            background-color: #fff;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5rem;
            padding-left: 0;
            padding-right: 1.5rem;
            color: #374151;
            /* text-gray-700 */
            font-size: 0.875rem;
            /* text-sm */
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #9CA3AF;
            /* text-gray-400 */
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            top: 0;
            right: 6px;
        }

        /* Focus / Open state */
        .select2-container--default.select2-container--open .select2-selection--single,
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #3B82F6;
            /* focus:border-blue-500 */
            box-shadow: 0 0 0 3px rgba(191, 219, 254, 0.5);
            /* focus:ring-blue-200 focus:ring-opacity-50 */
            outline: none;
        }

        /* Clear button */
        .select2-container--default .select2-selection--single .select2-selection__clear {
            margin-right: 1px;
            font-size: 1rem;
            line-height: 1.5rem;
            color: #6B7280;
        }

        /* Dropdown panel */
        .select2-dropdown {
            border: 2px solid #3B82F6;
            /* blue when open */
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .select2-container--open .select2-dropdown--below {
            border-top: none;
            border-radius: 0 0 0.5rem 0.5rem;
        }

        .select2-container--open .select2-dropdown--above {
            border-bottom: none;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .select2-container--open .select2-selection--single {
            border-radius: 0.5rem;
            /* keep rounded even when open */
        }

        /* Search box inside dropdown */
        .select2-search--dropdown .select2-search__field {
            border: 2px solid #D1D5DB;
            border-radius: 0.375rem;
            padding: 4px 8px;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s;
        }

        .select2-search--dropdown .select2-search__field:focus {
            border-color: #3B82F6;
        }

        /* Option items */
        .select2-results__option {
            font-size: 0.875rem;
            padding: 6px 10px;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #3B82F6;
            /* blue-500 */
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: #EFF6FF;
            /* blue-50 */
            color: #1D4ED8;
            /* blue-700 */
        }

        /* Disabled state */
        .select2-container--default.select2-container--disabled .select2-selection--single {
            background-color: #F3F4F6;
            /* gray-100 */
            cursor: not-allowed;
            opacity: 0.7;
        }
    </style>
</head>