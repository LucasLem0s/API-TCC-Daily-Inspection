<p align="center"><img src="assets\logo_dailyInspection.svg" width="400" alt="Laravel Logo"></p>

## 📘Sobre o Api

Api desenvolvido para fazer a interação entre o backend e o banco de dados do nosso projeto de TCC do curso de desenvolvimento de sistemas da escola técnica ETEC Guarulhos.

A API foi desenvolvida para oferecer suporte completo às operações CRUD (Create, Read, Update, Delete), permitindo a criação, consulta, atualização e exclusão de registros em todas as tabelas do banco de dados.

Essas operações garantem a manipulação eficiente dos dados, assegurando a integridade das informações e a comunicação entre o sistema e o banco de forma estruturada e padronizada.

### ⚙️Informações Gerais

- **Base URL**: https://api.seusistema.com/api

- **Versão:** `` v1 ``

- **Formato de resposta:** `` application/json ``

- **Padrão de métodos HTTP:**

<table width=100%>
    <tr><th>Método</th><th>Descrição</th></tr>
    <tr><td>GET</td><td>Consulta dados</td></tr>
    <tr><td>POST</td><td>Cria novos registros</td></tr>
    <tr><td>PUT</td><td>Atualiza registros existentes</td></tr>
    <tr><td>DELETE</td><td>Remove registros</td></tr>
</table>

### 🚦Códigos de resposta:

<table>
    <tr><th>Código</th><th>Significado</th></tr>
    <tr><td>200</td><td>Sucesso</td></tr>
    <tr><td>201</td><td>Recurso criado com sucesso</td></tr>
    <tr><td>400</td><td>Requisição inválida</td></tr>
    <tr><td>404</td><td>Recurso não encontrado</td></tr>
    <tr><td>500</td><td>Erro interno do servidor</td></tr>
</table>

### 🧩Endpoints por Recurso

Abaixo estão descritos os principais endpoints disponíveis para cada tabela do banco de dados.

### Engenheiros

Endpoint base: `` /engenheiros ``

<table>
    <tr><th>Método</th><th>Rota</th><th>Descrição</th></tr>
    <tr><td>GET</td><td>/engenheiros</td><td>Lista todos os engenheiros</td></tr>
    <tr><td>GET</td><td>/engenheiros/{id}</td><td>Retorna um engenheiro específico</td></tr>
    <tr><td>POST</td><td>/engenheiros</td><td>Cria um novo engenheiro</td></tr>
    <tr><td>PUT</td><td>/engenheiros/{id}</td><td>Atualiza um engenheiro existente</td></tr>
    <tr><td>DELETE</td><td>/engenheiros/{id}</td><td>Remove um engenheiro</td></tr>
</table>

### Exemplo de criação (POST /engenheiros):
```
json


{
    "success": true,
    "message": "Engenheiro cadastrado com sucesso!",
    "data": {
        "nome": "Bruno Almeida",
        "email": "bruno.almeida@example.com",
        "senha": "$2y$12$gWacblzsBZs92do2BMp7N.pfQRuKk4YCdKZUHQB8z33W6SF1KneWy",
        "crea": "CREA-SP 158732/D",
        "cnpj": "12.345.678/0001-90",
        "updated_at": "2025-10-17T02:48:13.000000Z",
        "created_at": "2025-10-17T02:48:13.000000Z",
        "id": 2
    }
}
```


### 📇Demais Tabelas
<table>
    <tr><th>Tabela</th><th>Endpoint base</th></tr>
    <tr><td>Sindicos</td><td>/sindicos</td></tr>
    <tr><td>Fornecedores</td><td>/fornecedores</td></tr>
    <tr><td>Telefones</td><td>/telefones</td></tr>
    <tr><td>Categoria de Insumos</td><td>/categorias-insumos</td></tr>
    <tr><td>Categoria de Solicitações</td><td>/categorias-solicitacoes</td></tr>
    <tr><td>Condominios</td><td>/condominios</td></tr>
    <tr><td>Endereços</td><td>/enderecos</td></tr>
    <tr><td>Especialidades</td><td>/especialidades</td></tr>
    <tr><td>Funcionários</td><td>/funcionarios</td></tr>
    <tr><td>Funções</td><td>/funcoes</td></tr>
    <tr><td>Insumos</td><td>/insumos</td></tr>
    <tr><td>Mapeamentos</td><td>/mapeamentos</td></tr>
    <tr><td>Obras</td><td>/obras</td></tr>
    <tr><td>Solicitações</td><td>/solicitacoes</td></tr>
    <tr><td>Unidade de Medidas</td><td>	/unidades-medidas</td></tr>
</table>

Cada uma dessas entidades segue o mesmo padrão de endpoints:

```
GET         /{tabela}
GET         /{tabela}/{id}
POST        /{tabela}
PUT         /{tabela}/{id}
DELETE      /{tabela}/{id}
```

❌ Exemplo de Erro
```
json


{
  "success": false,
  "message": "Engenheiro não localizado."
}
```