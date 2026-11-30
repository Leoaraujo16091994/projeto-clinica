<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <title>Relatório de Pacientes do Dia</title>

    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .data {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #777;
            padding: 5px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #eeeeee;
            font-weight: bold;
        }

        .total {
            margin-top: 10px;
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>Relatório de Pacientes do Dia</h2>

    <div class="data">
        Data: {{ date('d/m/Y', strtotime($dataInicio)) }} a {{ date('d/m/Y', strtotime($dataFim)) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nome completo</th>
                <th>Chegou</th>
                <th>Chamado</th>
                <th>Observação</th>
                <th>Sala do dia</th>
                <th>Turno do dia</th>
                <th>Chamado no painel</th>
                <th>Última modificação</th>
                <th>Motivo</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pacientesDoDia as $paciente)

                <tr>
                    <td>{{ $paciente->nome_completo }}</td>

                    <td>
                        {{ $paciente->chegou == 1 ? 'Não' : 'Sim' }}
                    </td>

                    <td>
                        {{ $paciente->chamado == 1 ? 'Não' : 'Sim' }}
                    </td>

                    <td>
                        {{ $paciente->observacao ?: '-' }}
                    </td>

                    <td>
                        {{
                            [
                                1 => 'A',
                                2 => 'B',
                                3 => 'C',
                                4 => 'D',
                                5 => 'E',
                                7 => 'F'
                            ][$paciente->sala_do_dia] ?? '-'
                        }}
                    </td>

                    <td>
                        {{
                            [
                                1 => 'Manhã',
                                2 => 'Tarde',
                                3 => 'Noite'
                            ][$paciente->turno_do_dia] ?? '-'
                        }}
                    </td>

                    <td>
                        {{ is_null($paciente->chamado_painel)
                            ? 'Não'
                            : ($paciente->chamado_painel == 1 ? 'Não' : 'Sim') }}
                    </td>

                    <td>
                        {{ $paciente->updated_at
                            ? date('d/m/Y H:i', strtotime($paciente->updated_at))
                            : '-' }}
                    </td>
                    
                    <td>
                        {{
                            [
                                1 => 'Troca',
                                2 => 'Extra'
                            ][$paciente->motivo_paciente_extra] ?? 'Normal'
                        }}
                    </td>



                  </tr>

            @empty

                <tr>
                    <td colspan="9" style="text-align: center;">
                        Nenhum paciente registrado hoje.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

   <div class="total">
    Total de pacientes chamados:
    {{ $pacientesDoDia->where('chamado', 2)->count() }}

    <br>

    Total de pacientes normal:
    {{ $pacientesDoDia->filter(function ($paciente) {
        return is_null($paciente->motivo_paciente_extra);
    })->count() }}

    <br>

    Total de pacientes extra:
    {{ $pacientesDoDia->where('motivo_paciente_extra', 2)->count() }}

    <br>

    Total de pacientes troca:
    {{ $pacientesDoDia->where('motivo_paciente_extra', 1)->count() }}
</div>
</body>
</html>