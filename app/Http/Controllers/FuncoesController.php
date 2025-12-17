<?php
namespace App\Http\Controllers;

    use App\Models\Funcoes;
use FFI;
use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class FuncoesController extends Controller
    {
        public function index()
        {
            // Buscando as funcoes
            $registros = Funcoes::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Funcoes encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhuma funcao encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando uma funcao no banco de dados
            $registros = Funcoes::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Funcao cadastrada com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar a funcao',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando a funcao pelo ID
            $registros = Funcoes::find($id);

            // Verificando se a funcao foi encontrada
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Funcao localizada com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados da funcao
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Funcao não localizada.',
                ], 404); // Returna HTTP 404 (Not Found) se a funcao não for encontrada
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando a funcao no banco de dados
            $registrosBanco = Funcoes::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Funcao não encontrada'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Funcao atualizada com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar a funcao'
                ], 500); // Retorna HTTP 500 se houver erro ao salvar
            }
        }

        public function destroy($id)
        {
            // Encontrando a funcao
            $registros = Funcoes::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Funcao não localizada.',
                ], 404); // Returna HTTP 404 (Not Found) se a funcao não for encontrada
            }

            // Deletando uma funcao
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Funcao deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar a funcao'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }