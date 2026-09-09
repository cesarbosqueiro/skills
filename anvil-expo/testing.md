# Evidência de qualidade mobile

Teste unitário cobre transições, schemas, cálculo e política de retry com relógio/IO controláveis.
Componentes são exercitados por nome acessível e comportamento com React Native Testing Library e jest-expo.
Não simular toda dependência a ponto de o teste só repetir props; migrations e queries usam SQLite real em suíte
própria.
E2E com Maestro em development/release build cobre login, navegação, erro, permissão, escrita e logout.
Registrar dispositivo, OS, SDK, build e se foi simulador ou hardware; um emulador Android não comprova iOS.

## Casos críticos conforme recurso

- Rede some antes e depois da confirmação de escrita; reenviar não duplica efeito.
- Sessão expira com fila pendente; outra conta não vê nem transmite os dados anteriores.
- Permissão negada, revogada e concedida depois; tela continua utilizável e explica recuperação.
- Deep link frio/quente com parâmetro inválido e recurso pertencente a outro usuário.
- App suspenso/encerrado durante operação; retorno recupera estado consistente.
- Upgrade de banco e de binário; update incompatível não é entregue ao runtime errado.
- Texto longo, fonte ampliada, leitor de tela, teclado aberto e safe area.

Export, typecheck e teste unitário não comprovam assinatura, OTA, biometria, push ou performance nativa.
Estabelecer orçamento medido de inicialização, resposta e memória em dispositivo-alvo por ADR, sem números arbitrários.
