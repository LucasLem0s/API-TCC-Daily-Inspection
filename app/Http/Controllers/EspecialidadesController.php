<?php
namespace App\Http\Controllers;

    use App\Models\Especialidades;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class EspecialidadesController extends Controller
    {
        public function index()
        {
            // Buscando as especialidades
            $registros = Especialidades::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Especialidades encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhuma especialidade encontrado.',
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
        
            //Criando uma especialidade no banco de dados
            $registros = Especialidades::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Especialdiade cadastrada com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar a especialidade',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando a especialidade pelo ID
            $registros = Especialidades::find($id);

            // Verificando se a especialdiade foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Especialidade localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados da especialdiade
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Especialidade não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se a especialidade não for encontrado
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

            // Encontrando a especialidade no banco de dados
            $registrosBanco = Especialidades::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Especialidade não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Especialidade atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar a especialidade'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o especialidade
            $registros = Especialidades::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Especialidade não encontrado'
                ], 404);
            }

            // Deletando uma especialidade
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Especialidade deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar a especialidade'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }