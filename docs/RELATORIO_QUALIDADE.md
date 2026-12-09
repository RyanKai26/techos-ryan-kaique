# Relatório de qualidade — modelo de execução
Não foram inseridas métricas fictícias. Execute os testes em seu computador e registre os resultados reais.

| Verificação | Resultado |
|---|---|
| Sintaxe PHP | executar `php -l` nos arquivos |
| Testes automatizados | `php tests/run.php` |
| Carga | medir `/api/health` com ferramenta de carga |
| Lighthouse | executar no Chrome/Edge e anexar captura |

## Limitações conhecidas
A meta de 250 ms/50 usuários e a pontuação Lighthouse ≥85 precisam ser aferidas no ambiente final.
