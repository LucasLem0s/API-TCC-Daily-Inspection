<?php
namespace App\Http\Controllers;

    use App\Models\CatSolicitacoes;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class CatSolicitacoesController extends Controller
    {
        public function index()
        {
            // Buscando as categorias de solicitacoes
            $registros = CatSolicitacoes::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'categorias de solicitacoes encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhuma categoria encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando uma categoria de solicitacoes no banco de dados
            $registros = CatSolicitacoes::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Categoria de solicitacoes cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar a categoria',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando uma categoria de solicitacoes pelo ID
            $registros = CatSolicitacoes::find($id);

            // Verificando se a categoria de solicitacoes foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Categoria de solicitacoes localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do produto
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Categoria de solicitacoes não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se a categoria não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando a categoria de solicitacoes no banco de dados
            $registrosBanco = CatSolicitacoes::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Categoria de solicitacoes não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Categoria de solicitacoes atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar a categoria de solicitacoes'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando a categoria
            $registros = CatSolicitacoes::find($id);

            if(!$registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Categoria de solicitacoes deletado com sucesso'
                ], 200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            // Deletando um produto
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Categoria de solicitacoes deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar a categoria de solicitacoes'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }