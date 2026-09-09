set -euo pipefail

sourceRoot="$(realpath "${1:?source root required}")"
buildRoot="$(realpath -m "${2:?dedicated build root required}")"
concurrencyMode="${3:?single or threaded required}"

case "$concurrencyMode" in
    single|threaded) ;;
    *) printf '%s\n' 'Expected single or threaded.' >&2; exit 2 ;;
esac
case "$buildRoot/" in
    "$sourceRoot/"*) printf '%s\n' 'Build root must be outside source root.' >&2; exit 2 ;;
esac
for requiredTool in cmake ctest clang clang-tidy cppcheck rg; do
    command -v "$requiredTool" >/dev/null
done
[[ -f "$sourceRoot/CMakeLists.txt" ]]
[[ -d "$sourceRoot/src" ]]

commonFlags='-std=c17 -Wall -Wextra -Wpedantic -Werror -Wconversion -Wshadow'
commonFlags+=' -Wcast-qual -Wstrict-prototypes -Wformat=2 -Wformat-security -Wswitch-enum -g -O1'

runInstrumentedSuite() {
    local profileName="$1"
    local instrumentationFlags="$2"
    cmake -S "$sourceRoot" -B "$buildRoot/$profileName" \
        -DCMAKE_C_COMPILER=clang \
        -DCMAKE_C_FLAGS="$commonFlags $instrumentationFlags" \
        -DCMAKE_EXPORT_COMPILE_COMMANDS=ON \
        -DCMAKE_BUILD_TYPE=Debug
    cmake --build "$buildRoot/$profileName" --parallel
    ctest --test-dir "$buildRoot/$profileName" --output-on-failure --no-tests=error
}

export ASAN_OPTIONS=detect_leaks=1:halt_on_error=1
export UBSAN_OPTIONS=print_stacktrace=1:halt_on_error=1
runInstrumentedSuite asan '-fsanitize=address,undefined -fno-omit-frame-pointer'
if [[ "$concurrencyMode" == threaded ]]; then
    export TSAN_OPTIONS=halt_on_error=1
    runInstrumentedSuite tsan '-fsanitize=thread -fno-omit-frame-pointer'
fi

sourceFiles="$(rg --files "$sourceRoot/src" -g '*.c')"
[[ -n "$sourceFiles" ]]
while IFS= read -r sourceFile; do
    clang-tidy -p "$buildRoot/asan" \
        --checks='-*,clang-analyzer-*,bugprone-*,cert-*' --warnings-as-errors='*' "$sourceFile"
done <<< "$sourceFiles"
cppcheck --project="$buildRoot/asan/compile_commands.json" \
    --enable=warning,style,performance,portability --error-exitcode=1
