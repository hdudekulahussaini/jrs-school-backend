{{-- Redirects are handled by HomeFeatureController::show() --}}
<script>window.location.replace(@json(route('admin.features.edit', $feature->id ?? request()->route('feature'))));</script>
