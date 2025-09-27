<?php

namespace App\Livewire;

use App\Events\MessageEvent;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatComponent extends Component
{
    public $message;
    public $convo = [];

    public function mount()
    {
        $messages = \App\Models\Message::with('user')->get()->toArray();

        foreach ($messages as $msg) {
            $this->convo[] = [
                'username' => $msg['user']['name'],
                'message' => $msg['message']
            ];
        }
    }

    #[On('echo:our-channel,MessageEvent')]
    public function listenFormessage($data)
    {
        $this->convo[] = [
            'username' => $data['username'],
            'message' => $data['message']
        ];
    }

    public function sendMessage()
    {
        MessageEvent::dispatch(Auth::id(), $this->message);
        $this->message = "";
    }

    public function render()
    {
        return view('livewire.chat-component');
    }
}
