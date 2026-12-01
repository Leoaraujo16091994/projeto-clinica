<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

use App\Model\Paciente;
use App\Model\PacienteDoDia;
use App\Model\UltimoPacienteChamado;
use Illuminate\Http\Request;
use App\Http\Controllers\PainelController;
use Dompdf\Dompdf;
use Dompdf\Options;

class PacienteDoDiaController extends Controller
{
    public function index(Request $request)
    {
        $pacientesDoDia = PacienteDoDia::getBuscarPacientesDoDia($request);
        return view(
            "pacienteDoDia.index",
            ["pacientesDoDia" => $pacientesDoDia],
            ["requisicao" => $request]
        );
    }

    public function store(Request $request)
    {
        $nomeCompleto = $request->nomeCompleto;
        $diasDaSemana = $request->diasDaSemana;
        $turno = $request->turno;
        $sala = $request->sala;

        $paciente = new Paciente([
            "nome_completo" => $nomeCompleto,
            "dias_semana" => $diasDaSemana,
            "turno" => $turno,
            "sala" => $sala,
        ]);

        $paciente->save();

        return redirect("/pacienteDoDia");
    }

    //Exibir a lista de todos pacientes no cadastro de paciente extra
    public function todosPacientes()
    {
        $todosPaciente = Paciente::orderBy("nome_completo", "ASC")->get();

        $output = "<select>";

        foreach ($todosPaciente as $paciente) {
            $output .=
                "<option value =" .
                $paciente->id .
                " >" .
                $paciente->nome_completo .
                "</option>";
        }
        $output .= "</select>";

        echo $output;
    }

    public function storePacienteExtra(Request $request)
    {
        $request->validate([
            "paciente" => "required|integer",
            "salaPacienteExtra" => "required|integer",
            "turnoPacienteExtra" => "required|integer",
            "motivoPacienteExtra" => "required|in:1,2",
        ]);

        $idPacienteExtra = $request->paciente;
        $salaDoPaciente = $request->salaPacienteExtra;
        $turnoDoPaciente = $request->turnoPacienteExtra;
        $motivoPacienteExtra = $request->motivoPacienteExtra;

        $pacienteJaCadastrado = DB::table("pacientes_do_dia")
            ->whereDate("created_at", date("Y-m-d"))
            ->where("paciente_pk", $idPacienteExtra)
            ->exists();

        if (!$pacienteJaCadastrado) {
            $paciente = new PacienteDoDia([
                "paciente_pk" => $idPacienteExtra,
                "chegou" => 1,
                "chamado" => 1,
                "sala_do_dia" => $salaDoPaciente,
                "turno_do_dia" => $turnoDoPaciente,
                "motivo_paciente_extra" => $motivoPacienteExtra,
                "chamado_painel" => 1,
            ]);

            $paciente->save();

            return redirect("/pacienteDoDia");
        } else {
            return redirect()
                ->back()
                ->withErrors(["name"]);
        }
    }

    public function show($id)
    {
        $paciente = DB::table("paciente")
            ->join(
                "pacientes_do_dia",
                "pacientes_do_dia.paciente_pk",
                "=",
                "paciente.id"
            )
            ->select("paciente.*", "pacientes_do_dia.*")
            ->where("pacientes_do_dia.id", $id)
            ->get();

        return view("pacienteDoDia.edit", ["pacienteSelecionado" => $paciente]);
    }

    public function update(Request $request, $id)
    {
        $observacao = $request->observacao;

        $pac = PacienteDoDia::find($id);

        $pacienteChegou = $request->chegadaPaciente;
        $pacienteChamado = $request->chamadaPaciente;

        $pacienteAlterado = $request->pacienteAlterado;

        if ($pacienteChegou) {
            $paciente = $pac->update([
                "observacao" => $observacao,
                "chegou" => 2,
            ]);
        }

        if ($pacienteChamado) {
            $paciente = $pac->update([
                "chamado" => 2,
            ]);
        }

        if ($pacienteAlterado) {
            $paciente = $pac->update([
                "chegou" => $request->chegou,
                "chamado" => $request->chamado,
                "observacao" => $request->observacao,
                "sala_do_dia" => $request->sala_do_dia,
                "turno_do_dia" => $request->turno_do_dia,
            ]);
        }

        return redirect("/pacienteDoDia");
    }

