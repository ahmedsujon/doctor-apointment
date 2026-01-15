<?php
namespace App\Livewire\Admin\RolePermissions;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PermissionsComponent extends Component
{
    public $permissions = [];

    public function mount()
    {
        // get all distinct labels
        $labels = DB::table('permissions')
            ->select('label')
            ->distinct()
            ->orderBy('label', 'ASC')
            ->pluck('label');

        foreach ($labels as $label) {
            // get all distinct bases under this label
            $bases = DB::table('permissions')
                ->where('label', $label)
                ->select('base')
                ->distinct()
                ->orderBy('base', 'ASC')
                ->pluck('base');

            $items = [];
            foreach ($bases as $base) {
                $perms = DB::table('permissions')
                    ->where('base', $base)
                    ->where('label', $label)
                    ->orderBy('id', 'ASC')
                    ->get();

                $items[] = [
                    'base'  => $base,
                    'perms' => $perms,
                ];
            }

            $this->permissions[] = [
                'label' => $label,
                'items' => $items,
            ];
        }
    }

    public function render()
    {
        return view('livewire.admin.role-permissions.permissions-component')->layout('livewire.admin.layouts.base');
    }
}
