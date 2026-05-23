<?php

declare(strict_types = 1);

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OnboardingTour extends Component
{
    public int $currentStep = 1;

    public int $totalSteps = 4;

    public bool $visible = false;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();

        if ($user && ! $user->onboarding_completed) {
            $this->visible = true;
        }
    }

    /**
     * Move to the next step.
     */
    public function nextStep(): void
    {
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        } else {
            $this->complete();
        }
    }

    /**
     * Move to the previous step.
     */
    public function prevStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    /**
     * Skip the onboarding tour.
     */
    public function skip(): void
    {
        $this->complete();
    }

    /**
     * Complete the onboarding tour and update user completion flag.
     */
    protected function complete(): void
    {
        $user = Auth::user();

        if ($user) {
            $user->update(['onboarding_completed' => true]);
        }

        $this->visible = false;
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.components.onboarding-tour');
    }
}
