<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstadoCirugia;
use App\Models\Cirugia;
use App\Models\Paciente;
use App\Models\Quirofano;
use App\Models\Convenio;
use App\Models\Profesional;
use App\Models\TipoCirugia;
use App\Models\Practica;
use App\Models\ProfesionalAfin;
use App\Models\Medicamento;
use App\Models\Insumo;
use Carbon\Carbon;
use Faker\Extension\BloodExtension;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use JeroenNoten\LaravelAdminLte\View\Components\Widget\Card;
use PDF;

class CirugiaController extends Controller
{
    public function index(Request $request)
    {
         //$this->migrarDatos();
        $cirugias = Cirugia::search($request)->get(); 
        
        $fecha_desde = null;

        if (isset($request->fec_desde)) {
            $fecha_desde = $request->fec_desde;
        }
        $fecha_hasta = null;

        if (isset($request->fec_hasta)) {
            $fecha_hasta = $request->fec_hasta;
        }

        $estado_cirugias = EstadoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $estado_cirugias = array('' => trans('message.select')) + $estado_cirugias;

        if (isset($request->id_estado_cirugias)) {
            $id_estado_cirugias = $request->id_estado_cirugias;
        } else {
            $id_estado_cirugias = null;
        }

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $tipos_cirugia = array('' => trans('message.select')) + $tipos_cirugia;

        if (isset($request->id_tipos_cirugia)) {
            $id_tipos_cirugia = $request->id_tipos_cirugia;
        } else {
            $id_tipos_cirugia = null;
        }


        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;

        if (isset($request->id_profesional)) {
            $id_profesional = $request->id_profesional;
        } else {
            $id_profesional = null;
        }


        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        if (isset($request->id_quirofano)) {
            $id_quirofano = $request->id_quirofano;
        } else {
            $id_quirofano = null;
        }

        return view('admin.cirugias.index', compact(
            'cirugias',
            'fecha_desde',
            'fecha_hasta',
            'estado_cirugias',
            'id_estado_cirugias',
            'tipos_cirugia',
            'id_tipos_cirugia',
            'profesionales',
            'id_profesional',
            'quirofanos',
            'id_quirofano'
        ));
    }

    public function uploadProtocol(Request $request, $id, $type)
    {
        $request->validate([
            'archivo' => ['required', 'file', 'max:81920'],
        ]);

        $cirugia = Cirugia::findOrFail($id);
        [, $oldPath] = $this->replaceProtocolFile($cirugia, $type, $request->file('archivo'));

        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->back()->with('success', 'Protocolo cargado correctamente.');
    }

    public function downloadProtocol($id, $type)
    {
        $cirugia = Cirugia::findOrFail($id);
        $fields = $this->protocolFields($type);
        $path = $cirugia->{$fields['path']};

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Archivo no encontrado.');
        }

