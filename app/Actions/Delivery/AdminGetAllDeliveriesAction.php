<?php

namespace App\Actions\Delivery;

use App\Models\Delivery;
use Illuminate\Http\Request;

class AdminGetAllDeliveriesAction
{
    public function execute(Request $request)
    {
        $perPage = $request->get('per_page', 10); 

        $query = Delivery::query()
            ->with(['customer', 'payment'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('customer_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query->paginate($perPage);
    }
}
