@extends('adminlte::page')
@section('title', 'Specialist Card Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-id-card text-danger"></i> Specialist Card</h1>
        <div>
            <a href="{{ route('specialist-cards.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i>
                Back</a>
        </div>
    </div>
    

    <div class="design-selection-card">
        <div class="design-selection-header">
            <i class="fas fa-id-card"></i>
            <div>
                <h4>Select Your Card Design</h4>
                <p>
                    Choose the ID card style that best matches your preference. The preview below will update instantly so
                    you can compare each design before making your choice.
                </p>
            </div>
        </div>

        <select name="card_theme" id="card_theme" class="form-control">
            <option value="1" selected>Theme 1</option>
            <option value="2">Theme 2</option>
            <option value="3">Theme 3</option>
        </select>
    </div>

    @include('backend.specialist_management.card_management.modals.print_preview_modal')
    <div class="card-preview-container">
        {{-- ========================= CARD DESIGN 1A ========================= --}}
        <div class="card-preview-middle">
            {{-- ========================= FRONT SIDE ========================= --}}
            @include('backend.specialist_management.card_management.format_card.frontcard_layout.front_1')
            {{-- ========================= BACK SIDE ========================= --}}
            @include('backend.specialist_management.card_management.format_card.backcard_layout.back_1')
        </div>
    </div>
    <div class="card-preview-container2">
        {{-- ========================= CARD DESIGN 1B ========================= --}}
        {{-- ========================= FRONT SIDE ========================= --}}
        @include('backend.specialist_management.card_management.format_card.frontcard_layout.front_2')
        {{-- ========================= BACK SIDE ========================= --}}
        @include('backend.specialist_management.card_management.format_card.backcard_layout.back_2')
    </div>
    <div class="card-preview-container3">
        {{-- ========================= CARD DESIGN 1C ========================= --}}
        {{-- ========================= FRONT SIDE ========================= --}}
        @include('backend.specialist_management.card_management.format_card.frontcard_layout.front_3')
        {{-- ========================= BACK SIDE ========================= --}}
        @include('backend.specialist_management.card_management.format_card.backcard_layout.back_3')
    </div>

    <div class="print-button-container">
        <button type="button" class="btn btn-danger" id="openFrontPrintPreview">

            <i class="fas fa-id-card"></i>
            Print Front Card
        </button>


        <button type="button" class="btn btn-danger" id="openBackPrintPreview">

            <i class="fas fa-id-card-alt"></i>
            Print Back Card
        </button>


        <button type="button" class="btn btn-dark" id="openWholePrintPreview">

            <i class="fas fa-print"></i>
            Print Whole Card
        </button>

        <button type="button" class="btn btn-secondary print-preview-email-btn">
            <i class="fas fa-envelope"></i> Pass via Email
        </button>
    </div>

    <div class="design-selection-card mt-4">
        <div class="design-selection-header">
            <i class="fas fa-ribbon"></i>
            <div>
                <h4>Select Your Lanyard Design</h4>
                <p>
                    Pick a matching lanyard style to complete the specialist ID card. Try different combinations to find the
                    best professional appearance.
                </p>
            </div>
        </div>

        <select name="lanyard_theme" id="lanyard_theme" class="form-control">
            <option value="1" selected>Theme 1</option>
            <option value="2">Theme 2</option>
            <option value="3">Theme 3</option>
        </select>
    </div>

    <div class="print-button-container mb-4">
        <button type="button" class="btn btn-danger whole-card-print-btn">
            <i class="fas fa-print"></i>
            Print Whole Card
        </button>

        <button type="button" class="btn btn-info whole-card-preview-btn">
            <i class="fas fa-eye"></i>
            Preview Whole Card
        </button>

        <button type="button" class="btn btn-success whole-card-whatsapp-btn">
            <i class="fab fa-whatsapp"></i>
            WhatsApp Whole Card
        </button>

        <button type="button" class="btn btn-secondary whole-card-email-btn">
            <i class="fas fa-envelope"></i>
            Email Whole Card
        </button>

    </div>

    <div class="lanyard-preview-container">
        @include('backend.specialist_management.card_management.format_card.lanyards.design_1')
    </div>

    <div class="lanyard-preview-container2">
        @include('backend.specialist_management.card_management.format_card.lanyards.design_2')
    </div>

    <div class="lanyard-preview-container3">
        @include('backend.specialist_management.card_management.format_card.lanyards.design_3')
    </div>
    <div style="height:50px;"></div>
@stop

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    {{-- Individual Toggle Action --}}
    <script src="{{ asset('js/backend/specialist_management/show_page/specialist_card_toggle.js') }}"></script>
    <script src="{{ asset('js/backend/specialist_management/show_page/specialist_lanyard_toggle.js') }}"></script>

    {{-- START OF GENERIC PRINT --}}
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview/print_preview_init.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview/print_preview_state.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview/print_preview_validation.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview/print_preview_print.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview/print_preview_cleanup.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview/print_preview_events.js') }}">
    </script>
    {{-- END OF GENERIC PRINT --}}

    {{-- Email Preview Start --}}
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_email/print_preview_email_init.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_email/print_preview_email_theme.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_email/print_preview_email_modal.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_email/print_preview_email_image.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_email/print_preview_email_send.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_email/print_preview_email_events.js') }}">
    </script>
    {{-- EMAIL PREVIEW END --}}

    {{-- PRINT PREVIEW COMMON START --}}
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_common/print_preview_common_init.js') }}">
    </script>

    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_common/print_preview_common_theme.js') }}">
    </script>

    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_common/print_preview_common_cards.js') }}">
    </script>

    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_common/print_preview_common_generate.js') }}">
    </script>

    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_common/print_preview_common_layout.js') }}">
    </script>

    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_common/print_preview_common_events.js') }}">
    </script>
    {{-- PRINT PREVIEW COMMON END --}}

    {{-- Front Print Preview Start --}}
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_front/print_preview_front_init.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_front/print_preview_front_source.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_front/print_preview_front_generate.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_front/print_preview_front_scale.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_front/print_preview_front_print.js') }}">
    </script>
    {{-- Front Print Preview End --}}

    {{-- Back Print Preview Start --}}
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_back/print_preview_back_init.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_back/print_preview_back_source.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_back/print_preview_back_generate.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_back/print_preview_back_scale.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_back/print_preview_back_print.js') }}">
    </script>
    {{-- Back Print Preview End --}}

    {{-- Whole Print Preview Start --}}
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_whole/print_preview_whole_init.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_whole/print_preview_whole_source.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_whole/print_preview_whole_generate.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_whole/print_preview_whole_scale.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/specialist_management/show_page/card_format/print_preview_whole/print_preview_whole_print.js') }}">
    </script>
    {{-- Whole Print Preview End --}}

    {{-- Individual Lanyard Button Action --}}
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/lanyard_print_preview.js') }}">
    </script>
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/print_whatsapp_action.js') }}">
    </script>
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/print_preview_action.js') }}">
    </script>

    {{-- Whole Lanyard Button Action --}}
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/print_whole_card.js') }}"></script>
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/print_whole_preview.js') }}"></script>
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/print_whole_whatsapp.js') }}">
    </script>
    <script src="{{ asset('js/backend/specialist_management/show_page/lanyard_format/print_whole_email.js') }}"></script>
@endsection
