<?php
namespace App\Http\Controllers;

    use App\Models\Fornecedores;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rule;

    class FornecedoresController extends Controller
    {
        public function index()
        {
            // Buscando os fornecedores
            $registros = Fornecedores::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Fornecedores encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum fornecedor encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string', 
                'cnpj' => 'required|string|max:18'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um fornecedor no banco de dados
            $registros = Fornecedores::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Fornecedor cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o fornecedor',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o fornecedor pelo ID
            $registros = Fornecedores::find($id);

            // Verificando se o fornecedor foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Fornecedor localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do fornecedor
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Fornecedor não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o fornecedor não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $fornecedor = Fornecedores::findOrFail($id);

            $validador = Validator::make($request->all(), [
                'nome' => 'required|string', 
                'cnpj' => [
                    'required',
                    'string',
                    'max:18',
                    Rule::unique('fornecedores')->ignore($fornecedor->id),
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o fornecedor no banco de dados
            $registrosBanco = Fornecedores::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Fornecedor não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->cnpj = $request->cnpj;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Fornecedor atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o fornecedor'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o fornecedor
            $registros = Fornecedores::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Fornecedor não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o fornecedor não for encontrado
            }

            // Deletando um fornecedor
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Fornecedor deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o fornecedor'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }