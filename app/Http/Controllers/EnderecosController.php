<?php
namespace App\Http\Controllers;

    use App\Models\Enderecos;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class EnderecosController extends Controller
    {
        public function index()
        {
            // Buscando os enderecos
            $registros = Enderecos::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Enderecos encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum endereco encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'logradouro' => 'required|string',
                'bairro' => 'required|string|max:18',
                'cidade' => 'required|string',
                'uf' => 'required|string|max:2',
                'cep' => 'require|string|max:8'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um endereco no banco de dados
            $registros = Enderecos::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Endereco cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o endereco',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando um endereco pelo ID
            $registros = Enderecos::find($id);

            // Verificando se o endereco foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Endereco localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do endereco
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Endereco não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o endereco não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'logradouro' => 'required|string',
                'bairro' => 'required|string|max:18',
                'cidade' => 'required|string',
                'uf' => 'required|string|max:2',
                'cep' => 'require|string|max:8'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrandoo endereco no banco de dados
            $registrosBanco = Enderecos::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Endereco não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->logradouro = $request->logradouro;
            $registrosBanco->bairro = $request->bairro;
            $registrosBanco->cidade = $request->cidade;
            $registrosBanco->uf = $request->uf;
            $registrosBanco->cep = $request->cpf;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Endereco atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o endereco'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o endereco
            $registros = Enderecos::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Endereco não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o endereco não for encontrado
            }

            // Deletando um endereco
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Endereco deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o endereco'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }