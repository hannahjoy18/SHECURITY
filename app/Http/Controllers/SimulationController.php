<?php

namespace App\Http\Controllers;

use App\Models\SimulationEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SimulationController extends Controller
{
    private function participantId(Request $request): string
    {
        if (!$request->session()->has('simulation_participant_id')) {
            $request->session()->put(
                'simulation_participant_id',
                (string) Str::uuid()
            );
        }

        return $request->session()->get('simulation_participant_id');
    }

    private function recordEvent(Request $request, string $eventType): void
    {
        SimulationEvent::create([
            'participant_id' => $this->participantId($request),
            'event_type' => $eventType,
            'occurred_at' => now(),
        ]);
    }

    public function inbox(Request $request)
    {
        return view('inbox');
    }

    public function openEmail(Request $request)
    {
        $this->recordEvent($request, 'email_opened');

        return redirect()->route('inbox');
    }

    public function clickLink(Request $request)
    {
        $this->recordEvent($request, 'link_clicked');

        return redirect()->route('simulation');
    }

    public function submitSimulation(Request $request)
    {
        // Never save or log submitted passwords.
        $this->recordEvent($request, 'form_submitted');

        return redirect()->route('simulation.results');
    }

    public function results()
    {
        return view('simulation-results');
    }
}
