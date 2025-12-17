<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Engenheiros;
use App\Models\Sindicos;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validação básica dos campos
        $request->validate([
            'email' => 'required|email',
            'senha' => 'required|min:4',
            'tipo'  => 'required|in:engenheiro,sindico'
        ], [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email'    => 'E-mail inválido.',
            'senha.required' => 'A senha é obrigatória.',
            'senha.min'      => 'A senha deve ter pelo menos 4 caracteres.',
            'tipo.required'  => 'O tipo de usuário é obrigatório.',
            'tipo.in'        => 'Tipo inválido.'
        ]);

        $tipo = $request->input('tipo');
        $email = $request->input('email');
        $senha = $request->input('senha');

        if ($tipo === 'engenheiro') {
            $user = Engenheiros::where('email', $email)->first();
        } else {
            $user = Sindicos::where('email', $email)->first();
        }

        if (!$user || !Hash::check($senha, $user->senha)) {
            return response()->json([
                'success' => false, 
                'error' => 'INVALID_CREDENTIALS',
                'message' => 'E-mail ou senha incorretas!'
            ], 401);
        }

        // Cria token de sessão
        $token = $user->createToken('token')->plainTextToken;

        if($tipo === 'engenheiro'){
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'nome' => $user->nome,
                    'email' => $user->email,
                    'tipo' => $tipo,
                    'crea' => $user->crea
                ],
                'token' => $token,
            ]);
        }else{
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'nome' => $user->nome,
                    'email' => $user->email,
                    'tipo' => $tipo
                ],
                'token' => $token,
            ]);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => 'Logout realizado.']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function refresh(Request $request)
    {
        $user = $request->user();

        // Remove token atual
        $user->currentAccessToken()->delete();

        // Gera novo
        $newToken = $user->createToken('token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $newToken
        ]);
    }
}