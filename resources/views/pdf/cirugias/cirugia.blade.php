<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de cirugía {{ $cirugia->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin: 18px 0 8px; color: #345; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #bbb; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #eee; width: 25%; }
        .subtitle { color: #666; margin-top: 0; }
        .notes { white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>Detalle de cirugía #{{ $cirugia->id }}</h1>
    <p class="subtitle">Generado el {{ now()->format('d-m-Y H:i') }}</p>

    <h2>Datos de la cirugía</h2>
    @php
        $horarioInicio = $cirugia->hora_inicio !== null && $cirugia->minuto_inicio !== null
            ? sprintf('%02d:%02d', $cirugia->hora_inicio, $cirugia->minuto_inicio)
            : '—';
        $horarioFin = $cirugia->hora_fin !== null && $cirugia->minuto_fin !== null
            ? sprintf('%02d:%02d', $cirugia->hora_fin, $cirugia->minuto_fin)
            : '—';
    @endphp
    <table>
        <tr><th>Paciente</th><td>{{ optional($cirugia->Paciente)->nombre ?? '—' }}</td><th>Teléfono</th><td>{{ optional($cirugia->Paciente)->telefono ?? '—' }}</td></tr>
        <tr><th>DNI</th><td>{{ optional($cirugia->Paciente)->dni ?? '—' }}</td><th>Número de afiliado</th><td>{{ optional($cirugia->Paciente)->numero_afiliado ?? '—' }}</td></tr>
        <tr><th>Anestesiólogo</th><td>{{ optional($cirugia->Profesional)->nombre ?? '—' }}{{ optional($cirugia->Profesional)->matricula ? ' (Matrícula: ' . $cirugia->Profesional->matricula . ')' : '' }}</td><th>Cirujano</th><td>{{ optional($cirugia->ProfesionalAfin)->nombre ?? '—' }}{{ optional($cirugia->ProfesionalAfin)->matricula ? ' (Matrícula: ' . $cirugia->ProfesionalAfin->matricula . ')' : '' }}</td></tr>
        <tr><th>Quirófano</th><td>{{ optional($cirugia->Quirofano)->nombre ?? '—' }}</td><th>Convenio</th><td>{{ optional($cirugia->Convenio)->denominacion_amigable ?? optional($cirugia->Convenio)->denominacion ?? '—' }}</td></tr>
        <tr><th>Fecha</th><td>{{ $cirugia->fecha ?? '—' }}</td><th>Horario</th><td>{{ $horarioInicio }} a {{ $horarioFin }}</td></tr>
        <tr><th>Tipo de cirugía</th><td>{{ optional($cirugia->TipoCirugia)->denominacion ?? '—' }}</td><th>Práctica</th><td>{{ optional($cirugia->Practica)->denominacion ?? '—' }}</td></tr>
        <tr><th>Estado</th><td>{{ optional($cirugia->EstadoCirugia)->denominacion ?? '—' }}</td><th>Pre anestésico</th><td>{{ $cirugia->preanestesico ?? '—' }}</td></tr>
        <tr><th>Práctica autorizada</th><td colspan="3">{{ $cirugia->autorizacion ?? 'No' }}</td></tr>
        <tr><th>Observaciones</th><td colspan="3" class="notes">{{ $cirugia->observacion ?? '—' }}</td></tr>
    </table>

    <h2>Medicamentos</h2>
    <table>
        <thead><tr><th>Medicamento</th><th>Cantidad</th><th>Notas</th></tr></thead>
        <tbody>
            @forelse ($cirugia->Medicamentos as $medicamento)
                <tr>
                    <td>{{ $medicamento->denominacion }}</td>
                    <td>{{ $medicamento->pivot->cantidad }}</td>
                    <td>{{ $medicamento->pivot->notas ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Sin medicamentos asociados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Insumos</h2>
    <table>
        <thead><tr><th>Insumo</th><th>Cantidad</th><th>Notas</th></tr></thead>
        <tbody>
            @forelse ($cirugia->Insumos as $insumo)
                <tr>
                    <td>{{ $insumo->denominacion }}</td>
                    <td>{{ $insumo->pivot->cantidad }}</td>
                    <td>{{ $insumo->pivot->notas ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Sin insumos asociados.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
