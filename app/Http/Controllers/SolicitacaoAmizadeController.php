<?php

namespace App\Http\Controllers;

use App\Models\SolicitacaoAmizade;
use Illuminate\Http\Request;

class SolicitacaoAmizadeController extends Controller
{
    public function enviar(Request $request)
    {
        $remetente = auth()->user();

        $destinatario = $request->tipo_destinatario::find($request->id_destinatario);

        SolicitacaoAmizade::create([
            'id_remetente' => $remetente->id,
            'tipo_remetente' => get_class($remetente),

            'id_destinatario' => $request->id_destinatario,
            'tipo_destinatario'=> $request->tipo_destinatario,

            'status' => 'pendente'
        ]);

        return response()->json(['success' => true]);
    }


    public function aceitar(Request $request)
    {
        $user = auth()->user();

        $solicitacao = SolicitacaoAmizade::where('id', $request->id)
            ->where('id_destinatario', $user->id)
            ->where('tipo_destinatario', get_class($user))
            ->firstOrFail();

        $solicitacao->update(['status' => 'aceita']);

        return response()->json(['success' => true]);
    }


    public function rejeitar(Request $request)
    {
        $user = auth()->user();

        $solicitacao = SolicitacaoAmizade::where('id', $request->id)
            ->where('id_destinatario', $user->id)
            ->where('tipo_destinatario', get_class($user))
            ->firstOrFail();

        $solicitacao->update(['status' => 'rejeitada']);

        return response()->json(['success' => true]);
    }


    public function recebidas()
    {
        $user = auth()->user();

        return SolicitacaoAmizade::where('id_destinatario', $user->id)
            ->where('tipo_destinatario', get_class($user))
            ->where('status', 'pendente')
            ->with('remetente')
            ->get();
    }
}

