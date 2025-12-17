<?php
namespace App\Http\Controllers;

    use App\Models\Mapeamentos;
use FFI;
use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class MapeamentosController extends Controller
    {
        public function index()
        {
            // Buscando os mapeamentos
            $registros = Mapeamentos::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Mapeamentos encontrados com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum mapeamento encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'localizacoes' => 'required|json',
                'id_condominio' => [
                    'nullable',
                    'integer',
                    'exists:condominios,id'
                ]
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um mapeamento no banco de dados
            $registros = Mapeamentos::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Mapeamento cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o mapeamento',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o mapeamento pelo ID
            $registros = Mapeamentos::find($id);

            // Verificando se o mapeamento foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Mapeamento localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do mapeamento
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Mapeamento não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o mapeamento não for encontrada
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'localizacoes' => 'required|json',
                'id_condominio' => [
                    'nullable',
                    'integer',
                    'exists:condominios,id'
                ]
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o mapeamento no banco de dados
            $registrosBanco = Mapeamentos::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Mapeamento não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->localizacoes = $request->localizacoes;
            $registrosBanco->id_condominio = $request->id_condominio;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Mapeamento atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o mapeamento'
                ], 500); // Retorna HTTP 500 se houver erro ao salvar
            }
        }

        public function destroy($id)
        {
            // Encontrando o mapeamento
            $registros = Mapeamentos::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Mapeamento não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o mapeamento não for encontrado
            }

            // Deletando um mapeamento
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Mapeamento deletado com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o mapeamento'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }