# Testes de extensão

Core C: testes de contrato, buffers, ownership, falha de alocação e códigos de erro sob ASan/UBSan.
Adapter: PHPT pelo run-tests.php da versão-alvo, cobrindo retorno, exceção, arginfo e conversão de tipos.
Fixture PHP usa strict_types e nomes declarativos; não inserir comentários de implementação.
Matriz inclui versões PHP declaradas, SAPI relevante, NTS/ZTS, OPcache e JIT conforme suporte anunciado.
Testar múltiplas requisições no mesmo worker, preload, callbacks que lançam, reentrância e shutdown.
Testar memória com USE_ZEND_ALLOC=0 quando a ferramenta exigir; isso não substitui teste com allocator normal.
Reflection de parâmetros, defaults, atributos e docblocks tem teste quando for parte do contrato público.
Skip de extensão ausente não comprova suporte; job que deveria carregá-la precisa falhar se o módulo não carregar.
Scaffold é extensão mínima executável com função de versão; implementar feature real junto dos testes correspondentes.
