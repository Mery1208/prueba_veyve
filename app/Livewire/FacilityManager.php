<?php

namespace App\Livewire;

use App\Models\Facility;
use App\Models\Reserva;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class FacilityManager extends Component
{
    public $name, $description, $location, $facility_id;
    public $facilities;
    public $selectedFacility;
    public $isEditMode = false;
    
    public $date;
    public $start_time;
    public $end_time;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
    ]

    public function render()
    {
        $this->facilities = Facility::all();
    }

    public function openReservationModal($facilityId)
    {
        $this->selectedFacility = Facility::find($facilityId);
        $this->date = '';
        $this->start_time = '';
        $this->end_time = '';
        $this->showReservationModal = true;
    }

    public function closeReservationModal()
    {
        $this->showReservationModal = false;
        $this->selectedFacility = null;
    }

    public function reserve()
    {
        $this->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $conflict = Reserva::where('facility_id', $this->selectedFacility->id)
            ->where('date', $this->date)
            ->where(function ($query) {
                $query->whereBetween('start_time', [$this->start_time, $this->end_time])
                      ->orWhereBetween('end_time', [$this->start_time, $this->end_time])
                      ->orWhere(function ($q) {
                          $q->where('start_time', '<=', $this->start_time)
                            ->where('end_time', '>=', $this->end_time);
                      });
            })
            ->exists();

        if ($conflict) {
            session()->flash('error', 'La instalación ya está reservada en ese horario.');
            return;
        }

        // Crear la reserva
        Reserva::create([
            'user_id' => Auth::id(),
            'facility_id' => $this->selectedFacility->id,
            'date' => $this->date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);

        session()->flash('message', 'Reserva realizada con éxito.');
        $this->closeReservationModal();
    }

    public function render()
    {
        return view('livewire.facility-manager');
    }
}