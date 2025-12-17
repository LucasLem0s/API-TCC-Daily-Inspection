<?php
namespace App\Http\Controllers;

    use App\Models\Funcionarios;
    use App\Enums\StatusFuncionarios;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rules\Enum;

    class FuncionariosController extends Controller
    {
        public function index()
        {
            // Buscando os funcionarios
            $registros = Funcionarios::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Funcionarios encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum funcionario encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'valor_hora' => 'required|integer',
                'hora_trabalhada' => 'required|integer',
                'status' => [
                    'required', 
                    new Enum(StatusFuncionarios::class)
                ],
                'id_funcao' => [
                    'nullable',
                    'integer',
                    'exists:funcoes,id'
                ],
                'id_especialidade' => [
                    'nullable',
                    'integer',
                    'exists:especialidades,id'
                ],
                'id_obra' => [
                    'nullable',
                    'integer',
                    'exists:obras,id'
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um funcionario no banco de dados
            $registros = Funcionarios::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Funcionario cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o funcionario',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o funcionario pelo ID
            $registros = Funcionarios::find($id);

            // Verificando se o funcionario foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Funcionario localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do funcionario
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'funcionario não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o funcionario não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'valor_hora' => 'required|integer',
                'hora_trabalhada' => 'required|integer',
                'status' => [
                    'required', 
                    new Enum(StatusFuncionarios::class)
                ],
                'id_funcao' => [
                    'nullable',
                    'integer',
                    'exists:funcoes,id'
                ],
                'id_especialidade' => [
                    'nullable',
                    'integer',
                    'exists:especialidades,id'
                ],
                'id_obra' => [
                    'nullable',
                    'integer',
                    'exists:obras,id'
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o funcionario no banco de dados
            $registrosBanco = Funcionarios::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Funcionario não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->valor_hora = $request->valor_hora;
            $registrosBanco->hora_trabalhada = $request->hora_trabalhada;
            $registrosBanco->status = $request->status;
            $registrosBanco->id_funcao = $request->id_funcao;
            $registrosBanco->id_especialidade = $request->id_especialidade;
            $registrosBanco->id_obra = $request->id_obra;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Funcionario atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o funcionario'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o funcionario
            $registros = Funcionarios::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Funcionario não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o funcionario não for encontrado
            }

            // Deletando um funcionario
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Funcionario deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o funcionario'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }