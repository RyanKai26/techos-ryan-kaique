USE techos_db;
INSERT INTO clientes(nome,email,telefone) VALUES ('Indústria Pernambucana Ltda','contato@industria.local','(81) 99999-1111'),('Comércio Belo Jardim S/A','suporte@comercio.local','(81) 98888-2222');
INSERT INTO equipamentos(cliente_id,modelo,numero_serie) VALUES (1,'Servidor Dell PowerEdge T40','SN-BR-2026-001'),(2,'Workstation Lenovo ThinkStation','SN-BR-2026-002');
INSERT INTO ordens_servico(cliente_id,equipamento_id,descricao,status) VALUES (1,1,'Verificação preventiva do servidor','ABERTA'),(2,2,'Diagnóstico de lentidão','EM_ANDAMENTO');
