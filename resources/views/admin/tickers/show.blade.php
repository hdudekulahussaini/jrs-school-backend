{{-- Redirects are handled by NewsTickerController::show() --}}
<script>window.location.replace(@json(route('admin.tickers.edit', $ticker->id ?? request()->route('ticker'))));</script>
