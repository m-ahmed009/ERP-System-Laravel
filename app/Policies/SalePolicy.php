<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SalePolicy
{
    public function view(User $user, Sale $sale)
    {
        return $user->hasRole('admin') ||
               $user->hasRole('manager') ||
               ($user->hasRole('salesperson') && $sale->salesperson_id == $user->id);
    }

    public function create(User $user)
    {
        return $user->hasAnyRole(['admin', 'manager', 'salesperson']);
    }

    public function update(User $user, Sale $sale)
    {
        return $user->hasRole('admin') ||
               $user->hasRole('manager') ||
               ($user->hasRole('salesperson') && $sale->salesperson_id == $user->id);
    }

    public function delete(User $user, Sale $sale)
    {
        return $user->hasRole('admin');
    }
}
