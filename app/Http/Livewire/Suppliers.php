<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Supplier;
use Livewire\WithPagination;

class Suppliers extends Component
{
    use WithPagination;

    public string $name    = '';
    public string $company = '';
    public string $email   = '';
    public string $phone   = '';
    public string $address = '';
    public ?int   $supplier_id = null;

    public bool $showModal    = false;
    public bool $updateMode   = false;
    public ?int $deleteTarget = null;
    public bool $showConfirm  = false;

    protected function createRules(): array
    {
        return [
            'name'    => 'required|min:2|max:100',
            'company' => 'nullable|max:150',
            'email'   => 'required|email|unique:suppliers,email',
            'phone'   => 'nullable|max:20',
            'address' => 'nullable|max:255',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'name'    => 'required|min:2|max:100',
            'company' => 'nullable|max:150',
            'email'   => 'required|email|unique:suppliers,email,' . $this->supplier_id,
            'phone'   => 'nullable|max:20',
            'address' => 'nullable|max:255',
        ];
    }

    public function render()
    {
        $suppliers = Supplier::latest()->paginate(8);

        return view('livewire.suppliers', compact('suppliers'));
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->updateMode = false;
        $this->showModal  = true;
    }

    public function openEdit(int $id): void
    {
        $supplier          = Supplier::findOrFail($id);
        $this->supplier_id = $id;
        $this->name        = $supplier->name;
        $this->company     = $supplier->company ?? '';
        $this->email       = $supplier->email;
        $this->phone       = $supplier->phone ?? '';
        $this->address     = $supplier->address ?? '';
        $this->updateMode  = true;
        $this->showModal   = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetErrorBag();
    }

    public function store(): void
    {
        $this->validate($this->createRules());

        Supplier::create([
            'name'    => trim($this->name),
            'company' => trim($this->company) ?: null,
            'email'   => strtolower(trim($this->email)),
            'phone'   => trim($this->phone) ?: null,
            'address' => trim($this->address) ?: null,
        ]);

        session()->flash('success', 'Supplier added successfully.');
        $this->closeModal();
    }

    public function update(): void
    {
        $this->validate($this->updateRules());

        Supplier::findOrFail($this->supplier_id)->update([
            'name'    => trim($this->name),
            'company' => trim($this->company) ?: null,
            'email'   => strtolower(trim($this->email)),
            'phone'   => trim($this->phone) ?: null,
            'address' => trim($this->address) ?: null,
        ]);

        session()->flash('success', 'Supplier updated successfully.');
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteTarget = $id;
        $this->showConfirm  = true;
    }

    public function cancelDelete(): void
    {
        $this->deleteTarget = null;
        $this->showConfirm  = false;
    }

    public function destroy(): void
    {
        if ($this->deleteTarget) {
            Supplier::findOrFail($this->deleteTarget)->delete();
            session()->flash('success', 'Supplier deleted successfully.');
        }
        $this->cancelDelete();
    }

    private function resetForm(): void
    {
        $this->name        = '';
        $this->company     = '';
        $this->email       = '';
        $this->phone       = '';
        $this->address     = '';
        $this->supplier_id = null;
        $this->updateMode  = false;
    }
}
