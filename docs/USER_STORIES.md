# User Stories INVEST + BDD
1. **Login:** Como usuário, quero autenticar para acessar funções autorizadas. Dado credenciais válidas, quando envio login, então recebo sessão/token.
2. **Clientes:** Como atendente, quero cadastrar clientes para manter contatos. Dado nome válido, quando salvo, então cliente é persistido.
3. **Equipamentos:** Como atendente, quero vincular equipamentos a clientes. Dado cliente existente, quando cadastro equipamento, então vínculo é salvo.
4. **Abrir OS:** Como atendente, quero abrir OS para iniciar atendimento. Dado cliente/equipamento e defeito, quando salvo, então OS ABERTA é criada.
5. **Atualizar OS:** Como técnico, quero atualizar status para acompanhar execução. Dado OS existente, quando altero status, então sistema registra estado.
6. **Relatório:** Como gestor, quero consultar OS para acompanhar operação. Dado período/status, quando consulto, então vejo registros correspondentes.
