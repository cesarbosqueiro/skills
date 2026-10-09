# Primeira ferramenta por tipo de alvo

Usar a lista real de ferramentas e schemas do servidor conectado; versões antigas podem não ter todas.
Sessão sem alvo: `open_binary` vincula alvos nativos e pacotes. Disponibilidade e motivo: `binary_session` com `{}`
e o campo `result.tool_availability`. Nunca chamar ferramenta não anunciada.

## Tabela

| Alvo | Primeira ferramenta | Pré-requisito |
| --- | --- | --- |
| ASAR ou árvore JavaScript/Electron extraída | `analyze_javascript_application` | nenhum |
| ZIP, APK, IPA, MSIX/AppX, DMG (inventário) | `open_binary`, depois `inspect_artifact` | nenhum |
| Código de APK (classes, métodos) | `inspect_android_package` | JADX + Java 17 |
| Assembly .NET (PE/CLI) | `inspect_managed_artifact` | nenhum |
| .NET NativeAOT | `open_binary` (análise nativa) | Ghidra |
| Executável, biblioteca ou banco de análise | `open_binary`, depois ferramentas focadas | Hopper, Ghidra ou IDA |
| Firmware | `inspect_firmware_regions`; extrair: `extract_firmware` | Binwalk/Unblob, Linux |
| Página já aberta no navegador do usuário | `list_browser_targets` | navegador Chrome com CDP |
| Electron já em execução | `list_electron_targets` | CDP em loopback |
| HAR ou captura mitmproxy | `inspect_web_network_capture` | mitmdump (Linux) |
| Bytecode EVM local | `inspect_evm_interface` (`raw` ou `hex`) | nenhum |
| ELF Linux (layout, símbolos, mitigação) | `inspect_binary_layout` | pwntools, Linux x64 |
| Core dump ELF Linux x86-64 | `inspect_recorded_crash` | pwntools; GDB opcional |

## Nativo

- Após `open_binary`: busca literal, nomes, pseudocódigo, callers, callees e referências cruzadas.
- `binary_overview` quando metadados ajudam; o IDA não oferece essa ferramenta.
- IDA: `open_binary` com o binário original e `provider_id: "ida"`; nunca passar `.idb` ou `.i64`.
- Mach-O: `trace_dylib_resolution` resolve `@rpath`, `@loader_path` e `@executable_path` por executável.
- `.app`, IPA ou DMG: passar o inventário a `project_apple_application_graph`; ler plists com `inspect_plist`.
- `extract_artifact` não recebe argumentos e materializa em diretório temporário escolhido pelo REA.
- DOS COM: `format: "dos-com"`; validar com `inspect_native_load_image` antes de confiar nas funções.
- Renomear ou comentar função no Ghidra: `annotate_native_function`; vale só na sessão, binário intacto.
- Chamadas reais de um Mach-O: `observe_native_calls` executa o alvo sob LLDB; exige pedido explícito.

## JavaScript e Electron

- Partir dos achados, cobertura e desconhecidos do resultado; follow-up só para pergunta específica.
- Uma funcionalidade: `trace_application_feature` com ID de nó, rota, string, API, canal IPC ou módulo literal.
- Versões: analisar cada uma uma vez, depois `compare_application_versions`.
- Forma de retorno de um export: `compare_javascript_export_shapes` com módulo e nome explícitos.
- Resposta grande demais (`resource_constraint`, `transport`): reutilizar a referência de evidência informada ou
  `export_evidence_bundle`; não repetir a mesma análise.
- Canal IPC só pareia com correspondência literal única; dinâmico ou ambíguo fica em aberto.

## Android

`inspect_android_package` → `search_android_classes` → `inspect_android_class` → `inspect_android_method` →
`trace_android_references`. Cada chamada leva o caminho do APK; sem `open_binary`. Método sobrecarregado: escolher
`overload_index` pelo inventário da classe, nunca adivinhar. Reflexão e carga dinâmica ficam desconhecidas.

## Runtime passivo

O usuário fornece o endpoint CDP em loopback do navegador ou Electron já aberto. A observação é passiva: o REA não
clica, não navega, não avalia JavaScript e não invoca IPC. Cookies, tokens, headers de autorização e valores de
storage não são capturados. `capture_web_screenshot` quando pixels importam. Unir estático e runtime:
`reconcile_javascript_runtime`, só depois de existirem as duas evidências.
