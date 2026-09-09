set -euo pipefail

sourceRoot="${1:?source root required}"
[[ -d "$sourceRoot" ]]
command -v rg >/dev/null
sourceFiles="$(rg --files "$sourceRoot" -g '*.c' -g '*.h' -g '!vendor/**' -g '!build/**')"
[[ -n "$sourceFiles" ]]
searchPattern='\b(strcpy|strcat|sprintf|gets|system|popen|rand|srand|MD5|SHA1)\s*\('
searchPattern+='|EVP_(des_|rc4|aes_[0-9]+_ecb)'
scanStatus=0
while IFS= read -r sourceFile; do
    searchStatus=0
    rg -n "$searchPattern" "$sourceFile" || searchStatus=$?
    if [[ "$searchStatus" -eq 0 ]]; then
        scanStatus=1
    elif [[ "$searchStatus" -gt 1 ]]; then
        exit "$searchStatus"
    fi
done <<< "$sourceFiles"
if [[ "$scanStatus" -ne 0 ]]; then
    printf '%s\n' 'Potential unsafe API found; inspect context and use an approved API.' >&2
fi
exit "$scanStatus"