        return Storage::disk('local')->download(
            $path,
            $cirugia->{$fields['name']} ?: basename($path)
        );
    }

    private function protocolFields($type)
    {
        $fields = [
            'quirurgico' => [
                'path' => 'protocolo_quirurgico_path',
                'name' => 'protocolo_quirurgico_nombre',
            ],
            'anestesico' => [
                'path' => 'protocolo_anestesico_path',
                'name' => 'protocolo_anestesico_nombre',
            ],
        ];

        if (!isset($fields[$type])) {
            abort(404);
        }

        return $fields[$type];
    }

    private function replaceProtocolFile(Cirugia $cirugia, $type, UploadedFile $file)
    {
        $fields = $this->protocolFields($type);
        $oldPath = $cirugia->{$fields['path']};
        $newPath = $file->store('cirugias/' . $cirugia->id, 'local');

        if (!$newPath) {
            throw new \RuntimeException('No se pudo guardar el archivo del protocolo.');
        }

        try {
            $cirugia->{$fields['path']} = $newPath;
            $cirugia->{$fields['name']} = $file->getClientOriginalName();
            $cirugia->save();
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newPath);
            throw $exception;
        }

        return [$newPath, $oldPath];
    }

    private function persistProtocolUploads(Cirugia $cirugia, Request $request)
    {
        $newPaths = [];
        $oldPaths = [];

        try {
            foreach ([
                'protocolo_quirurgico' => 'quirurgico',
                'protocolo_anestesico' => 'anestesico',
            ] as $input => $type) {
                if (!$request->hasFile($input)) {
                    continue;
                }

                [$newPath, $oldPath] = $this->replaceProtocolFile(
                    $cirugia,
                    $type,
                    $request->file($input)
                );
                $newPaths[] = $newPath;

                if ($oldPath) {
                    $oldPaths[] = $oldPath;
                }
            }
        } catch (\Throwable $exception) {
            $this->deleteProtocolFiles($newPaths);
            throw $exception;
        }

        return [$newPaths, $oldPaths];
    }

    private function deleteProtocolFiles(array $paths)
    {
        if ($paths) {
            Storage::disk('local')->delete($paths);
        }
    }

    public function export_pdf($id)
    {
        $cirugia = Cirugia::with([
            'Paciente',
            'Profesional',
            'ProfesionalAfin',
            'Quirofano',
            'EstadoCirugia',
            'TipoCirugia',
            'Practica',
            'Convenio',
            'Medicamentos',
            'Insumos',
        ])->findOrFail($id);

        return PDF::loadView('pdf.cirugias.cirugia', compact('cirugia'))
            ->download('cirugia_' . $cirugia->id . '.pdf');
    }

    public function create_fecha($hora, $minuto, $fecha)
    {

        if (isset(Auth::user()->Profesional)) {
            $minutos_profe = Auth::user()->Profesional->minutos_hab;
            $hora_inicio_profe = Auth::user()->Profesional->hora_inicio;
            $hora_fin_profe = Auth::user()->Profesional->hora_fin;
        } else {
            $minutos_profe =  env('MINUTOS');
            $hora_inicio_profe =  env('HORA_INICIO');
            $hora_fin_profe =   intval(env('HORA_FIN'));
        }
        $intervalo = '00';
        while ($intervalo < 60) {
            $minutos[$intervalo] = $intervalo;
            $intervalo += $minutos_profe;
        }

        $horas = [];
        $hora_inico = intval($hora_inicio_profe);
        while ($hora_inico  <= $hora_fin_profe) {
            if ($hora_inico < 10) {
                $hora_inico = '0' . $hora_inico;
            }
            $horas[$hora_inico] = $hora_inico;
            $hora_inico++;
        }

        $pacientes = Paciente::orderBy('nombre')->pluck('nombre', 'id')->all();
        $pacientes = array('' => trans('message.select')) + $pacientes;

        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;


        $profesionales_afines = ProfesionalAfin::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales_afines = array('' => trans('message.select')) + $profesionales_afines;

        $convenios = Convenio::orderBy('denominacion_amigable')->pluck('denominacion_amigable', 'id')->all();
        $convenios = array('' => trans('message.select')) + $convenios; 

        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $tipos_cirugia = array('' => trans('message.select')) + $tipos_cirugia;

        $practicas = Practica::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $practicas = array('' => trans('message.select')) + $practicas;
        $medicamentos_disponibles = Medicamento::orderBy('denominacion')->get();
        $insumos_disponibles = Insumo::orderBy('denominacion')->get();
        $hora_hasta = $hora + 1;

        $hora_hasta = str_pad($hora_hasta, 2, '0', STR_PAD_LEFT);
        $hora = str_pad($hora, 2, '0', STR_PAD_LEFT);

        return view('admin.cirugias.edit', compact(
            'pacientes','convenios','medicamentos_disponibles','insumos_disponibles',
            'profesionales',
            'profesionales_afines',
            'quirofanos',
            'tipos_cirugia',
            'practicas',
            'horas',
            'minutos',
            'hora',
            'minuto',
            'hora_hasta',
            'fecha'
        ));
    }

    public function create()
    {

        if (isset(Auth::user()->Profesional)) {
            $minutos_profe = Auth::user()->Profesional->minutos_hab;
            $hora_inicio_profe = Auth::user()->Profesional->hora_inicio;
            $hora_fin_profe = Auth::user()->Profesional->hora_fin;
        } else {
            $minutos_profe =  env('MINUTOS');
            $hora_inicio_profe =  env('HORA_INICIO');
            $hora_fin_profe =   intval(env('HORA_FIN'));
        }
        $intervalo = '00';
        while ($intervalo < 60) {
            $minutos[$intervalo] = $intervalo;
            $intervalo += $minutos_profe;
        }

        $horas = [];
        $hora_inico = intval($hora_inicio_profe);
        while ($hora_inico  <= $hora_fin_profe) {
            if ($hora_inico < 10) {
                $hora_inico = '0' . $hora_inico;
            }
            $horas[$hora_inico] = $hora_inico;
            $hora_inico++;
        }

        $pacientes = Paciente::orderBy('nombre')->pluck('nombre', 'id')->all();
        $pacientes = array('' => trans('message.select')) + $pacientes;

        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;

        $profesionales_afines = ProfesionalAfin::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales_afines = array('' => trans('message.select')) + $profesionales_afines;

        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $tipos_cirugia = array('' => trans('message.select')) + $tipos_cirugia;

        $convenios = Convenio::orderBy('denominacion_amigable')->pluck('denominacion_amigable', 'id')->all();
        $convenios = array('' => trans('message.select')) + $convenios; 


        $practicas = Practica::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $practicas = array('' => trans('message.select')) + $practicas;
        $medicamentos_disponibles = Medicamento::orderBy('denominacion')->get();
        $insumos_disponibles = Insumo::orderBy('denominacion')->get();
        $hora_hasta = intval($hora_inicio_profe);
        $hora_hasta++;
        $hora_hasta = str_pad($hora_hasta, 2, '0', STR_PAD_LEFT);

        return view('admin.cirugias.edit', compact(
            'pacientes','convenios','medicamentos_disponibles','insumos_disponibles',
            'profesionales',
            'profesionales_afines',
            'quirofanos',
            'tipos_cirugia',
            'practicas',
            'horas',
            'minutos',
            'hora_hasta'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'protocolo_quirurgico' => ['nullable', 'file', 'max:81920'],
            'protocolo_anestesico' => ['nullable', 'file', 'max:81920'],
            'medicamentos' => ['sometimes', 'array'],
            'medicamentos.*.id_medicamento' => [
                'required',
                'distinct',
                Rule::exists('medicamentos', 'id')->whereNull('deleted_at'),
            ],
            'medicamentos.*.cantidad' => ['required', 'integer', 'min:1'],
            'medicamentos.*.notas' => ['nullable', 'string'],
            'insumos' => ['sometimes', 'array'],
            'insumos.*.id_insumo' => [
                'required',
                'distinct',
                Rule::exists('insumos', 'id')->whereNull('deleted_at'),
            ],
            'insumos.*.cantidad' => ['required', 'integer', 'min:1'],
            'insumos.*.notas' => ['nullable', 'string'],
        ]);
        $url = $request->url;
        $newProtocolPaths = [];
        $oldProtocolPaths = [];
        $transactionCommitted = false;
        try {
            DB::beginTransaction();
            $cirugia = new cirugia($request->all());
              $cirugia->autorizacion = $request->input('autorizacion', 'No');
            if (isset(Auth::user()->Profesional)) {
                $cirugia->id_profesional = Auth::user()->id_profesional;
            }
            if ($request->nombre_paciente !== '' && $request->nombre_paciente !== null) {
                $paciente = new Paciente();
                $paciente->nombre = $request->nombre_paciente;
                $paciente->telefono = $request->telefono_paciente;
                $paciente->dni = $request->dni_paciente;
                $paciente->numero_afiliado = $request->numero_afiliado;

                $paciente->save();

                $cirugia->id_paciente = $paciente->id;
            }
            if ($request->nombre_profesional !== '' && $request->nombre_profesional !== null) {
                $profesional = new ProfesionalAfin();
                $profesional->nombre = $request->nombre_profesional;
                $profesional->matricula = $request->matricula_profesional;

                $profesional->save();

                $cirugia->id_profesional_afin = $profesional->id;
            }

            $cirugia->id_estado_cirugias = 1;

            //variables calendar
            $fecha= new Carbon($cirugia->fecha);
            $cirugia->start = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_inicio . ':'.$cirugia->minuto_inicio . ':00';
            $cirugia->end = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_fin . ':'.$cirugia->minuto_fin . ':00';
             
             
           
            // $cirugia->title = isset($cirugia->Paciente) ? $cirugia->Paciente->nombre : 'Cirugía ' . $cirugia->id;
           
            $cirugia->title =   (isset($cirugia->Profesional) ? 'Dr. ' .$cirugia->Profesional->nombre : 'Dr./Dra.' );
      
           $practica = Practica::find($cirugia->id_practica); 
            if ( $practica) {
                $cirugia->title .= ' - ' . $practica->denominacion;
            }   $duracion = $this->duracionCirugia($cirugia);
            if ($duracion !== null) {
                $cirugia->title .= ' - ' . $duracion;
            }
            if ($cirugia->EstadoCirugia) {
                $cirugia->title .= ' - ' . $cirugia->EstadoCirugia->denominacion;
            }
            if ($cirugia->Convenio && $cirugia->Convenio->TipoConvenio) {
                $cirugia->title .= ' - ' . $cirugia->Convenio->TipoConvenio->denominacion;
            }
            $cirugia->title .= ' - Autorizado: ' . $cirugia->autorizacion;
            $cirugia->backgroundColor = '#ffffff';
            $cirugia->borderColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
            $cirugia->textColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
      

            $cirugia->save();
            $this->syncInventario(
                $cirugia,
                $validated['medicamentos'] ?? [],
                'cirugia_medicamentos',
                'id_medicamento',
                'Medicamentos',
                Medicamento::class
            );
            $this->syncInventario(
                $cirugia,
                $validated['insumos'] ?? [],
                'cirugia_insumos',
                'id_insumo',
                'Insumos',
                Insumo::class
            );
            [$newProtocolPaths, $oldProtocolPaths] = $this->persistProtocolUploads($cirugia, $request);
            DB::commit();
            $transactionCommitted = true;
            $this->deleteProtocolFiles($oldProtocolPaths);

           
       session()->flash('alert-success', trans('message.successaction'));
            return redirect($url)->with('success', 'Data saved successfully!');
        } catch (QueryException  $ex) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            if (!$transactionCommitted) {
                $this->deleteProtocolFiles($newProtocolPaths);
            }
            session()->flash('alert-danger', $ex->getMessage());
            return redirect($url) ->with('error', 'Some problem occurred, please try again!');
        } catch (\Throwable $ex) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            if (!$transactionCommitted) {
                $this->deleteProtocolFiles($newProtocolPaths);
            }
            throw $ex;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (isset(Auth::user()->Profesional)) {
            $minutos_profe = Auth::user()->Profesional->minutos_hab;
            $hora_inicio_profe = Auth::user()->Profesional->hora_inicio;
            $hora_fin_profe = Auth::user()->Profesional->hora_fin;
        } else {
            $minutos_profe =  env('MINUTOS');
            $hora_inicio_profe =  env('HORA_INICIO');
            $hora_fin_profe =   intval(env('HORA_FIN'));
        }
        $intervalo = '00';
        while ($intervalo < 60) {
            $minutos[$intervalo] = $intervalo;
            $intervalo += $minutos_profe;
        }

        $horas = [];
        $hora_inico = intval($hora_inicio_profe);
        while ($hora_inico  <= $hora_fin_profe) {
            if ($hora_inico < 10) {
                $hora_inico = '0' . $hora_inico;
            }
            $horas[$hora_inico] = $hora_inico;
            $hora_inico++;
        }

        $cirugia = cirugia::findOrFail($id);

        $pacientes = Paciente::orderBy('nombre')->pluck('nombre', 'id')->all();
        $pacientes = array('' => trans('message.select')) + $pacientes;

        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;


        $profesionales_afines = ProfesionalAfin::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales_afines = array('' => trans('message.select')) + $profesionales_afines;


        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        $estado_cirugias = EstadoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $estado_cirugias = array('' => trans('message.select')) + $estado_cirugias;

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $tipos_cirugia = array('' => trans('message.select')) + $tipos_cirugia;

        $practicas = Practica::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $practicas = array('' => trans('message.select')) + $practicas;

          $convenios = Convenio::orderBy('denominacion_amigable')->pluck('denominacion_amigable', 'id')->all();
        $convenios = array('' => trans('message.select')) + $convenios; 
          $medicamentos_disponibles = Medicamento::orderBy('denominacion')->get();
          $insumos_disponibles = Insumo::orderBy('denominacion')->get();

        return view('admin.cirugias.edit', compact(
              'cirugia','convenios','medicamentos_disponibles','insumos_disponibles',
            'pacientes',
            'profesionales',
            'profesionales_afines',
            'quirofanos',
            'estado_cirugias',
            'tipos_cirugia',
            'practicas',
            'horas',
            'minutos'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'protocolo_quirurgico' => ['nullable', 'file', 'max:81920'],
            'protocolo_anestesico' => ['nullable', 'file', 'max:81920'],
            'medicamentos' => ['sometimes', 'array'],
            'medicamentos.*.id_medicamento' => [
                'required',
                'distinct',
                Rule::exists('medicamentos', 'id')->whereNull('deleted_at'),
            ],
            'medicamentos.*.cantidad' => ['required', 'integer', 'min:1'],
            'medicamentos.*.notas' => ['nullable', 'string'],
            'insumos' => ['sometimes', 'array'],
            'insumos.*.id_insumo' => [
                'required',
                'distinct',
                Rule::exists('insumos', 'id')->whereNull('deleted_at'),
            ],
            'insumos.*.cantidad' => ['required', 'integer', 'min:1'],
            'insumos.*.notas' => ['nullable', 'string'],
        ]);
        $url = $request->url;
        $newProtocolPaths = [];
        $oldProtocolPaths = [];
        $transactionCommitted = false;
        try {
            DB::beginTransaction();
            $cirugia = Cirugia::findOrFail($id);
            if ($request->nombre_paciente !== '' && $request->nombre_paciente !== null) {
                $paciente = new Paciente();
                $paciente->nombre = $request->nombre_paciente;
                $paciente->telefono = $request->telefono_paciente;
                $paciente->dni = $request->dni_paciente;
                $paciente->numero_afiliado = $request->numero_afiliado;
                $paciente->save();

                $cirugia->id_paciente = $paciente->id;
            } else {
                $cirugia->id_paciente = $request->id_paciente;
            }
            if ($request->nombre_profesional !== '' && $request->nombre_profesional !== null) {
                $profesional = new ProfesionalAfin();
                $profesional->nombre = $request->nombre_profesional;
                $profesional->matricula = $request->matricula_profesional;

                $profesional->save();

                $cirugia->id_profesional_afin = $profesional->id;
            } else {
                $cirugia->id_profesional_afin = $request->id_profesional_afin;
            }
            if (isset(Auth::user()->Profesional)) {
                $cirugia->id_profesional = Auth::user()->id_profesional;
            } else {
                $cirugia->id_profesional = $request->id_profesional;
            }
            $cirugia->id_profesional_afin = $request->id_profesional_afin;
            $cirugia->fecha = $request->fecha;

            $cirugia->hora_inicio = $request->hora_inicio;
            $cirugia->hora_fin = $request->hora_fin;
            $cirugia->minuto_inicio = $request->minuto_inicio;
            $cirugia->minuto_fin = $request->minuto_fin;

            $cirugia->id_quirofano = $request->id_quirofano;
            $cirugia->id_convenio = $request->id_convenio;
            $cirugia->id_tipos_cirugia = $request->id_tipos_cirugia;
            $cirugia->preanestesico = $request->preanestesico;
            $cirugia->autorizacion = $request->input('autorizacion', 'No');
            $cirugia->id_estado_cirugias = $request->id_estado_cirugias;
            $cirugia->id_practica = $request->id_practica;
            $cadenas =  explode(". ", $request->observacion);
            $cirugia->observacion = null; //pongo la observacion en null para evitar repeticiones
            foreach ($cadenas as $cadena) {
                if ($cirugia->observacion != null) //si ya tiene algun valor agrrego . espacio nueva oracion
                {
                    $cirugia->observacion = $cirugia->observacion . '. ' . ucfirst($cadena);
                } else { //si no tiene ningun valor solo nueva oracion (es la primer oracion)
                    $cirugia->observacion = ucfirst($cadena);
                }
            }

             $fecha= new Carbon($cirugia->fecha);
            $cirugia->start = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_inicio . ':'.$cirugia->minuto_inicio . ':00';
            $cirugia->end = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_fin . ':'.$cirugia->minuto_fin . ':00';
              
          //  $cirugia->title = isset($cirugia->Paciente) ? $cirugia->Paciente->nombre : 'Cirugía ' . $cirugia->id;
           // $cirugia->title = $cirugia->title .  (isset($cirugia->Profesional) ? ' - ' .$cirugia->Profesional->nombre : '' );
            $cirugia->title =   (isset($cirugia->Profesional) ? 'Dr. ' .$cirugia->Profesional->nombre : 'Dr./Dra.' );
      
           $practica = Practica::find($cirugia->id_practica); 
            if ( $practica) {
                $cirugia->title .= ' - ' . $practica->denominacion;
            }
            $duracion = $this->duracionCirugia($cirugia);
            if ($duracion !== null) {
                $cirugia->title .= ' - ' . $duracion;
            }
            if ($cirugia->EstadoCirugia) {
                $cirugia->title .= ' - ' . $cirugia->EstadoCirugia->denominacion;
            }
            if ($cirugia->Convenio && $cirugia->Convenio->TipoConvenio) {
                $cirugia->title .= ' - ' . $cirugia->Convenio->TipoConvenio->denominacion;
            }
            $cirugia->title .= ' - Autorizado: ' . $cirugia->autorizacion;
            
            $cirugia->backgroundColor = '#ffffff';
            $cirugia->borderColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
            $cirugia->textColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
      
            $cirugia->save();
            $this->syncInventario(
                $cirugia,
                $validated['medicamentos'] ?? [],
                'cirugia_medicamentos',
                'id_medicamento',
                'Medicamentos',
                Medicamento::class
            );
            $this->syncInventario(
                $cirugia,
                $validated['insumos'] ?? [],
                'cirugia_insumos',
                'id_insumo',
                'Insumos',
                Insumo::class
            );
            [$newProtocolPaths, $oldProtocolPaths] = $this->persistProtocolUploads($cirugia, $request);
            DB::commit();
            $transactionCommitted = true;
            $this->deleteProtocolFiles($oldProtocolPaths);
          
            session()->flash('alert-success', trans('message.successaction'));
            return redirect($url)->with('success', 'Data saved successfully!');
        } catch (QueryException  $ex) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            if (!$transactionCommitted) {
                $this->deleteProtocolFiles($newProtocolPaths);
            }
            session()->flash('alert-danger', $ex->getMessage());
            return redirect($url) ->with('error', 'Some problem occurred, please try again!');
        } catch (\Throwable $ex) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            if (!$transactionCommitted) {
                $this->deleteProtocolFiles($newProtocolPaths);
            }
            throw $ex;
        }
    }

    private function syncInventario(
        Cirugia $cirugia,
        array $selecciones,
        string $tablaPivot,
        string $foreignKey,
        string $relacion,
        string $modelo
    ): void
    {
        $existing = DB::table($tablaPivot)
            ->where('id_cirugia', $cirugia->id)
            ->lockForUpdate()
            ->get()
            ->keyBy($foreignKey);

        $requested = collect($selecciones)->keyBy($foreignKey);
        $itemIds = $existing->keys()
            ->merge($requested->keys())
            ->unique()
            ->sort()
            ->values();

        $itemsPorId = $modelo::withTrashed()
            ->whereIn('id', $itemIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $syncData = [];
        foreach ($requested as $id => $seleccion) {
            $item = $itemsPorId->get($id);
            if (!$item) {
                throw ValidationException::withMessages([
                    $relacion === 'Medicamentos' ? 'medicamentos' : 'insumos' =>
                        "Uno de los elementos seleccionados para {$relacion} ya no está disponible.",
                ]);
            }

            $cantidadAnterior = (int) optional($existing->get($id))->cantidad;
            $cantidadNueva = (int) $seleccion['cantidad'];
            $diferencia = $cantidadNueva - $cantidadAnterior;

            if ($diferencia > $item->stock) {
                throw ValidationException::withMessages([
                    $relacion === 'Medicamentos' ? 'medicamentos' : 'insumos' =>
                        "Stock insuficiente para {$item->denominacion}. Disponible: {$item->stock}.",
                ]);
            }

            if ($diferencia !== 0) {
                $item->stock -= $diferencia;
                $item->save();
            }

            $syncData[$item->id] = [
                'id_paciente' => $cirugia->id_paciente,
                'cantidad' => $cantidadNueva,
                'notas' => $seleccion['notas'] ?? null,
            ];
        }

        foreach ($existing as $id => $asignacion) {
            if ($requested->has($id)) {
                continue;
            }

            $item = $itemsPorId->get($id);
            if ($item) {
                $item->stock += (int) $asignacion->cantidad;
                $item->save();
            }
        }

        $cirugia->{$relacion}()->sync($syncData);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        try {

            Cirugia::destroy($id);

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.cirugias.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.cirugias.index');
        }
    }


    public function cambiar_estado($id, $id_estado)

    {

        try {

            $cirugia = Cirugia::findOrFail($id);
            $cirugia->id_estado_cirugias = $id_estado;

            $cirugia->save();

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->back();
        } catch (QueryException  $ex) {

            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->back();
        }
    }

    public function createCirugiaPaciente($id_paciente)
    {
        if (isset(Auth::user()->Profesional)) {
            $minutos_profe = Auth::user()->Profesional->minutos_hab;
            $hora_inicio_profe = Auth::user()->Profesional->hora_inicio;
            $hora_fin_profe = Auth::user()->Profesional->hora_fin;
        } else {
            $minutos_profe =  env('MINUTOS');
            $hora_inicio_profe =  env('HORA_INICIO');
            $hora_fin_profe =   intval(env('HORA_FIN'));
        }
        $intervalo = '00';
        while ($intervalo < 60) {
            $minutos[$intervalo] = $intervalo;
            $intervalo += $minutos_profe;
        }

        $horas = [];
        $hora_inico = intval($hora_inicio_profe);
        while ($hora_inico  <= $hora_fin_profe) {
            if ($hora_inico < 10) {
                $hora_inico = '0' . $hora_inico;
            }
            $horas[$hora_inico] = $hora_inico;
            $hora_inico++;
        }
        $cirugia = new cirugia();

        $cirugia->id_paciente = $id_paciente;

        $pacientes = Paciente::orderBy('nombre')->pluck('nombre', 'id')->all();
        $pacientes = array('' => trans('message.select')) + $pacientes;

        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;

        $profesionales_afines = ProfesionalAfin::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales_afines = array('' => trans('message.select')) + $profesionales_afines;


        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        $estado_cirugias = EstadoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $estado_cirugias = array('' => trans('message.select')) + $estado_cirugias;

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $tipos_cirugia = array('' => trans('message.select')) + $tipos_cirugia;

        $practicas = Practica::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $practicas = array('' => trans('message.select')) + $practicas;

        $convenios = Convenio::orderBy('denominacion_amigable')->pluck('denominacion_amigable', 'id')->all();
        $convenios = array('' => trans('message.select')) + $convenios;
        $medicamentos_disponibles = Medicamento::orderBy('denominacion')->get();
        $insumos_disponibles = Insumo::orderBy('denominacion')->get();

        return view('admin.cirugias.edit', compact(
            'cirugia','convenios','medicamentos_disponibles','insumos_disponibles',
            'pacientes',
            'practicas',
            'profesionales',
            'profesionales_afines',
            'quirofanos',
            'horas',
            'minutos',
            'estado_cirugias',
            'tipos_cirugia'
        ));
    }


    public function cronograma(Request $request)
    {
        if ($request->duracion_completa == 'Si') {
            return $this->cronograma_entero($request);
        } else {
            return  $this->cronograma_inicio($request);
        }
    }

    public function cronograma_inicio(Request $request)
    {
        if (isset(Auth::user()->Profesional)) {
            $minutos_profe = Auth::user()->Profesional->minutos_hab;
            $hora_inicio_profe = Auth::user()->Profesional->hora_inicio;
            $hora_fin_profe = Auth::user()->Profesional->hora_fin;
        } else {
            $minutos_profe =  env('MINUTOS');
            $hora_inicio_profe =  env('HORA_INICIO');
            $hora_fin_profe =   intval(env('HORA_FIN'));
        }
        $intervalo = '00';
        while ($intervalo < 60) {
            $minutos[$intervalo] = $intervalo;
            $intervalo += $minutos_profe;
        }

        $horas = [];
        $hora_inico = intval($hora_inicio_profe);
        while ($hora_inico  <= $hora_fin_profe) {
            if ($hora_inico < 10) {
                $hora_inico = '0' . $hora_inico;
            }
            $horas[$hora_inico] = $hora_inico;
            $hora_inico++;
        }
        //definir horas laborales para poner el en cronograma       

        if (isset($request->fec_desde)) {
            $fecha_desde = new Carbon($request->fec_desde);
        } else {
            $fecha_desde = Carbon::today();
        }

        $fecha = new Carbon($fecha_desde);
        if (isset($request->fec_hasta)) {
            $fecha_hasta = new Carbon($request->fec_hasta);
            // $fecha_hasta->addDays(1);
        } else {
            $fecha_hasta = new Carbon($fecha_desde);
            $fecha_hasta->addDays(7);
        }

        $dias = [];

        while ($fecha <= $fecha_hasta) {
            $dias[] = new Carbon($fecha);
            $fecha->addDays(1);
        }

        $cirugias =  [];

        foreach ($dias as $dia) {
            $bandera = new Carbon($dia);
            $bandera->addDays(1);

            $time_desde = new Carbon($dia);
            $time_hasta = new Carbon($dia);

            foreach ($horas as $hora) {
                $time_desde->hour($hora);
                $time_hasta->hour($hora);
                foreach ($minutos as $minuto) {
                    $time_desde->minute($minuto);
                    if ($minuto == 45) {
                        $time_hasta->hour($hora + 1);
                        $time_hasta->minute(0);
                    } else {
                        $time_hasta->minute($minuto + $minutos_profe);
                    }

                    $query = Cirugia::search_dia($request)
                        ->where('fecha', '>=', $dia->format('Y-m-d'))
                        ->where('fecha', '<', $bandera->format('Y-m-d'))
                        ->where('hora_inicio', '=',  intval($time_desde->format('H')))
                        ->where('minuto_inicio', '=', intval($time_desde->format('i')));

                    $cirugias[$dia->format('d')][$hora][$minuto] =  $query->get();
                }
            }
        }

        $estado_cirugias = EstadoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $estado_cirugias = array('' => trans('message.select')) + $estado_cirugias;

        if (isset($request->id_estado_cirugias)) {
            $id_estado_cirugias = $request->id_estado_cirugias;
        } else {
            $id_estado_cirugias = null;
        }


        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;

        if (isset($request->id_profesional)) {
            $id_profesional = $request->id_profesional;
        } else {
            $id_profesional = null;
        }


        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        if (isset($request->id_quirofano)) {
            $id_quirofano = $request->id_quirofano;
        } else {
            $id_quirofano = null;
        }

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->get();
        if (isset($request->duracion_completa)) {
            $duracion_completa = $request->duracion_completa;
        } else {
            $duracion_completa = null;
        }
        return view('admin.cirugias.cronograma', compact(
            'cirugias',
            'duracion_completa',
            'dias',
            'fecha_hasta',
            'fecha_desde',
            'estado_cirugias',
            'id_estado_cirugias',
            'profesionales',
            'id_profesional',
            'quirofanos',
            'id_quirofano',
            'tipos_cirugia',
            'horas',
            'minutos'
        ));
    }

    public function cronograma_entero(Request $request)
    {
        //
        if (isset(Auth::user()->Profesional)) {
            $minutos_profe = Auth::user()->Profesional->minutos_hab;
            $hora_inicio_profe = Auth::user()->Profesional->hora_inicio;
            $hora_fin_profe = Auth::user()->Profesional->hora_fin;
        } else {
            $minutos_profe =  env('MINUTOS');
            $hora_inicio_profe =  env('HORA_INICIO');
            $hora_fin_profe =   intval(env('HORA_FIN'));
        }
        $intervalo = '00';
        while ($intervalo < 60) {
            $minutos[$intervalo] = $intervalo;
            $intervalo += $minutos_profe;
        }

        $horas = [];
        $hora_inico = intval($hora_inicio_profe);
        while ($hora_inico  <= $hora_fin_profe) {
            if ($hora_inico < 10) {
                $hora_inico = '0' . $hora_inico;
            }
            $horas[$hora_inico] = $hora_inico;
            $hora_inico++;
        }
        //definir horas laborales para poner el en cronograma       

        if (isset($request->fec_desde)) {
            $fecha_desde = new Carbon($request->fec_desde);
        } else {
            $fecha_desde = Carbon::today();
        }

        $fecha = new Carbon($fecha_desde);
        if (isset($request->fec_hasta)) {
            $fecha_hasta = new Carbon($request->fec_hasta);
            // $fecha_hasta->addDays(1);
        } else {
            $fecha_hasta = new Carbon($fecha_desde);
            $fecha_hasta->addDays(7);
        }

        $dias = [];

        while ($fecha <= $fecha_hasta) {
            $dias[] = new Carbon($fecha);
            $fecha->addDays(1);
        }

        $cirugias =  [];

        foreach ($dias as $dia) {
            $bandera = new Carbon($dia);
            $bandera->addDays(1);

            $time_desde = new Carbon($dia);
            $time_hasta = new Carbon($dia);
            foreach ($horas as $hora) {
                $time_desde->hour($hora);
                $time_hasta->hour($hora);
                foreach ($minutos as $minuto) {
                    $time_desde->minute($minuto);
                    if ($minuto == 45) {
                        $time_hasta->hour($hora + 1);
                        $time_hasta->minute(0);
                    } else {
                        $time_hasta->minute($minuto + $minutos_profe);
                    }


                    $query = Cirugia::search_dia($request)
                        ->where('fecha', '>=', $dia->format('Y-m-d'))
                        ->where('fecha', '<', $bandera->format('Y-m-d'));

                    switch ($minuto) {
                        case 00:

                            $query = $query->where(function ($query) use ($time_desde, $time_hasta) {
                                $query
                                    ->where('hora_inicio', '>=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '>=', intval($time_desde->format('i')))

                                    ->where('hora_inicio', '<=',  intval($time_hasta->format('H')))
                                    ->where('minuto_inicio', '<',  intval($time_hasta->format('i'))) //15

                                    ->orWhere('hora_fin', '>=',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>=',  intval($time_desde->format('i'))) //00
                                ;
                            });

                        default:
                            $query = $query->where(function ($query) use ($time_desde, $time_hasta) {
                                $query
                                    ->where('hora_inicio', '>=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '>=', intval($time_desde->format('i')))
                                    ->where('hora_inicio', '<=',  intval($time_hasta->format('H')))
                                    ->where('minuto_inicio', '<',  intval($time_hasta->format('i'))) //15

                                    ->orWhere('hora_fin', '>=',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '<=',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))


                                    ->orWhere('hora_fin',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i')))
                                ;
                            });
                            $cirugias[$dia->format('d')][$hora][$minuto] =  $query->get();

                            //24-09-24 quedo andando bien las 00 con un tercer or
                            /*     break;
                        case 15:
                            $query = $query->where(function ($query) use ($time_desde, $time_hasta) {
                                $query
                                    ->where('hora_inicio', '>=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '>=', intval( $time_desde->format('i')))        
                                    ->where('hora_inicio', '<=',  intval($time_hasta->format('H')))
                                    ->where('minuto_inicio', '<',  intval($time_hasta->format('i'))) //15
                                  
                                   ->orWhere('hora_fin', '>=',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '<=',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>=',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '<',  intval($time_hasta->format('i')))
                                    ->where('minuto_fin', '>=',  intval($time_desde->format('i'))) //00
                                 //
                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                   ;
                            }); 
                            break;
                        case 30:
                            $query = $query->where(function ($query) use ($time_desde, $time_hasta) {
                                $query
                                    ->where('hora_inicio', '>=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '>=', intval( $time_desde->format('i')))        
                                    ->where('hora_inicio', '<=',  intval($time_hasta->format('H')))
                                    ->where('minuto_inicio', '<',  intval($time_hasta->format('i'))) //15
                                  
                                   ->orWhere('hora_fin', '>=',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '<=',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))


                                    ->orWhere('hora_fin',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i')))
                                    ;
                            }); 
                              break;
                        case 45:
                            $query = $query->where(function ($query) use ($time_desde, $time_hasta) {
                                $query
                                    ->where('hora_inicio', '>=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '>=', intval( $time_desde->format('i')))        
                                    ->where('hora_inicio', '<=',  intval($time_hasta->format('H')))
                                    ->where('minuto_inicio', '<',  intval($time_hasta->format('i'))) //15
                                  
                                   ->orWhere('hora_fin', '>=',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                    ->where('minuto_fin', '>',  intval($time_desde->format('i'))) //00

                                    ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<=',  intval($time_desde->format('H')))
                                    ->where('minuto_inicio', '<=',  intval($time_desde->format('i'))) //00

                               
                                   ->orWhere('hora_fin', '>',  intval($time_desde->format('H')))
                                    ->where('hora_inicio', '<',  intval($time_desde->format('H')))
                                   ;
                            });//12 30  14 00           14 30
                            
                            
                            $cirugias[$dia->format('d')][$hora][$minuto] =  $query->get();

                         /*   if($dia->format('d') == 27 && $hora == 15 && $minuto = '15' )
                            {
                           //     dd($time_desde->format('H'), $time_desde->format('i'), intval($time_hasta->format('i')), $cirugias[$dia->format('d')][$hora][$minuto] , $time_desde, $time_hasta , $dia, $bandera);
                            }  
                              break; */
                    }
                }
            }
        }
        //dd( $minutos,$cirugias);


        $estado_cirugias = EstadoCirugia::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $estado_cirugias = array('' => trans('message.select')) + $estado_cirugias;

        if (isset($request->id_estado_cirugias)) {
            $id_estado_cirugias = $request->id_estado_cirugias;
        } else {
            $id_estado_cirugias = null;
        }


        $profesionales = Profesional::orderBy('nombre')->pluck('nombre', 'id')->all();
        $profesionales = array('' => trans('message.select')) + $profesionales;

        if (isset($request->id_profesional)) {
            $id_profesional = $request->id_profesional;
        } else {
            $id_profesional = null;
        }


        $quirofanos = Quirofano::orderBy('nombre')->pluck('nombre', 'id')->all();
        $quirofanos = array('' => trans('message.select')) + $quirofanos;

        if (isset($request->id_quirofano)) {
            $id_quirofano = $request->id_quirofano;
        } else {
            $id_quirofano = null;
        }

        $tipos_cirugia = TipoCirugia::orderBy('denominacion')->get();

        if (isset($request->duracion_completa)) {
            $duracion_completa = $request->duracion_completa;
        } else {
            $duracion_completa = null;
        }
        return view('admin.cirugias.cronograma', compact(
            'cirugias',
            'dias',
            'duracion_completa',
            'fecha_hasta',
            'fecha_desde',
            'estado_cirugias',
            'id_estado_cirugias',
            'profesionales',
            'id_profesional',
            'quirofanos',
            'id_quirofano',
            'tipos_cirugia',
            'horas',
            'minutos'
        ));
    }

     public function calendario()
    { 
        $quirofanos = Quirofano::orderBy('nombre') ->get();
        return view('admin.cirugias.calendario', compact('quirofanos'));
    }

     public function fullcalendar(Request $request)
    {
        $evento = Cirugia::all();
        foreach($evento as $cirugia)
        {          
            $cirugia->resourceId  =   $cirugia->id_quirofano ;
        }

     
      return  response()->json( $evento);
    }

    private function duracionCirugia(Cirugia $cirugia): ?string
    {
        $valores = [$cirugia->hora_inicio, $cirugia->minuto_inicio, $cirugia->hora_fin, $cirugia->minuto_fin];

        foreach ($valores as $valor) {
            if (!is_numeric($valor)) {
                return null;
            }
        }

        $horaInicio = (int) $cirugia->hora_inicio;
        $minutoInicio = (int) $cirugia->minuto_inicio;
        $horaFin = (int) $cirugia->hora_fin;
        $minutoFin = (int) $cirugia->minuto_fin;

        if (
            $horaInicio < 0 || $horaInicio > 23 ||
            $horaFin < 0 || $horaFin > 23 ||
            $minutoInicio < 0 || $minutoInicio > 59 ||
            $minutoFin < 0 || $minutoFin > 59
        ) {
            return null;
        }

        $duracion = ($horaFin * 60 + $minutoFin) - ($horaInicio * 60 + $minutoInicio);
        if ($duracion < 0) {
            return null;
        }

        $horas = intdiv($duracion, 60);
        $minutos = $duracion % 60;
        $duracionTexto = $horas > 0 ? $horas . ' h' : '';

        if ($minutos > 0 || $horas === 0) {
            $duracionTexto .= ($duracionTexto !== '' ? ' ' : '') . $minutos . ' min';
        }

        return $duracionTexto;
    }

     public function resourcescalendar(Request $request)
    {
        $resources = Quirofano::all();
     foreach($resources as $resource)
        {          
            $resource->title =$resource->nombre;
          /*  $cirugia->start = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_inicio . ':'.$cirugia->minuto_inicio . ':00';
            $cirugia->end = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_inicio . ':'.$cirugia->minuto_inicio . ':00';
             
            $cirugia->allDay  = false ;
            $cirugia->title = isset($cirugia->Paciente) ? $cirugia->Paciente->nombre : 'Cirugía ' . $cirugia->id;
            $cirugia->title = $cirugia->title .  (isset($cirugia->Profesional) ? ' - ' .$cirugia->Profesional->nombre : '' );
            $cirugia->backgroundColor = '#ffffff';
            $cirugia->borderColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
            $cirugia->textColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
       */ } 

     
      return  response()->json( $resources);
    }

      public function migrarDatos()
    {
         $evento = Cirugia::all();
        foreach($evento as $cirugia)
        {          
            $fecha= new Carbon($cirugia->fecha);
            $cirugia->start = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_inicio . ':'.$cirugia->minuto_inicio . ':00';
            $cirugia->end = $fecha->format('Y-m-d') .'T'.  $cirugia->hora_inicio . ':'.$cirugia->minuto_inicio . ':00';
             
           // $cirugia->allDay  = 'false' ;
            $cirugia->title = isset($cirugia->Paciente) ? $cirugia->Paciente->nombre : 'Cirugía ' . $cirugia->id;
            $cirugia->title = $cirugia->title .  (isset($cirugia->Profesional) ? ' - ' .$cirugia->Profesional->nombre : '' );
            $cirugia->backgroundColor = '#ffffff';
            $cirugia->borderColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
            $cirugia->textColor = isset($cirugia->Quirofano) ? $cirugia->Quirofano->color : '#5589cdff';
              $cirugia->save();
        }
return redirect()->back();
    }
    public function fullcalendarAjax(Request $request)
    {
        if($request->id >= 1)
        {
         return $this->edit($request->id );
        }
        else
        {  
            $fecha = new Carbon($request->start);
            
            return $this->create_fecha($fecha->format('H'),$fecha->format('i'),$fecha->format('d-m-Y'));
        }          
    }




    /*    // Generate TXT
    public function createTXT()
    {
      //  $clientes = Cliente::get();
        $clientes = ClienteServicios::select('id_cliente')->groupby('id_cliente')->get();

       // dd( $clientes , $clientes_2);
        $fecha_cobro = new Carbon();
        $fecha_cobro->firstOfMonth();
        $fecha_cobro->addDays(9);

        $fecha_presentacion = new Carbon();

        if ($fecha_cobro->format('l') == 'Sunday' || $fecha_cobro->format('l') == 'Saturday') {
            $searchDay = 'Monday';
            $fecha_cobro = Carbon::createFromTimeStamp(strtotime("next $searchDay", $fecha_cobro->timestamp));
        }

        $cantidad_clientes = count($clientes);
        $cantidad_clientes = str_pad($cantidad_clientes, 6, "0", STR_PAD_LEFT);


        $importe_total = 0;
        foreach ($clientes as $cliente) {
          //  dd($cliente->id_cliente);
            $cliente = Cliente::find($cliente->id_cliente);
            $importe_cobrar = 0;
            $t =0;
            $valores = [];
            foreach ($cliente->ClienteServicios as $servicio) { 
               $fecha_hasta = new Carbon($servicio->fecha_hasta);
                if ($fecha_hasta  >= $fecha_presentacion || is_null($servicio->fecha_hasta)) {
                    $valor = ServicioValor::where('id_servicio', $servicio->id_servicio)
                        ->where('fecha', '<=', $fecha_cobro)
                        ->OrderBy('fecha', 'desc')->first();
                    $importe_cobrar += $valor->valor;
                    $t++;
                    $valores[]=$valor->valor;
                }
                 
            }
           
            if($cliente->descuento > 0)
            {
                $importe_cobrar = $importe_cobrar - ($importe_cobrar  * 10 /100 );
            }
  
            $whole = (int)floor($importe_cobrar);      // 1
            $fraction = ($importe_cobrar - $whole) * 1000; // .25
            $fraction = (int)$fraction;
            //formatear a 14 digitos ultimos 3 digitos son decimales
            $whole = str_pad($whole, 11, "0", STR_PAD_LEFT);
            $fraction = str_pad($fraction, 3, "0", STR_PAD_LEFT);
            $importe_total += $importe_cobrar;

            //cbu formatear a 22 caracteres con 00 delante 
            $cliente->cbu = substr($cliente->cbu, 0, 22);
            $cliente->cbu = str_pad($cliente->cbu, 22, "0", STR_PAD_LEFT);


            //id cliente formatear a 12 caracteres con 0 delante 
            $numero_cliente = substr($cliente->id, 0, 10);
            $numero_cliente = str_pad($numero_cliente, 10, "0", STR_PAD_LEFT);
            //cuit formatear a 11 caracteres con 0 delante 
            $cliente->cuit = substr($cliente->cuit, 0, 11);
            $cliente->cuit = str_pad($cliente->cuit, 11, "0", STR_PAD_LEFT);
            //denominacion formatear a 16 caracteres completar con espacios al final
            $cliente->denominacion = str_replace('Ñ','N', strtoupper($cliente->denominacion));
            $cliente->denominacion = substr($cliente->denominacion, 0, 16);
            $cliente->denominacion = str_pad($cliente->denominacion, 16, ' ', STR_PAD_RIGHT);

            $linea[] =   $cliente->TipoCliente->codigo . '0000' . $cliente->cbu . '01' . $whole . $fraction .
                $fecha_cobro->format('Ymd') . $numero_cliente . $cliente->cuit . $cliente->denominacion . 'GEOSECURITY' 
               ;
        }

        $whole = (int)floor($importe_total);      // 1
        $fraction = ($importe_total - $whole) * 1000; // .25
        $fraction = (int)$fraction;
        //formatear a 14 digitos ultimos 3 digitos son decimales
        $whole = str_pad($whole, 11, "0", STR_PAD_LEFT);
        $fraction = str_pad($fraction, 3, "0", STR_PAD_LEFT); 
       
        $cabecera[] = '999604520101' . $fecha_presentacion->format('Ymd') . '000001' . $whole . $fraction
            . $cantidad_clientes . 'SERVICIO            ' . $fecha_presentacion->format('Ymd')
            .'                                                                                                                                                       ' . PHP_EOL;

        foreach ($linea as $lin) {
            $cabecera[] = $lin.            '                                                                                                                             ' . PHP_EOL;
        }
        // $cabecera[] = $linea;
        //   $data = json_encode( $linea);        
        $data =  $cabecera;
        File::put(public_path('/archivo.txt'), $data);
        return Response::download(public_path('/archivo.txt'), 'TXT_'.$fecha_cobro->format('m-Y').'.txt');
    }

  

    public function createPDF()
    {
        $clientes = Cliente::get();
        $fecha_presentacion = new Carbon();
                $data = [
            'clientes' => $clientes ,
            'fecha_presentacion' =>  $fecha_presentacion
        ]; 
        $pdf = PDF::loadView('admin.clientes.createPDF', $data);
         
       
        return $pdf->download('Listado_Servicios_Activos.pdf') ;
    }
     */
    /*
    $clientes = Cliente::get();
        //$linea = '';
        foreach($clientes as $cliente)
        {
            $linea[] =   $cliente->id.'00000'.$cliente->denominacion.'00012300 1500.23';
        }
       // $data =$dat;
      /*    $data = [
            'lineas' => $linea,
            'date' => date('m/d/Y') 
        ]; 
            
        $pdf = PDF::loadView('admin.clientes.createPDF', $data);
     
        return $pdf->download('probando.pdf') ;*/
}
