# Testes do Builder

- Determinismo byte a byte com a mesma entrada e as mesmas versões.
- Regeneração preserva arquivos humanos e remove somente arquivo previamente possuído.
- Path traversal, symlink externo, saída coincidente e publicação concorrente são rejeitados sem escrita indevida.
- Falha de validação, formatter ou build preserva versão publicada anterior.
- Migração e incompatibilidade de schema/target falham antes de publicar.
- Campos serverOnly ausentes dos artefatos cliente; presentes somente nos artefatos servidor autorizados.
- Metadata inválida, Action ausente, ID duplicado e UiEffect desconhecido rejeitados sem efeito parcial.
- Payload mínimo, entrada inválida, mensagens de paridade e rejeição do backend depois de validação local bem-sucedida.
- Ordem dos Form Events, resposta obsoleta, dupla submissão e troca de tenant.
- XSS permanece texto; URL não permitida não navega.
- Teclado, foco, erro e loading acessíveis em browser real.

Vitest puro para schema/compiler; Testing Library e MSW para runtime React; Playwright para preview/browser.
Fixtures negativas de tipos rodam em compilação separada com falha esperada, sem comentários de supressão.
Manifesto substitui comentário de arquivo gerado. Testes devem observar saída e efeito, não nomes privados do compiler.