    function chamarNovamente($id)
    {
        $pac = PacienteDoDia::where("id", "=", $id);

        $paciente = $pac->update([
            "chamado" => 2,
            "chamado_painel" => 1,
        ]);

        return back()->withInput();
    }

    function chamarAcompanhante($id)
    {
        $pac = PacienteDoDia::where("id", "=", $id);

        $paciente = $pac->update([
            "chamar_acompanhante" => 2,
            "chamado_painel" => 1,
        ]);

        return back()->withInput();
    }

    public function destroy(Request $request)
    {
        $pacienteDoDiaExcluido = PacienteDoDia::find(
            $request->idPacienteExcluido
        );
        $pacienteDoDiaExcluido->delete();
        return back()->withInput();
    }

   
    public function imprimirPdf(Request $request)
    {
        // Limite maior somente durante a geração deste PDF
        ini_set('memory_limit', '256M');
        set_time_limit(120);

        $request->validate([
            "dataInicio" => "required|date_format:Y-m-d",
            "dataFim" => "required|date_format:Y-m-d",
        ]);

        $dataInicio = $request->dataInicio;
        $dataFim = $request->dataFim;

        if ($dataInicio > $dataFim) {
            return redirect()
                ->back()
                ->withErrors([
                    "dataFim" =>
                        "A data de fim não pode ser anterior à data de início.",
                ]);
        }

        // Início do período
        $inicio = $dataInicio . " 00:00:00";

        // Início do dia seguinte à data final
        $fim = \Carbon\Carbon::parse($dataFim)
            ->addDay()
            ->format("Y-m-d 00:00:00");

        $pacientesDoDia = DB::table("pacientes_do_dia")
            ->join(
                "paciente",
                "pacientes_do_dia.paciente_pk",
                "=",
                "paciente.id"
            )
            ->where("pacientes_do_dia.created_at", ">=", $inicio)
            ->where("pacientes_do_dia.created_at", "<", $fim)
            ->select(
                "paciente.nome_completo",
                "pacientes_do_dia.chegou",
                "pacientes_do_dia.chamado",
                "pacientes_do_dia.observacao",
                "pacientes_do_dia.sala_do_dia",
                "pacientes_do_dia.updated_at",
                "pacientes_do_dia.turno_do_dia",
                "pacientes_do_dia.chamado_painel",
                "pacientes_do_dia.motivo_paciente_extra"
            )
            ->orderBy("paciente.nome_completo")
            ->get();

        $html = view("pacienteDoDia.pdf", [
            "pacientesDoDia" => $pacientesDoDia,
            "dataInicio" => $dataInicio,
            "dataFim" => $dataFim,
        ])->render();

        // Libera a coleção após montar o HTML
        unset($pacientesDoDia);

        $options = new Options();
        $options->set("defaultFont", "DejaVu Sans");

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html, "UTF-8");

        // Libera a string HTML após carregá-la
        unset($html);

        $dompdf->setPaper("A4", "landscape");
        $dompdf->render();

        $nomeArquivo =
            "pacientes-" .
            date("d-m-Y", strtotime($dataInicio)) .
            "-a-" .
            date("d-m-Y", strtotime($dataFim)) .
            ".pdf";

        $pdf = $dompdf->output();

        unset($dompdf);

        return response($pdf, 200)
            ->header("Content-Type", "application/pdf")
            ->header(
                "Content-Disposition",
                'inline; filename="' . $nomeArquivo . '"'
            );
    }

}
