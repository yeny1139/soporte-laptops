<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTecnicoRequest;
use App\Http\Requests\UpdateTecnicoRequest;
use App\Models\Tecnico;
use App\Models\User;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    private function autorizarAdmin(): void
    {
        if (Auth::user()?->rol !== 'administrador') {
            abort(403, 'Solo el administrador puede gestionar el personal técnico.');
        }
    }

    public function index(Request $request)
    {
        $this->autorizarAdmin();

        $buscar       = trim($request->input('buscar', ''));
        $especialidad = $request->input('especialidad');
        $estado       = $request->input('estado', 'activos');

        $tecnicos = Tecnico::query()
            ->deEspecialidad($especialidad)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('apellidos', 'ilike', "%{$buscar}%")
                        ->orWhere('dni', 'like', "{$buscar}%")
                        ->orWhere('codigo_tecnico', 'ilike', "{$buscar}%");
                });
            })
            ->withCount('ordenesServicio')
            ->with('user')
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view('tecnicos.index', compact('tecnicos', 'buscar', 'especialidad', 'estado'));
    }

    public function create()
    {
        $this->autorizarAdmin();

        return view('tecnicos.create', [
            'tecnico' => new Tecnico(),
            'cuentas' => $this->cuentasDisponibles(),
        ]);
    }

    public function store(StoreTecnicoRequest $request)
    {
        $this->autorizarAdmin();

        $tecnico = Tecnico::create($request->validated());

        return redirect()->route('tecnicos.show', $tecnico)
            ->with('success', 'Técnico registrado correctamente.');
    }

    public function show(Tecnico $tecnico)
    {
        $this->autorizarAdmin();

        $ordenesPendientes = $tecnico->ordenesServicio()
            ->with('cliente')
            ->whereIn('estado', ['pendiente', 'en_diagnostico', 'en_reparacion'])
            ->latest()
            ->take(10)
            ->get();

        return view('tecnicos.show', [
            'tecnico'           => $tecnico->load('user'),
            'ordenesPendientes' => $ordenesPendientes,
        ]);
    }

    public function edit(Tecnico $tecnico)
    {
        $this->autorizarAdmin();

        return view('tecnicos.edit', [
            'tecnico' => $tecnico,
            'cuentas' => $this->cuentasDisponibles($tecnico),
        ]);
    }

    public function update(UpdateTecnicoRequest $request, Tecnico $tecnico)
    {
        $this->autorizarAdmin();

        $tecnico->update($request->validated());

        return redirect()->route('tecnicos.show', $tecnico)
            ->with('success', 'Datos del técnico actualizados.');
    }

    public function cambiarEstado(Tecnico $tecnico)
    {
        $this->autorizarAdmin();

        $tecnico->update(['activo' => ! $tecnico->activo]);

        if ($tecnico->activo) {
            return back()->with('success', 'Técnico activado correctamente.');
        }

        $pendientes = $tecnico->ordenesServicio()
            ->whereIn('estado', ['pendiente', 'en_diagnostico', 'en_reparacion'])
            ->count();

        $aviso = 'Técnico desactivado: ya no recibirá nuevas órdenes de servicio (RN04).';

        if ($pendientes > 0) {
            $aviso .= " Tiene {$pendientes} órdenes en curso por reasignar.";
        }

        return back()->with('success', $aviso);
    }

    private function cuentasDisponibles(?Tecnico $tecnico = null)
    {
        return User::where('rol', 'tecnico')
            ->where(function ($q) use ($tecnico) {
                $q->whereDoesntHave('tecnico');
                if ($tecnico?->user_id) {
                    $q->orWhere('id', $tecnico->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}