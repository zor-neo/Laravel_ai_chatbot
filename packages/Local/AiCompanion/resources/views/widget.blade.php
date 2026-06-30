@if (config('ai-companion.enabled', true))
    <link rel="stylesheet" href="{{ asset('vendor/ai-companion/ai-companion/widget.css') }}">

    <div
        id="summie-widget"
        data-csrf-token="{{ csrf_token() }}"
        data-session-url="{{ route('ai-companion.session') }}"
        data-chat-url="{{ route('ai-companion.chat') }}"
    >
        <button id="summie-toggle" type="button">
            Summie
        </button>

        <div id="summie-panel" hidden>
            <div id="summie-header">
                <strong>Summie</strong>
                <span>Learning guide</span>
                <button id="summie-close" type="button">&times;</button>
            </div>

            <div id="summie-messages"></div>

            <form id="summie-form">
                <input
                    id="summie-input"
                    type="text"
                    placeholder="Ask about a learning path, concept, or practice plan..."
                    autocomplete="off"
                >
                <button type="submit">Send</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('vendor/ai-companion/ai-companion/widget.js') }}"></script>
@endif
