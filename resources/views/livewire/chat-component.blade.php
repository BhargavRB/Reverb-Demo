<div>
    <div class="mb-4 p-4 border rounded h-96 overflow-y-auto" id="messages">
        @foreach($convo as $msg)
            <div class="mb-2">
                <strong>{{ $msg['username'] }}:</strong> {{ $msg['message'] }}
            </div>
        @endforeach
    </div>
    <form wire:submit="sendMessage" class="mb-4">
        <x-text-input wire:model="message"/>
        <button type="submit" class="bg-blue-500 text-white rounded px-4 py-2 mt-2">Send</button>
    </form>
</div>
