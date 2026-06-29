<?php

declare(strict_types = 1);

namespace App\Livewire\Dashboard;

use App\Models\Conversation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Displays unanswered WhatsApp conversations that have been waiting
 * for more than 2 hours — alerting the team to respond.
 *
 * Mounted on the tenant dashboard. Shows contact name, phone, wait time,
 * and a direct link to open the conversation.
 */
class InactivityAlert extends Component
{
    public int $inactiveCount = 0;

    /** @var \Illuminate\Support\Collection<int, Conversation> */
    public iterable $inactiveConversations;

    /** How many items to show in the expanded list (max 10). */
    private const MAX_VISIBLE = 10;

    /**
     * Mount the component — preload inactive conversations for the current tenant.
     */
    public function mount(): void
    {
        $tenantId = auth()->user()?->tenant_id;

        $this->inactiveConversations = Conversation::query()
            ->where('tenant_id', $tenantId)
            ->inactive()
            ->with('client')
            ->orderBy('last_client_message_at', 'asc')
            ->limit(self::MAX_VISIBLE)
            ->get();

        $this->inactiveCount = Conversation::query()
            ->where('tenant_id', $tenantId)
            ->inactive()
            ->count();
    }

    /**
     * Mark a specific conversation as answered (team member clicked "responder").
     */
    public function markAnswered(int $conversationId): void
    {
        Conversation::where('id', $conversationId)
            ->where('tenant_id', auth()->user()?->tenant_id)
            ->update(['is_answered' => true]);

        // Refresh counts
        $this->mount();
    }

    /**
     * Calculate the wait time in human-readable format.
     */
    public function waitTime(Conversation $conversation): string
    {
        if (! $conversation->last_client_message_at) {
            return 'Sem mensagens';
        }

        $minutes = now()->diffInMinutes($conversation->last_client_message_at);

        if ($minutes < 60) {
            return $minutes . 'm';
        }

        $hours = floor($minutes / 60);
        $mins  = $minutes % 60;

        return $hours > 24
            ? now()->diffInDays($conversation->last_client_message_at) . 'd'
            : sprintf('%sh %dm', $hours, $mins);
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): Factory | View
    {
        return view('livewire.dashboard.inactivity-alert', [
            'maxVisible' => self::MAX_VISIBLE,
        ]);
    }
}
