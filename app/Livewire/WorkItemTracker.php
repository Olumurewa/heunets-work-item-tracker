<?php

namespace App\Livewire;

use App\Models\WorkItem;
use Livewire\Component;

class WorkItemTracker extends Component
{
    public $title = '';

    public $description = '';

    public $workItems = [];

    public function mount()
    {
        $this->workItems = WorkItem::all();
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        WorkItem::create([
            'title' => $this->title,
            'description' => $this->description,
        ]);

        $this->reset(['title', 'description']);
        $this->workItems = WorkItem::all();
    }

    public function render()
    {
        return view('livewire.work-item-tracker');
    }
}
