<?php
namespace App\Http\Controllers;

    use App\Models\Telefones;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class TelefonesController extends Controller
    {
        public function index()
        {
            // Buscando os telefones
            $registros = Telefones::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Telefones encontrados com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum telefone encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'numero' => 'required|integer:11',
                'id_sindico' => [
                    'nullable',
                    'integer',
                    'exists:sindicos,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ],
                'id_fornecedor' => [
                    'nullable',
                    'integer',
                    'exists:fornecedor,id'
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um telefone no banco de dados
            $registros = Telefones::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Telefone cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o telefone',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o telefone pelo ID
            $registros = Telefones::find($id);

            // Verificando se o telefone foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Telefone localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do telefone
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Telefone não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o telefone não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'numero' => 'required|integer:11',
                'id_sindico' => [
                    'nullable',
                    'integer',
                    'exists:sindicos,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ],
                'id_fornecedor' => [
                    'nullable',
                    'integer',
                    'exists:fornecedor,id'
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o telefone no banco de dados
            $registrosBanco = Telefones::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Telefone não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->numero = $request->numero;
            $registrosBanco->id_sindico = $request->id_sindico;
            $registrosBanco->id_engenheiro = $request->id_engenheiro;
            $registrosBanco->id_fornecedor = $request->id_fornecedor;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Telefone atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o telefone'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o telefone
            $registros = Telefones::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Telefone não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o telefone não for encontrado
            }

            // Deletando um telefone
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Telefone deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o telefone'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }