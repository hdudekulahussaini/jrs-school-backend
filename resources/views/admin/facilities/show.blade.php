{{-- Redirects are handled by FacilityController::show() --}}
<script>window.location.replace(@json(route('admin.facilities.edit', $facility->id ?? request()->route('facility'))));</script>
