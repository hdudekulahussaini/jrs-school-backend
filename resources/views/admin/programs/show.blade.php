{{-- Redirects are handled by AcademicProgramController::show() --}}
<script>window.location.replace(@json(route('admin.programs.edit', $program->id ?? request()->route('program'))));</script>
