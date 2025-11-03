<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

trait LogsRegistry
{
    public function log(string $module, $oldData, $newData): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'module' => $module,
            'old_data' => $oldData,
            'new_data' => $newData,
            'date' => Carbon::now()->format('d/m/Y H:i')
        ]);
    }
}
