{{-- Redirects are handled by SchoolEventController::show() --}}
<script>window.location.replace(@json(route('admin.events.edit', $event->id ?? request()->route('event'))));</script>
