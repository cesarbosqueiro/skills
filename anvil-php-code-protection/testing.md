# Testes de proteção

- KAT de biblioteca e protocolo, tag/assinatura adulterada, versão desconhecida e downgrade.
- Overflow, truncamento e capacidade de saída; guard bytes e comprimento zero no erro.
- Alocação falível, exceção/bailout e segredo não publicado em falha.
- Licença inválida, rotação, indisponibilidade e isolamento entre clientes.
- Loader com matriz PHP/ABI/SAPI/NTS/ZTS/OPcache/JIT/preload realmente suportada.
- Composer PSR-4, otimizado e authoritative; IDE/análise usando stub sem executá-lo.
- Reflexão de tipos, defaults, atributos e comentários documentais necessários.
- Stub com property hook não contém lógica; default não nulável não vira null.
- Código no topo e declarações condicionais são rejeitados, sem publicação parcial.
- Subdiretórios preservados, fonte vazia rejeitada, destino existente preservado, symlink/traversal rejeitados.
- Geração determinística e paridade de contrato via AST; lint na versão PHP-alvo.

Vetores e chaves de teste são públicos e determinísticos. Não testar zeroing lendo memória liberada.
Separar testes C puros dos PHPT e de integração do empacotamento; fake de loader não demonstra compatibilidade Zend.
