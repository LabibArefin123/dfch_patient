<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SecurityLog::query();

        // Search filter
        if ($search = $request->get('search')) {
            $query->where('ip_address', 'like', "%{$search}%")
                ->orWhere('url', 'like', "%{$search}%");
        }

        // Attack type filter
        if ($type = $request->get('attack_type')) {
            $query->where('attack_type', $type);
        }

        $logs = $query->latest()->paginate(20);
        $blockedAttempts = \App\Models\SecurityLog::query()
            ->selectRaw('ip_address, attack_type, COUNT(*) as total')
            ->groupBy('ip_address', 'attack_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->ip_address . '|' . $item->attack_type => $item->total
                ];
            });

        return view('security_logs.index', compact('logs', 'blockedAttempts'));
    }

    /**
     * Remove the specified resource.
     */
    public function destroy($id)
    {
        SecurityLog::findOrFail($id)->delete();

        return back()->with('success', 'Log deleted successfully');
    }
}
