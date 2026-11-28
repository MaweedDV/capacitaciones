<?php

namespace App\Http\Controllers\BackendFuncionario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificacionesController extends Controller
{
    public function index(Request $request)
    {
        $notificaciones = $request->user()->notifications()->latest()->paginate(15);
        return view('backendFuncionario.section.notificaciones.index', compact('notificaciones'));
    }

    public function resumen(Request $request)
    {
        $usuario = $request->user();
        $avisosRecientes = $usuario->notifications()->latest()->limit(5)->get();
        $avisosSinLeer = $usuario->unreadNotifications()->count();

        return response()->json([
            'sin_leer' => $avisosSinLeer,
            'html' => view('layouts.common.notifications_items', compact('avisosRecientes'))->render(),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function leer(Request $request, string $id)
    {
        $notificacion = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notificacion->markAsRead();
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        return back()->with('success', 'Notificación marcada como leída.');
    }
}
