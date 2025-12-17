<?php
namespace App\Http\Controllers;

    use App\Models\UniMedidas;
use FFI;
use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;

    class UniMedidasController extends Controller
    {
        public function index()
        {
            // Buscando as unidades de medidas
            $registros = UniMedidas::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Unidades de medidas encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhuma unidade de medida encontrada.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'valor' => 'required|decimal:2'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando uma unidade de medida no banco de dados
            $registros = UniMedidas::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Unidade de medida cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar a unidade de medida',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando a unidade de medida pelo ID
            $registros = UniMedidas::find($id);

            // Verificando se a unidade de medida foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Unidade de medida localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados da unidade de medida
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Unidade de medida não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se a unidade de medida não for encontrada
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'valor' => 'required|decimal:2'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando a unidade de medida no banco de dados
            $registrosBanco = UniMedidas::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Unidade de medida não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->valor = $request->valor;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Unidade de medida atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar a unidade de medida'
                ], 500); // Retorna HTTP 500 se houver erro ao salvar
            }
        }

        public function destroy($id)
        {
            // Encontrando a unidade de medida
            $registros = UniMedidas::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Unidade de medida não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se a unidade de medida não for encontrada
            }

            // Deletando uma unidade de medida
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Unidade de medida deletado com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar a unidade de medida'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }