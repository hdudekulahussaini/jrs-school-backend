{{-- Redirects are handled by HeroSliderController::show() --}}
<script>window.location.replace(@json(route('admin.sliders.edit', $slider->id ?? request()->route('slider'))));</script>
