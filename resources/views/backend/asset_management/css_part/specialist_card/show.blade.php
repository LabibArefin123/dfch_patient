<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/lanyard_format/layout_1.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/lanyard_format/layout_2.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/lanyard_format/layout_3.css') }}">

{{-- CARD 1 CSS --}}
{{-- CARD 1 CSS (base part) --}}
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_base_front_layout.css') }}">
<link rel="stylesheet"  href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_base_preview.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_base_front.css') }}">

{{-- CARD 1 CSS (front part) --}}
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_front_layout.css') }}">
<link rel="stylesheet"  href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_front_header.css') }}">
<link rel="stylesheet"  href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_front_profile.css') }}">
<link rel="stylesheet"  href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_front_footer.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_elements.css') }}">

{{-- CARD 1 CSS (back part) --}}
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_back_layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_back_header.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_back_content.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_1/card_design_1_back_footer.css') }}">

{{-- CARD 2 CSS Files --}}
{{-- CARD 2 CSS (Layout Card) --}}
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_2/card_design_2_layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_2/card_design_2_photo.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_2/card_design_2_content.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/card_format/card_2/card_design_2_footer.css') }}">

{{-- CARD 2 CSS (Front Card) --}}
@include('backend.asset_management.css_part.specialist_card.card_format.front_part.layout_2')
{{-- CARD 2 CSS (Back Card) --}}
@include('backend.asset_management.css_part.specialist_card.card_format.back_part.layout_2')
{{-- CARD 3 CSS (Front Card) --}}
@include('backend.asset_management.css_part.specialist_card.card_format.front_part.layout_3')
{{-- CARD 3 CSS (BACK Card) --}}
@include('backend.asset_management.css_part.specialist_card.card_format.back_part.layout_3')

<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/show_page/layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/show_page/lanyard_print_format.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/specialist_card/show_page/whatsapp_whole.css') }}">
{{-- Print Preview Front Part --}}
@include('backend.asset_management.css_part.specialist_card.card_format.print_preview.front_part.front')
{{-- Print Preview Back Part --}}
@include('backend.asset_management.css_part.specialist_card.card_format.print_preview.back_part.back')
