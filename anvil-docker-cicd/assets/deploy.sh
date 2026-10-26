#!/usr/bin/env bash
set -Eeuo pipefail

release_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
readonly release_dir
readonly compose_file="${release_dir}/docker-compose.prod.yml"
readonly wait_timeout="${DEPLOY_WAIT_TIMEOUT:-180}"
readonly image_retention="${DEPLOY_IMAGE_RETENTION:-168h}"

log_event() {
    printf '%s %s\n' "$(date -u +%Y-%m-%dT%H:%M:%SZ)" "$*"
}

compose() {
    docker compose --project-directory "${release_dir}" -f "${compose_file}" \
        --env-file "${release_dir}/.env" --env-file "${release_dir}/release.env" "$@"
}

acquire_lock() {
    exec 9>"${release_dir}/.deploy.lock"
    if ! flock --nonblock 9; then
        log_event "deploy em andamento neste diretório"
        exit 75
    fi
}

write_release() {
    local version="$1"
    local image_ref="$2"
    local web_image_ref="$3"
    umask 077
    {
        printf 'APP_VERSION=%s\n' "${version}"
        printf 'IMAGE_REF=%s\n' "${image_ref}"
        if [[ -n "${web_image_ref}" ]]; then
            printf 'WEB_IMAGE_REF=%s\n' "${web_image_ref}"
        fi
    } >"${release_dir}/release.env"
}

keep_previous() {
    if [[ -f "${release_dir}/release.env" ]]; then
        cp -p "${release_dir}/release.env" "${release_dir}/release.previous.env"
    fi
    if [[ -f "${release_dir}/.env" ]]; then
        cp -p "${release_dir}/.env" "${release_dir}/.env.previous"
    fi
}

install_env() {
    if [[ -f "${release_dir}/.env.next" ]]; then
        chmod 600 "${release_dir}/.env.next"
        mv "${release_dir}/.env.next" "${release_dir}/.env"
    fi
    if [[ ! -f "${release_dir}/.env" ]]; then
        log_event "arquivo .env ausente em ${release_dir}"
        exit 78
    fi
}

run_migration() {
    if ! compose --profile migrate config --services | grep --quiet --line-regexp migrate; then
        return 0
    fi
    compose --profile migrate run --rm migrate
}

start_release() {
    compose pull --quiet || return 1
    run_migration || return 1
    compose up --detach --wait --wait-timeout "${wait_timeout}" --remove-orphans
}

restore_previous() {
    if [[ ! -f "${release_dir}/release.previous.env" ]]; then
        log_event "sem release anterior para restaurar"
        return 1
    fi
    cp -p "${release_dir}/release.previous.env" "${release_dir}/release.env" || return 1
    if [[ -f "${release_dir}/.env.previous" ]]; then
        cp -p "${release_dir}/.env.previous" "${release_dir}/.env" || return 1
    fi
    compose up --detach --wait --wait-timeout "${wait_timeout}" --remove-orphans
}

record_result() {
    local outcome="$1"
    local version
    local image_ref
    version="$(grep '^APP_VERSION=' "${release_dir}/release.env" | cut -d= -f2-)"
    image_ref="$(grep '^IMAGE_REF=' "${release_dir}/release.env" | cut -d= -f2-)"
    log_event "${outcome} ${version} ${image_ref}" >>"${release_dir}/releases.log"
}

deploy_release() {
    local version="$1"
    local image_ref="$2"
    local web_image_ref="${3:-}"
    keep_previous
    install_env
    write_release "${version}" "${image_ref}" "${web_image_ref}"
    if start_release; then
        record_result ok
        docker image prune --all --force --filter "until=${image_retention}" >/dev/null
        log_event "release ${version} ativa"
        return 0
    fi
    record_result failed
    log_event "release ${version} falhou; restaurando a anterior"
    restore_previous && record_result restored
    return 1
}

rollback_release() {
    restore_previous
    record_result rollback
}

print_usage() {
    printf 'uso: %s deploy <versão> <image-ref> [web-image-ref] | rollback\n' "$(basename "$0")" >&2
}

main() {
    local action="${1:-}"
    acquire_lock
    case "${action}" in
        deploy)
            [[ $# -ge 3 ]] || { print_usage; exit 64; }
            deploy_release "$2" "$3" "${4:-}"
            ;;
        rollback)
            rollback_release
            ;;
        *)
            print_usage
            exit 64
            ;;
    esac
}

main "$@"
